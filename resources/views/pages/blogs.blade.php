@extends('layouts.app')

@section('title', ($category ? $category.' Blogs' : 'Blogs: Shopping Guides & Reviews').' | DealzyCoup')
@section('description', 'Read DealzyCoup shopping guides and honest store reviews, with tips on shipping, returns and how to use coupon codes to save more.')
@section('canonical', route('blogs.index', array_filter(['category' => $category ?: null])))

@section('content')
    <div class="container mx-auto px-4 py-12">
        <section class="mx-auto max-w-7xl">
            <header class="mb-8 max-w-2xl">
                <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#dce3d4] bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#5b7048]">
                    <x-icon name="sparkles" class="h-4 w-4" aria-hidden="true" /> DealzyCoup Blog
                </p>
                <h1 class="font-display text-4xl font-semibold tracking-tight text-ink sm:text-5xl">
                    {{ $category ? $category : 'Shopping guides' }} <span class="text-grape">&amp; reviews</span>
                </h1>
                <p class="mt-3 text-base leading-relaxed text-gray-600">
                    What to know before you buy: shipping, returns, sizing and the smartest way to use a coupon code.
                </p>
            </header>

            <div class="chip-rail mb-8" data-chip-rail>
            <button type="button" class="chip-rail-nav chip-rail-nav--previous" data-chip-prev aria-label="Previous categories" hidden>
                <x-icon name="chevron-left" class="h-4 w-4" />
            </button>
            <nav aria-label="Blog categories" class="chip-rail-track" data-chip-track>
                <a href="{{ route('blogs.index') }}"
                   @if ($category === '') aria-current="page" @endif
                   class="whitespace-nowrap rounded-full border px-3.5 py-1.5 text-sm font-medium transition-colors {{ $category === '' ? 'border-ink bg-ink text-white' : 'bg-white text-gray-700 hover:border-grape hover:text-grape' }}">
                    All
                </a>
                @foreach ($categories as $name)
                    <a href="{{ route('blogs.index', ['category' => $name]) }}"
                       @if ($category === $name) aria-current="page" @endif
                       class="whitespace-nowrap rounded-full border px-3.5 py-1.5 text-sm font-medium transition-colors {{ $category === $name ? 'border-ink bg-ink text-white' : 'bg-white text-gray-700 hover:border-grape hover:text-grape' }}">
                        {{ $name }}
                    </a>
                @endforeach
            </nav>
            <button type="button" class="chip-rail-nav chip-rail-nav--next" data-chip-next aria-label="More categories" hidden>
                <x-icon name="chevron-right" class="h-4 w-4" />
            </button>
            </div>

            @if ($posts->hasPages())
                <div class="listing-pagination-row mb-6 justify-end">
                    @include('partials.listing-pagination', ['paginator' => $posts, 'pageSelectId' => 'blogs-page-select'])
                </div>
            @endif

            @if ($posts->isNotEmpty())
                <div class="stagger grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($posts as $post)
                        <a href="{{ route('blogs.show', $post['slug']) }}" class="group block h-full rounded-3xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-grape focus-visible:ring-offset-4">
                            <article class="flex h-full flex-col overflow-hidden rounded-3xl border border-[#e5e9df] bg-white shadow-[0_8px_24px_-18px_rgba(34,39,32,0.35)] transition-all duration-300 group-hover:-translate-y-1 group-hover:border-[#b9c9ac]">
                                @if (! empty($post['image']))
                                    <div class="relative aspect-[2/1] overflow-hidden bg-mist">
                                        <img src="{{ $post['image']['src'] }}" width="{{ $post['image']['width'] }}" height="{{ $post['image']['height'] }}" alt="{{ $post['image']['alt'] }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                        <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-grape-deep">{{ $post['category'] }}</span>
                                    </div>
                                @else
                                    <div class="relative flex aspect-[2/1] items-end justify-between overflow-hidden bg-gradient-to-br from-grape-deep via-grape to-mint p-5">
                                        <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-grape-deep">{{ $post['category'] }}</span>
                                        <span aria-hidden="true" class="font-display text-6xl font-semibold leading-none text-white/20">{{ mb_substr($post['brand'], 0, 1) }}</span>
                                    </div>
                                @endif
                                <div class="flex flex-1 flex-col p-6">
                                    <h2 class="line-clamp-3 font-display text-lg font-semibold leading-snug text-ink transition-colors group-hover:text-grape">{{ $post['title'] }}</h2>
                                    <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-gray-600">{{ $post['excerpt'] }}</p>
                                    <div class="mt-auto flex items-center justify-between gap-3 border-t border-[#edf0e8] pt-4 text-sm text-ink/70">
                                        <span class="flex items-center gap-2"><x-icon name="clock" class="h-4 w-4 text-grape" /> {{ $post['readMinutes'] }} min read</span>
                                        <span class="flex items-center gap-1 font-medium text-grape">Read <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1" /></span>
                                    </div>
                                </div>
                            </article>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="py-12 text-center text-gray-500">No blogs found in this category yet.</p>
            @endif
        </section>
    </div>
@endsection
