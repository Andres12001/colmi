<?php

namespace App\Http\Controllers;

use App\Services\DeepSeekService;
use Illuminate\Http\Request;

class IaChatController extends Controller
{
    protected DeepSeekService $deepSeek;

    public function __construct(DeepSeekService $deepSeek)
    {
        $this->deepSeek = $deepSeek;
    }

    public function index()
    {
        return view('ia.index');
    }

    public function send(Request $request)
    {
        $request->validate([
            'message'          => 'required|string|max:4000',
            'mode'             => 'required|string|in:general,analyst,writer,code,translator,summarizer',
            'history'          => 'nullable|array|max:20',
            'history.*.role'   => 'required|in:user,assistant',
            'history.*.content' => 'required|string|max:4000',
        ]);

        $result = $this->deepSeek->chatGeneral(
            $request->input('history', []),
            $request->input('message'),
            $request->input('mode')
        );

        if ($result) {
            return response()->json(['reply' => $result]);
        }

        return response()->json(['error' => 'No se pudo obtener respuesta. Intenta de nuevo.'], 500);
    }
}
