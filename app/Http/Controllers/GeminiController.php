<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GeminiService;

class GeminiController extends Controller
{
    public function chat(Request $request, GeminiService $gemini)
    {
        $request->validate([
            'prompt' => 'required|string|max:2000',
        ]);

        $response = $gemini->generate($request->prompt);

        return response()->json([
            'prompt' => $request->prompt,
            'response' => $response,
        ]);
    }
}
