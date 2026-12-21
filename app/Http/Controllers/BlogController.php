<?php

namespace App\Http\Controllers;

use App\Services\BlogRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function __construct(private readonly BlogRepository $blogs) {}

    public function index(Request $request): View
    {
        $categories = $this->blogs->categories();
        $categoryValue = $request->query('category', '');
        $category = is_string($categoryValue) && $categories->contains($categoryValue) ? $categoryValue : '';

        $posts = $this->blogs->all()
            ->when($category !== '', fn ($posts) => $posts->where('category', $category))
            ->values();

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
