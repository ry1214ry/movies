<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class NewsController extends Controller
{
    public function index()
    {
        $apiKey = env('96168bcaf140493883cc0da9c034103b');

        $response = Http::get('https://newsapi.org/v2/everything', [
            'q' => 'tesla',
            'from' => '2026-01-09',
            'sortBy' => 'publishedAt',
            'apiKey' => $apiKey,
        ]);

        if ($response->failed()) {
            return back()->with('error', 'Failed to fetch news');
        }

        $articles = $response->json()['articles'] ?? [];

        return view('news.index', compact('articles'));
    }
}
