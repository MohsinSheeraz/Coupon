<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A blog article written in the admin panel. It is shown next to the articles stored as
 * JSON files in resources/blogs; a row with the same slug as a file replaces that file's article.
 */
class Blog extends Model
{
    protected $fillable = [
        'slug', 'title', 'excerpt', 'category', 'brand', 'read_minutes', 'lede', 'body', 'blocks', 'stats',
        'cta_heading', 'cta_text', 'seo_title', 'seo_description', 'image', 'image_width', 'image_height',
        'image_alt', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'blocks' => 'array',
            'stats' => 'array',
            'is_published' => 'boolean',
            'read_minutes' => 'integer',
            'image_width' => 'integer',
            'image_height' => 'integer',
        ];
    }

    /**
     * The article in the same shape as the JSON files, which is what the blog pages render.
     *
     * @return array<string, mixed>
     */
    public function toPost(): array
    {
        $post = [
            'slug' => $this->slug,
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'category' => $this->category,
            'brand' => $this->brand,
            'readMinutes' => $this->read_minutes ?: $this->estimatedReadMinutes(),
            'updated' => ($this->updated_at ?? now())->format('F Y'),
            'stats' => $this->stats ?? [],
            'blocks' => $this->blocks ?? [],
            'cta' => filled($this->cta_heading) || filled($this->cta_text)
                ? ['heading' => $this->cta_heading, 'text' => $this->cta_text]
                : null,
            'seo' => [
                'title' => $this->seo_title,
                'description' => $this->seo_description,
                'imageAlt' => $this->image_alt,
            ],
            'source' => 'admin',
        ];

        if (filled($this->lede)) {
            $post['lede'] = $this->lede;
        }

        if (filled($this->image)) {
            $post['image'] = [
                'src' => $this->image,
                'width' => $this->image_width ?: 1600,
                'height' => $this->image_height ?: 667,
                'alt' => $this->image_alt ?: "{$this->brand} coupons and deals on DealzyCoup",
            ];
        }

        return $post;
    }

    private function estimatedReadMinutes(): int
    {
        $words = str_word_count(strip_tags($this->lede.' '.$this->body));

        return max(1, (int) ceil($words / 220));
    }
}
