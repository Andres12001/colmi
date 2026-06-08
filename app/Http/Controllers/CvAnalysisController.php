<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\CvAnalysis;
use App\Services\DeepSeekService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;

class CvAnalysisController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $hasSubscription = $user->activeSubscription !== null;

        // Auto-delete expired analyses for free users on page load
        if (!$hasSubscription) {
            $expired = $user->cvAnalyses()->where('created_at', '<', now()->subHours(24))->get();
            foreach ($expired as $item) {
                if ($item->file_path) {
                    Storage::disk('local')->delete($item->file_path);
                }
                $item->delete();
            }
        }

        $analyses = $user->cvAnalyses()->latest()->paginate(10);
        return view('analysis.index', compact('analyses', 'hasSubscription'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $plan = $user->currentPlan();
        $todayCount = $user->todayAnalysesCount();
        $maxPerDay = $plan->max_analyses_per_day ?? 3;
        $remaining = max(0, $maxPerDay - $todayCount);

        return view('analysis.create', compact('remaining', 'maxPerDay', 'plan'));
    }

    public function store(Request $request)
    {
        set_time_limit(180);

        // Check daily analysis limit
        $user = $request->user();
        $plan = $user->currentPlan();
        $todayCount = $user->todayAnalysesCount();
        $maxPerDay = $plan->max_analyses_per_day ?? 3;

        if ($todayCount >= $maxPerDay) {
            $msg = "Has alcanzado el límite de {$maxPerDay} análisis por día en tu plan {$plan->name}. Mejora tu plan para más análisis.";
            if ($request->expectsJson()) {
                return response()->json(['error' => $msg], 429);
            }
            return back()->with('error', $msg);
        }

        $request->validate([
            'cv_file' => 'required|file|mimes:pdf|max:10240',
        ]);

        $file = $request->file('cv_file');

        // Verify real PDF magic bytes — browser-reported MIME can be spoofed
        $handle = fopen($file->getRealPath(), 'rb');
        $magic = fread($handle, 4);
        fclose($handle);

        if ($magic !== '%PDF') {
            return back()->withErrors(['cv_file' => 'El archivo no es un PDF válido.'])->withInput();
        }

        $path = $file->store('cv-analyses', 'local');
        $safeFilename = preg_replace('/[^a-zA-Z0-9._\- ]/', '_', $file->getClientOriginalName());

        $analysis = CvAnalysis::create([
            'user_id' => $request->user()->id,
            'file_path' => $path,
            'original_filename' => $safeFilename,
            'status' => 'pending',
        ]);

        // Parse PDF
        try {
            $parser = new PdfParser();
            $pdf = $parser->parseFile(storage_path('app/private/' . $path));
            $text = $pdf->getText();

            if (empty(trim($text))) {
                $analysis->update([
                    'status' => 'failed',
                    'feedback' => ['No se pudo extraer texto del PDF. Asegúrate de que no sea una imagen escaneada.'],
                ]);

                if ($request->expectsJson()) {
                    return response()->json(['redirect' => route('analysis.show', $analysis)]);
                }
                return redirect()->route('analysis.show', $analysis)->with('error', 'No se pudo leer el PDF.');
            }

            // Truncate if too long to avoid API issues
            $text = mb_substr($text, 0, 8000);

            // Analyze with AI
            $deepSeek = new DeepSeekService();
            $result = $deepSeek->analyzeCv($text);

            if ($result) {
                $analysis->update([
                    'score' => $result['score'] ?? null,
                    'feedback' => $result['feedback'] ?? [],
                    'suggestions' => $result['suggestions'] ?? [],
                    'analysis_data' => $result,
                    'status' => 'completed',
                ]);
            } else {
                $analysis->update([
                    'status' => 'failed',
                    'feedback' => ['La IA no pudo procesar el análisis. Puede ser un problema temporal. Intenta de nuevo.'],
                ]);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('CV analysis failed', [
                'analysis_id' => $analysis->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $analysis->update([
                'status' => 'failed',
                'feedback' => ['Error al procesar el archivo. Por favor intenta de nuevo o contacta soporte.'],
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['redirect' => route('analysis.show', $analysis)]);
        }

        return redirect()->route('analysis.show', $analysis);
    }

    public function show(Request $request, CvAnalysis $analysis)
    {
        if ((int) $analysis->user_id !== (int) $request->user()->id) {
            abort(403);
        }

        $hasSubscription = $request->user()->activeSubscription !== null;
        return view('analysis.show', compact('analysis', 'hasSubscription'));
    }

    public function analyzeFromCv(Request $request, Cv $cv)
    {
        if ((int) $cv->user_id !== (int) $request->user()->id) {
            abort(403);
        }

        $user   = $request->user();
        $plan   = $user->currentPlan();
        $today  = $user->todayAnalysesCount();
        $max    = $plan->max_analyses_per_day ?? 3;

        if ($today >= $max) {
            return back()->with('error', "Límite de {$max} análisis/día alcanzado en tu plan {$plan->name}. Mejora tu plan para más.");
        }

        set_time_limit(180);
        $cv->load(['experiences', 'educations', 'skills']);

        // Build plain-text representation of the CV
        $pi   = $cv->personal_info ?? [];
        $text = '';
        if (!empty($pi['full_name']))  $text .= 'NOMBRE: '    . $pi['full_name']  . "\n";
        if (!empty($pi['title']))      $text .= 'CARGO: '     . $pi['title']      . "\n";
        if (!empty($pi['email']))      $text .= 'EMAIL: '     . $pi['email']      . "\n";
        if (!empty($pi['phone']))      $text .= 'TELÉFONO: '  . $pi['phone']      . "\n";
        if (!empty($pi['address']))    $text .= 'UBICACIÓN: ' . $pi['address']    . "\n";
        $text .= "\n";

        if ($cv->summary) {
            $text .= "RESUMEN PROFESIONAL:\n" . $cv->summary . "\n\n";
        }

        if ($cv->experiences->count()) {
            $text .= "EXPERIENCIA LABORAL:\n";
            foreach ($cv->experiences as $exp) {
                $text .= '- ' . $exp->position . ' en ' . $exp->company;
                if ($exp->start_date) {
                    $end   = $exp->is_current ? 'Presente' : ($exp->end_date?->format('Y') ?? '');
                    $text .= ' (' . $exp->start_date->format('Y') . ' - ' . $end . ')';
                }
                $text .= "\n";
                if ($exp->description) $text .= '  ' . $exp->description . "\n";
            }
            $text .= "\n";
        }

        if ($cv->educations->count()) {
            $text .= "EDUCACIÓN:\n";
            foreach ($cv->educations as $edu) {
                $text .= '- ' . $edu->degree . ($edu->field ? ' en ' . $edu->field : '') . ' — ' . $edu->institution;
                if ($edu->start_date) {
                    $end   = $edu->is_current ? 'Presente' : ($edu->end_date?->format('Y') ?? '');
                    $text .= ' (' . $edu->start_date->format('Y') . ' - ' . $end . ')';
                }
                $text .= "\n";
            }
            $text .= "\n";
        }

        if ($cv->skills->count()) {
            $text .= "HABILIDADES:\n" . $cv->skills->pluck('name')->join(', ') . "\n";
        }

        $analysis = CvAnalysis::create([
            'user_id'           => $user->id,
            'file_path'         => 'direct:' . $cv->id,
            'original_filename' => $cv->title,
            'status'            => 'pending',
        ]);

        try {
            $deepSeek = new DeepSeekService();
            $result   = $deepSeek->analyzeCv(mb_substr($text, 0, 8000));

            if ($result) {
                $analysis->update([
                    'score'         => $result['score']       ?? null,
                    'feedback'      => $result['feedback']    ?? [],
                    'suggestions'   => $result['suggestions'] ?? [],
                    'analysis_data' => $result,
                    'status'        => 'completed',
                ]);
            } else {
                $analysis->update([
                    'status'   => 'failed',
                    'feedback' => ['La IA no pudo procesar el análisis. Puede ser un problema temporal. Intenta de nuevo.'],
                ]);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('CV analysis from CV failed', [
                'analysis_id' => $analysis->id,
                'cv_id'       => $cv->id,
                'error'       => $e->getMessage(),
            ]);
            $analysis->update([
                'status'   => 'failed',
                'feedback' => ['Error al procesar el análisis. Por favor intenta de nuevo o contacta soporte.'],
            ]);
        }

        return redirect()->route('analysis.show', $analysis);
    }

    public function destroy(Request $request, CvAnalysis $analysis)
    {
        if ((int) $analysis->user_id !== (int) $request->user()->id) {
            abort(403);
        }

        if ($analysis->file_path) {
            Storage::disk('local')->delete($analysis->file_path);
        }

        $analysis->delete();

        return redirect()->route('analysis.index')->with('success', 'Análisis eliminado correctamente.');
    }
}
