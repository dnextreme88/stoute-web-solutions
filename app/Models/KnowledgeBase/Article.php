<?php

namespace App\Models\KnowledgeBase;

use App\Enums\KnowledgeBase\ArticleStatuses;
use App\Models\KnowledgeBase\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    use HasFactory;

    protected $table = 'kb_articles';

    protected $fillable = [
        'kb_category_id',
        'title',
        'slug',
        'summary',
        'content',
        'status',
        'tags',
    ];

    protected $casts = ['status' => ArticleStatuses::class];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'kb_category_id');
    }
}
