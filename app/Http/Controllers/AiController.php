<?php

namespace App\Http\Controllers;

use App\Services\DeepSeekService;
use Illuminate\Http\Request;

class AiController extends Controller
{
    protected DeepSeekService $deepSeek;

    public function __construct(DeepSeekService $deepSeek)
    {
        $this->deepSeek = $deepSeek;
    }

    public function generateSummary(Request $request)
    {
        $request->validate([
            'personal_info' => 'required|array',
            'experiences' => 'nullable|array',
        ]);

        $result = $this->deepSeek->generateSummary(
            $request->input('personal_info'),
            $request->input('experiences', [])
        );

        if ($result) {
            return response()->json(['content' => $result]);
        }

        return response()->json(['error' => 'No se pudo generar el contenido. Intenta de nuevo.'], 500);
    }

    public function generateExperienceDescription(Request $request)
    {
        $request->validate([
            'position' => 'required|string',
            'company' => 'required|string',
        ]);

        $result = $this->deepSeek->generateExperienceDescription(
            $request->input('position'),
            $request->input('company')
        );

        if ($result) {
            return response()->json(['content' => $result]);
        }

        return response()->json(['error' => 'No se pudo generar el contenido. Intenta de nuevo.'], 500);
    }

    public function fillCv(Request $request)
    {
        $request->validate(['message' => 'required|string|max:4000']);

        $result = $this->deepSeek->fillCvFromDescription($request->input('message'));

        if ($result) {
            return response()->json(['data' => $result]);
        }

        return response()->json(['error' => 'No se pudo generar el CV. Intenta de nuevo.'], 500);
    }

    public function suggestSkills(Request $request)
    {
        $request->validate([
            'position' => 'required|string',
            'current_skills' => 'nullable|array',
        ]);

        $result = $this->deepSeek->suggestSkills(
            $request->input('position'),
            $request->input('current_skills', [])
        );

        if ($result) {
            $skills = array_map('trim', explode(',', $result));
            return response()->json(['skills' => $skills]);
        }

        return response()->json(['error' => 'No se pudieron generar las sugerencias. Intenta de nuevo.'], 500);
    }
}
