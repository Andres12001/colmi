<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\CvExperience;
use App\Models\CvEducation;
use App\Models\CvSkill;
use App\Models\Download;
use App\Models\Template;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;

class CvController extends Controller
{
    public function index(Request $request)
    {
        $cvs = $request->user()->cvs()
            ->with('template')
            ->withCount(['experiences', 'educations', 'skills'])
            ->latest()
            ->get();
        return view('cvs.index', compact('cvs'));
    }

    public function create(Request $request)
    {
        $templates = Template::all();
        return view('cvs.create', compact('templates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'template_id' => 'required|exists:templates,id',
        ]);

        $cv = $request->user()->cvs()->create($validated);

        return redirect()->route('cvs.edit', $cv)->with('success', 'CV creado exitosamente.');
    }

    public function edit(Request $request, Cv $cv)
    {
        $this->authorize($cv);
        $cv->load(['experiences', 'educations', 'skills', 'template']);
        $templates = Template::all();

        return view('cvs.edit', compact('cv', 'templates'));
    }

    public function update(Request $request, Cv $cv)
    {
        $this->authorize($cv);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'template_id' => 'required|exists:templates,id',
            'personal_info' => 'nullable|array',
            'personal_info.full_name' => 'nullable|string|max:255',
            'personal_info.email' => 'nullable|email|max:255',
            'personal_info.phone' => 'nullable|string|max:50',
            'personal_info.address' => 'nullable|string|max:500',
            'personal_info.title' => 'nullable|string|max:255',
            'personal_info.website' => 'nullable|string|max:255',
            'personal_info.linkedin' => 'nullable|string|max:255',
            'personal_info.photo' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:2000',
        ]);

        $cv->update($validated);

        // Sync experiences
        if ($request->has('experiences')) {
            $cv->experiences()->delete();
            foreach ($request->input('experiences', []) as $index => $exp) {
                if (!empty($exp['company']) && !empty($exp['position'])) {
                    $cv->experiences()->create([
                        'company' => $exp['company'],
                        'position' => $exp['position'],
                        'start_date' => !empty($exp['start_date']) ? $exp['start_date'] : null,
                        'end_date' => !empty($exp['end_date']) ? $exp['end_date'] : null,
                        'is_current' => !empty($exp['is_current']),
                        'description' => $exp['description'] ?? null,
                        'order' => $index,
                    ]);
                }
            }
        }

        // Sync education
        if ($request->has('educations')) {
            $cv->educations()->delete();
            foreach ($request->input('educations', []) as $index => $edu) {
                if (!empty($edu['institution']) && !empty($edu['degree'])) {
                    $cv->educations()->create([
                        'institution' => $edu['institution'],
                        'degree' => $edu['degree'],
                        'field' => $edu['field'] ?? null,
                        'start_date' => !empty($edu['start_date']) ? $edu['start_date'] : null,
                        'end_date' => !empty($edu['end_date']) ? $edu['end_date'] : null,
                        'is_current' => !empty($edu['is_current']),
                        'description' => $edu['description'] ?? null,
                        'order' => $index,
                    ]);
                }
            }
        }

        // Sync skills
        if ($request->has('skills')) {
            $cv->skills()->delete();
            foreach ($request->input('skills', []) as $index => $skill) {
                if (!empty($skill['name'])) {
                    $cv->skills()->create([
                        'name' => $skill['name'],
                        'level' => $skill['level'] ?? 'intermediate',
                        'order' => $index,
                    ]);
                }
            }
        }

        if ($request->expectsJson()) {
            $cv->load(['experiences', 'educations', 'skills', 'template']);
            return response()->json(['message' => 'CV actualizado', 'cv' => $cv]);
        }

        return redirect()->route('cvs.edit', $cv)->with('success', 'CV actualizado exitosamente.');
    }

    public function destroy(Request $request, Cv $cv)
    {
        $this->authorize($cv);

        $photo = $cv->personal_info['photo'] ?? null;
        if ($photo) {
            $photoPath = public_path('cv-photos/' . $photo);
            if (file_exists($photoPath)) {
                @unlink($photoPath);
            }
        }

        $cv->delete();

        return redirect()->route('cvs.index')->with('success', 'CV eliminado exitosamente.');
    }

    public function uploadPhoto(Request $request, Cv $cv)
    {
        $this->authorize($cv);

        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'photo.max' => 'La foto no puede superar los 3 MB.',
            'photo.mimes' => 'Solo se aceptan imágenes JPG, PNG o WEBP.',
            'photo.image' => 'El archivo debe ser una imagen.',
        ]);

        $oldPhoto = $cv->personal_info['photo'] ?? null;
        if ($oldPhoto) {
            $oldPath = public_path('cv-photos/' . $oldPhoto);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $file = $request->file('photo');
        $mime = $file->getMimeType();

        $source = match (true) {
            $mime === 'image/png'  => imagecreatefrompng($file->getRealPath()),
            $mime === 'image/webp' => imagecreatefromwebp($file->getRealPath()),
            default                => imagecreatefromjpeg($file->getRealPath()),
        };

        $w = imagesx($source);
        $h = imagesy($source);
        $minDim = min($w, $h);
        $srcX = intval(($w - $minDim) / 2);
        $srcY = intval(($h - $minDim) / 2);

        $target = imagecreatetruecolor(300, 300);
        imagefill($target, 0, 0, imagecolorallocate($target, 255, 255, 255));
        imagecopyresampled($target, $source, 0, 0, $srcX, $srcY, 300, 300, $minDim, $minDim);
        imagedestroy($source);

        $dir = public_path('cv-photos');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = $cv->id . '_' . time() . '.jpg';
        imagejpeg($target, $dir . '/' . $filename, 85);
        imagedestroy($target);

        $personalInfo = $cv->personal_info ?? [];
        $personalInfo['photo'] = $filename;
        $cv->update(['personal_info' => $personalInfo]);

        return response()->json([
            'success' => true,
            'path'    => $filename,
            'url'     => route('cvs.photo', ['filename' => $filename]),
        ]);
    }

    public function servePhoto(Request $request, string $filename)
    {
        $path = public_path('cv-photos/' . $filename);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->file($path, [
            'Content-Type'  => 'image/jpeg',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function deletePhoto(Request $request, Cv $cv)
    {
        $this->authorize($cv);

        $photo = $cv->personal_info['photo'] ?? null;
        if ($photo) {
            $photoPath = public_path('cv-photos/' . $photo);
            if (file_exists($photoPath)) {
                @unlink($photoPath);
            }
        }

        $personalInfo = $cv->personal_info ?? [];
        unset($personalInfo['photo']);
        $cv->update(['personal_info' => $personalInfo]);

        return response()->json(['success' => true]);
    }

    public function preview(Request $request, Cv $cv)
    {
        $this->authorize($cv);
        $cv->load(['experiences', 'educations', 'skills', 'template']);

        return view('cvs.preview', compact('cv'));
    }

    public function previewData(Request $request, Cv $cv)
    {
        $this->authorize($cv);
        $cv->load(['experiences', 'educations', 'skills', 'template']);

        return response()->json($cv);
    }

    public function download(Request $request, Cv $cv)
    {
        $this->authorize($cv);
        $cv->load(['experiences', 'educations', 'skills', 'template']);

        if (!$cv->template) {
            return back()->with('error', 'La plantilla de este CV no existe. Por favor edita el CV y selecciona una plantilla válida.');
        }

        $viewName = 'cvs.templates.' . $cv->template->slug;
        if (!view()->exists($viewName)) {
            return back()->with('error', 'La plantilla "' . $cv->template->name . '" no está disponible para descarga.');
        }

        $fontDir = storage_path('fonts');
        if (!is_dir($fontDir)) {
            @mkdir($fontDir, 0755, true);
        }

        try {
            $html = view($viewName, compact('cv'))->render();

            $options = new Options();
            $options->set('defaultFont', 'helvetica');
            $options->set('enable_html5_parser', true);
            $options->set('enable_remote', false);
            $options->set('font_dir', $fontDir);
            $options->set('font_cache', $fontDir);
            $options->set('chroot', base_path());
            $options->set('dpi', 96);

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            Download::create([
                'user_id'       => $request->user()->id,
                'cv_id'         => $cv->id,
                'downloaded_at' => now(),
            ]);

            $filename = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $cv->title) . '.pdf';

            return response($dompdf->output(), 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);

        } catch (\Throwable $e) {
            \Log::error('PDF generation failed for CV #' . $cv->id . ': ' . $e->getMessage());
            return back()->with('error', 'No se pudo generar el PDF. Por favor intenta nuevamente o contacta soporte.');
        }
    }

    public function livePreview(Request $request, Cv $cv)
    {
        $this->authorize($cv);

        $data = $request->json()->all();
        $template = Template::find($data['template_id'] ?? $cv->template_id);

        if (!$template) {
            return response()->json(['error' => 'Template not found'], 404);
        }

        $viewName = 'cvs.templates.' . $template->slug;
        if (!view()->exists($viewName)) {
            return response()->json(['error' => 'Template view not found'], 404);
        }

        $tempCv = new \stdClass();
        $tempCv->personal_info = $data['personal_info'] ?? [];
        $tempCv->summary = $data['summary'] ?? '';
        $tempCv->template = $template;

        $tempCv->experiences = collect($data['experiences'] ?? [])
            ->filter(fn($e) => !empty($e['company']) || !empty($e['position']))
            ->map(function ($e) {
                $item = new \stdClass();
                $item->position    = $e['position'] ?? '';
                $item->company     = $e['company'] ?? '';
                $item->start_date  = !empty($e['start_date']) ? \Carbon\Carbon::parse($e['start_date']) : null;
                $item->end_date    = !empty($e['end_date'])   ? \Carbon\Carbon::parse($e['end_date'])   : null;
                $item->is_current  = !empty($e['is_current']);
                $item->description = $e['description'] ?? null;
                return $item;
            })->values();

        $tempCv->educations = collect($data['educations'] ?? [])
            ->filter(fn($e) => !empty($e['institution']) || !empty($e['degree']))
            ->map(function ($e) {
                $item = new \stdClass();
                $item->institution = $e['institution'] ?? '';
                $item->degree      = $e['degree'] ?? '';
                $item->field       = $e['field'] ?? null;
                $item->start_date  = !empty($e['start_date']) ? \Carbon\Carbon::parse($e['start_date']) : null;
                $item->end_date    = !empty($e['end_date'])   ? \Carbon\Carbon::parse($e['end_date'])   : null;
                $item->is_current  = !empty($e['is_current']);
                $item->description = $e['description'] ?? null;
                return $item;
            })->values();

        $tempCv->skills = collect($data['skills'] ?? [])
            ->filter(fn($s) => !empty($s['name']))
            ->map(function ($s) {
                $item = new \stdClass();
                $item->name  = $s['name'];
                $item->level = $s['level'] ?? 'intermediate';
                return $item;
            })->values();

        try {
            $html = view($viewName, ['cv' => $tempCv])->render();
            return response()->json(['html' => $html]);
        } catch (\Throwable $e) {
            \Log::error('Live preview failed: ' . $e->getMessage());
            return response()->json(['error' => 'Render failed'], 500);
        }
    }

    protected function authorize(Cv $cv): void
    {
        if ((int) $cv->user_id !== (int) auth()->id()) {
            abort(403, 'No tienes permiso para acceder a este CV.');
        }
    }
}
