<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Services\WebScraperService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ArticleController
{
    private $scraperService;

    public function __construct(WebScraperService $scraperService)
    {
        $this->scraperService = $scraperService;
    }

    public function index(): JsonResponse
    {
        $articles = Article::with(['originalArticle', 'updatedVersions'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $articles
        ]);
    }

    public function show($id): JsonResponse
    {
        $article = Article::with(['originalArticle', 'updatedVersions'])->find($id);

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $article
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'url' => 'nullable|url',
            'published_date' => 'nullable|date',
            'is_updated' => 'boolean',
            'original_article_id' => 'nullable|exists:articles,id',
            'references' => 'nullable|array'
        ]);

        $article = Article::create($validated);

        return response()->json([
            'success' => true,
            'data' => $article,
            'message' => 'Article created successfully'
        ], 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $article = Article::find($id);

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'string|max:255',
            'content' => 'string',
            'url' => 'nullable|url',
            'published_date' => 'nullable|date',
            'is_updated' => 'boolean',
            'original_article_id' => 'nullable|exists:articles,id',
            'references' => 'nullable|array'
        ]);

        $article->update($validated);

        return response()->json([
            'success' => true,
            'data' => $article,
            'message' => 'Article updated successfully'
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $article = Article::find($id);

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found'
            ], 404);
        }

        $article->delete();

        return response()->json([
            'success' => true,
            'message' => 'Article deleted successfully'
        ]);
    }

    public function scrapeAndStore(): JsonResponse
    {
        $articles = $this->scraperService->scrapeBeyondChatsArticles();

        if (empty($articles)) {
            return response()->json([
                'success' => false,
                'message' => 'No articles could be scraped'
            ], 400);
        }

        $stored = [];
        foreach ($articles as $articleData) {
            $stored[] = Article::create($articleData);
        }

        return response()->json([
            'success' => true,
            'data' => $stored,
            'message' => count($stored) . ' articles scraped and stored successfully'
        ]);
    }

    public function getLatest(): JsonResponse
    {
        $article = Article::where('is_updated', false)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'No articles found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $article
        ]);
    }
}