<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SummaryController extends Controller
{
    /**
     * Show the summary form.
     */
    public function create()
    {
        return view('summaries.create');
    }

    /**
     * Handle the form submission and generate a summary.
     */
    public function store(Request $request)
    {
        // Validate the input
        $request->validate([
            'text' => 'required|string',
        ]);

        // Call OpenRouter API
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => 'openai/gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful assistant that summarizes text.'],
                ['role' => 'user', 'content' => $request->text],
            ],
        ]);

        // Extract summary
        $summary = $response->json('choices.0.message.content') ?? 'No response from AI';

        // Return back to the same view with summary
        return view('summaries.create', [
            'summary' => $summary,
            'original' => $request->text,
        ]);
    }
}
