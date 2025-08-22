<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_transcription',
        'author',
        'publisher',
        'published_at',
        'pages',
        'acceptance_type',
        'acceptance_date',
        'acceptance_source',
        'price',
        'isbn',
        'ndc',
    ];

    protected $casts = [
        'published_at' => 'date',
        'acceptance_date' => 'date',
        'pages' => 'integer',
        'price' => 'integer',
    ];

    /**
     * キーワードで検索するスコープ
     */
    public function scopeSearch($query, ?string $search)
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function($query) use ($search) {
            $query->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('title_transcription', 'LIKE', "%{$search}%")
                  ->orWhere('author', 'LIKE', "%{$search}%")
                  ->orWhere('publisher', 'LIKE', "%{$search}%")
                  ->orWhere('isbn', 'LIKE', "%{$search}%");
        });
    }

    /**
     * 受入区分で検索するスコープ
     */
    public function scopeAcceptanceType($query, ?string $type)
    {
        if (!$type) {
            return $query;
        }

        return $query->where('acceptance_type', $type);
    }

    /**
     * 受入日の期間で検索するスコープ
     */
    public function scopeAcceptanceDateBetween($query, ?string $from, ?string $to)
    {
        if ($from) {
            $query->whereDate('acceptance_date', '>=', $from);
        }
        if ($to) {
            $query->whereDate('acceptance_date', '<=', $to);
        }
        return $query;
    }

    /**
     * NDC分類で検索するスコープ
     */
    public function scopeNdc($query, ?string $ndc)
    {
        if (!$ndc) {
            return $query;
        }

        return $query->where('ndc', 'LIKE', "{$ndc}%");
    }
}
