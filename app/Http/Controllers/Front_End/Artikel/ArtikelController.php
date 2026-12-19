<?php

namespace App\Http\Controllers\Front_End\Artikel;

use App\Models\KnowledgeBase;
use App\Http\Controllers\Controller;

class ArtikelController extends Controller
{
    public function show(string $slug)
    {
        $article = KnowledgeBase::where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = KnowledgeBase::published()
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->limit(4)
            ->get();

        return view('front-end.page.artikel.show', [
            'page_name' => $article->title,
            'article' => $article,
            'related' => $related,
        ]);
    }
}
