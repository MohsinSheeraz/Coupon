<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Reads the blog articles stored as JSON files in resources/blogs.
 */
class BlogRepository
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function all(): Collection
    {
        return collect(glob(resource_path('blogs/*.json')) ?: [])
            ->map(fn (string $path): ?array => $this->read($path))
            ->filter()
            ->sortBy('title', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $slug): ?array
    {
        if (! preg_match('/^[a-z0-9-]+$/', $slug)) {
            return null;
        }

        $path = resource_path("blogs/{$slug}.json");

        return is_file($path) ? $this->read($path) : null;
    }

    /**
     * Other articles to suggest under a post, same category first.
     *
     * @param  array<string, mixed>  $blog
     * @return Collection<int, array<string, mixed>>
     */
    public function related(array $blog, int $limit = 3): Collection
    {
        return $this->all()
            ->reject(fn (array $other): bool => $other['slug'] === $blog['slug'])
            ->sortBy(fn (array $other): int => $other['category'] === $blog['category'] ? 0 : 1)
            ->take($limit)
            ->values();
    }

    /**
     * @return Collection<int, string>
     */
    public function categories(): Collection
    {
        return $this->all()->pluck('category')->unique()->sort()->values();
    }

    /**
     * Escape text and turn **bold** markers into <strong> tags.
     */
    public static function inline(string $text): HtmlString
    {
        $escaped = e($text);

        return new HtmlString(Str::of($escaped)->replaceMatches('/\*\*(.+?)\*\*/s', '<strong>$1</strong>')->toString());
    }

    /**
     * @return array<string, mixed>|null
     */
    private function read(string $path): ?array
    {
        $data = json_decode((string) file_get_contents($path), true);

        return is_array($data) && isset($data['slug'], $data['title']) ? $data : null;
    }
}
