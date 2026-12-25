<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogRequest;
use App\Models\Blog;
use App\Services\BlogMarkup;
use App\Services\BlogRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

/**
 * Write, edit and remove blog articles from the admin panel.
 * Articles that live as JSON files can be edited too: saving one stores an admin copy that
 * replaces the file on the site, and deleting that copy brings the file version back.
 */
class BlogController extends Controller
{
    public function __construct(private readonly BlogRepository $blogs) {}

    public function index(Request $request): View
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';

        $posts = $this->blogs->forAdmin()
            ->when($search !== '', fn ($posts) => $posts->filter(
                fn (array $post): bool => str_contains(mb_strtolower($post['title'].' '.$post['slug'].' '.$post['category']), mb_strtolower($search))
            ))
            ->values();

        return view('admin.blogs.index', compact('posts', 'search'));
    }

    public function create(): View
    {
        return view('admin.blogs.create', [
            'form' => $this->emptyForm(),
            'categories' => $this->blogs->categories(),
        ]);
    }

    public function store(BlogRequest $request): RedirectResponse
    {
        $blog = Blog::query()->create($this->attributes($request, null));

        return redirect()
            ->route('admin.blogs.index')
            ->with('status', $blog->is_published
                ? "Article “{$blog->title}” published."
                : "Article “{$blog->title}” saved as a draft.");
    }

    public function edit(string $blog): View
    {
        $existing = Blog::query()->where('slug', $blog)->first();
        $file = $this->blogs->findFile($blog);

        abort_if($existing === null && $file === null, 404);

        return view('admin.blogs.edit', [
            'slug' => $blog,
            'form' => $existing ? $this->formFromBlog($existing) : $this->formFromPost($file),
            'categories' => $this->blogs->categories(),
            'hasFile' => $file !== null,
            'isEditedFile' => $existing !== null && $file !== null,
        ]);
    }

    public function update(BlogRequest $request, string $blog): RedirectResponse
    {
        $existing = Blog::query()->where('slug', $blog)->first();
        $file = $this->blogs->findFile($blog);

        abort_if($existing === null && $file === null, 404);

        if ($existing === null) {
            // first edit of a file article: start the admin copy from the file's cover image
            $existing = new Blog([
                'image' => $file['image']['src'] ?? null,
                'image_width' => $file['image']['width'] ?? null,
                'image_height' => $file['image']['height'] ?? null,
            ]);
        }

        $attributes = $this->attributes($request, $existing);

        if ($file !== null) {
            $attributes['slug'] = $blog; // a file article keeps its URL, so the copy replaces it
        }

        $existing->fill($attributes)->save();

        return redirect()
            ->route('admin.blogs.index')
            ->with('status', "Article “{$existing->title}” updated.");
    }

    public function destroy(string $blog): RedirectResponse
    {
        $existing = Blog::query()->where('slug', $blog)->first();

        if ($existing === null) {
            return redirect()
                ->route('admin.blogs.index')
                ->with('status', 'This article is stored as a file. To hide it, edit it and untick “Published”.');
        }

        $title = $existing->title;
        $this->deleteUploadedImage($existing->image);
        $existing->delete();

        $restored = $this->blogs->findFile($blog) !== null;

        return redirect()
            ->route('admin.blogs.index')
            ->with('status', $restored
                ? "Your edits to “{$title}” were removed; the original article is back."
                : "Article “{$title}” deleted.");
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(BlogRequest $request, ?Blog $blog): array
    {
        $data = $request->validated();
        $attributes = [
            'slug' => $data['slug'],
            'title' => $data['title'],
            'brand' => $data['brand'],
            'category' => $data['category'],
            'excerpt' => $data['excerpt'],
            'lede' => $data['lede'] ?? null,
            'body' => $data['body'],
            'blocks' => BlogMarkup::toBlocks($data['body']),
            'stats' => BlogMarkup::statsFromText($data['stats'] ?? null),
            'read_minutes' => $data['read_minutes'] ?? null,
            'cta_heading' => $data['cta_heading'] ?? null,
            'cta_text' => $data['cta_text'] ?? null,
            'seo_title' => $data['seo_title'] ?? null,
            'seo_description' => $data['seo_description'] ?? null,
            'image_alt' => $data['image_alt'] ?? null,
            'is_published' => $data['is_published'],
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->storePublicly('blog-images', 'public');

            if (! is_string($path)) {
                throw new RuntimeException('The cover image could not be saved.');
            }

            [$width, $height] = @getimagesize(Storage::disk('public')->path($path)) ?: [null, null];
            $this->deleteUploadedImage($blog?->image);
            $attributes += ['image' => '/storage/'.$path, 'image_width' => $width, 'image_height' => $height];
        } elseif ($request->boolean('remove_image')) {
            $this->deleteUploadedImage($blog?->image);
            $attributes += ['image' => null, 'image_width' => null, 'image_height' => null];
        }

        return $attributes;
    }

    private function deleteUploadedImage(?string $image): void
    {
        if (is_string($image) && str_starts_with($image, '/storage/blog-images/')) {
            Storage::disk('public')->delete(substr($image, strlen('/storage/')));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyForm(): array
    {
        return [
            'title' => '', 'slug' => '', 'brand' => '', 'category' => '', 'excerpt' => '', 'lede' => '',
            'body' => '', 'stats' => '', 'read_minutes' => null, 'cta_heading' => '', 'cta_text' => '',
            'seo_title' => '', 'seo_description' => '', 'image' => null, 'image_alt' => '', 'is_published' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formFromBlog(Blog $blog): array
    {
        return [
            'title' => $blog->title, 'slug' => $blog->slug, 'brand' => $blog->brand, 'category' => $blog->category,
            'excerpt' => $blog->excerpt, 'lede' => $blog->lede, 'body' => $blog->body,
            'stats' => BlogMarkup::statsToText($blog->stats ?? []), 'read_minutes' => $blog->read_minutes,
            'cta_heading' => $blog->cta_heading, 'cta_text' => $blog->cta_text, 'seo_title' => $blog->seo_title,
            'seo_description' => $blog->seo_description, 'image' => $blog->image, 'image_alt' => $blog->image_alt,
            'is_published' => $blog->is_published,
        ];
    }

    /**
     * @param  array<string, mixed>  $post
     * @return array<string, mixed>
     */
    private function formFromPost(array $post): array
    {
        return [
            'title' => $post['title'], 'slug' => $post['slug'], 'brand' => $post['brand'] ?? '',
            'category' => $post['category'] ?? '', 'excerpt' => $post['excerpt'] ?? '', 'lede' => $post['lede'] ?? '',
            'body' => BlogMarkup::fromBlocks($post['blocks'] ?? []), 'stats' => BlogMarkup::statsToText($post['stats'] ?? []),
            'read_minutes' => $post['readMinutes'] ?? null, 'cta_heading' => $post['cta']['heading'] ?? '',
            'cta_text' => $post['cta']['text'] ?? '', 'seo_title' => $post['seo']['title'] ?? '',
            'seo_description' => $post['seo']['description'] ?? '', 'image' => $post['image']['src'] ?? null,
            'image_alt' => $post['image']['alt'] ?? '', 'is_published' => true,
        ];
    }
}
