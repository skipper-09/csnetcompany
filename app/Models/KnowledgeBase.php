<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class KnowledgeBase extends Model
{
    protected $fillable = [
        'category',
        'title',
        'slug',
        'keywords',
        'content',
        'priority',
        'is_active',
    ];

    protected $casts = [
        'priority' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopePublished($query)
    {
        return $query->where('is_active', true)
            ->orderByDesc('priority')
            ->orderBy('title');
    }

    // Mendukung isi berformat HTML maupun Markdown
    public function getContentHtmlAttribute(): string
    {
        return \Illuminate\Support\Str::markdown($this->content ?? '');
    }

    public function getExcerptAttribute(): string
    {
        $plain = strip_tags(str_replace('<', ' <', $this->content_html));
        $plain = html_entity_decode($plain, ENT_QUOTES, 'UTF-8');

        return \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', $plain)), 150);
    }

    public function scopeSearchRelevant(Builder $query, string $question, int $limit = 3): Builder
    {
        $stopWords = [
            'yang',
            'dan',
            'atau',
            'apa',
            'kapan',
            'bagaimana',
            'berapa',
            'cara',
            'bisa',
            'ada',
            'untuk',
            'dari',
            'ini',
            'itu',
            'layanan',
            'internet',
            'mycsnet',
            'saya',
            'mau',
            'kalau',
        ];

        $terms = collect(preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($question), -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn(string $word) => mb_strlen($word) > 2 && !in_array($word, $stopWords, true))
            ->unique()
            ->values();

        if ($terms->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        $scoreParts = [];
        $bindings = [];

        foreach ($terms as $term) {
            $like = '%' . $term . '%';
            $scoreParts[] = '(CASE WHEN LOWER(title) LIKE ? THEN 5 ELSE 0 END + CASE WHEN LOWER(keywords) LIKE ? THEN 4 ELSE 0 END + CASE WHEN LOWER(content) LIKE ? THEN 2 ELSE 0 END)';
            array_push($bindings, $like, $like, $like);
        }

        $scoreSql = implode(' + ', $scoreParts);

        return $query
            ->select('*')
            ->selectRaw("({$scoreSql}) as relevance_score", $bindings)
            ->where('is_active', true)
            ->where(function (Builder $sub) use ($terms) {
                foreach ($terms as $term) {
                    $like = '%' . $term . '%';
                    $sub->orWhere('title', 'like', $like)
                        ->orWhere('keywords', 'like', $like)
                        ->orWhere('content', 'like', $like);
                }
            })
            ->orderByDesc('relevance_score')
            ->orderByDesc('priority')
            ->limit($limit);
    }
}
