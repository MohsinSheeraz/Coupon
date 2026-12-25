<?php

namespace App\Services;

use App\Models\Blog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Throwable;

/**
 * Reads the blog articles: the JSON files in resources/blogs plus the articles written in the
 * admin panel (the blogs table). An admin article with a file's slug replaces that file, and an
 * unpublished one hides it.
 */
class BlogRepository
{
    /**
     * Published articles, for the public pages.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function all(): Collection
    {
        $admin = $this->adminBlogs();

        return $this->files()
            ->reject(fn (array $post): bool => $admin->has($post['slug']))
            ->concat($admin->filter(fn (Blog $blog): bool => $blog->is_published)->map(fn (Blog $blog): array => $blog->toPost())->values())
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

        $blog = $this->adminBlogs()->get($slug);

        if ($blog !== null) {
            return $blog->is_published ? $blog->toPost() : null;
        }

        return $this->findFile($slug);
    }

    /**
     * The article as stored in its JSON file, ignoring any admin copy.
     *
     * @return array<string, mixed>|null
     */
    public function findFile(string $slug): ?array
    {
        if (! preg_match('/^[a-z0-9-]+$/', $slug)) {
            return null;
        }

        $path = resource_path("blogs/{$slug}.json");

        return is_file($path) ? $this->read($path) : null;
    }

    /**
     * Every article for the admin list: file articles, admin articles and admin copies of files.
     *
     * @return Collection<int, array{slug: string, title: string, category: string, source: string, published: bool, updated: string}>
     */
    public function forAdmin(): Collection
    {
        $admin = $this->adminBlogs();
        $files = $this->files()->keyBy('slug');

        return $files->keys()->merge($admin->keys())->unique()
            ->map(function (string $slug) use ($admin, $files): array {
                $blog = $admin->get($slug);
                $post = $blog?->toPost() ?? $files->get($slug);

                return [
                    'slug' => $slug,
                    'title' => $post['title'],
                    'category' => $post['category'] ?? '',
                    'source' => $blog === null ? 'file' : ($files->has($slug) ? 'edited file' : 'admin'),
                    'published' => $blog === null || $blog->is_published,
                    'updated' => $post['updated'] ?? '',
                ];
            })
            ->sortBy('title', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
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
     * @return Collection<int, array<string, mixed>>
     */
    private function files(): Collection
    {
        return collect(glob(resource_path('blogs/*.json')) ?: [])
            ->map(fn (string $path): ?array => $this->read($path))
            ->filter()
            ->values();
    }

    /**
     * @return Collection<string, Blog>
     */
    private function adminBlogs(): Collection
    {
        try {
            if (! Schema::hasTable('blogs')) {
                return collect();
            }

            return Blog::query()->get()->keyBy('slug');
        } catch (Throwable) {
            return collect(); // no database yet: the file articles still work
        }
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
