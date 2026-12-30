<?php

namespace App\Http\Controllers;

use App\Services\BlogRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class BlogController extends Controller
{
    private const PER_PAGE = 16;

    public function __construct(private readonly BlogRepository $blogs) {}

    public function index(Request $request): View
    {
        $categories = $this->blogs->categories();
        $categoryValue = $request->query('category', '');
        $category = is_string($categoryValue) && $categories->contains($categoryValue) ? $categoryValue : '';

        $matching = $this->blogs->all()
            ->when($category !== '', fn ($posts) => $posts->where('category', $category))
            ->values();

        $lastPage = max(1, (int) ceil($matching->count() / self::PER_PAGE));
        $page = min(max(1, (int) $request->integer('page', 1)), $lastPage);

        $posts = new LengthAwarePaginator(
            $matching->forPage($page, self::PER_PAGE)->values(),
            $matching->count(),
            self::PER_PAGE,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        return view('pages.blogs', compact('posts', 'categories', 'category'));
    }

    public function show(string $slug): View
    {
        $blog = $this->blogs->find($slug);

        abort_if($blog === null, 404);

        return view('pages.blog', [
            'blog' => $blog,
            'related' => $this->blogs->related($blog),
        ]);
    }
}
