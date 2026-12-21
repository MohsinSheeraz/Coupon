@extends('layouts.app')

@php
    use App\Services\BlogRepository as Blogs;
    $seoTitle = $blog['seo']['title'] ?? null;
    $seoDescription = $blog['seo']['description'] ?? $blog['excerpt'];
    $searchUrl = route('search', ['q' => $blog['brand']]);
@endphp

@section('title', ($seoTitle ?: $blog['title']).' | DealzyCoup')
@section('description', $seoDescription)
@section('canonical', route('blogs.show', $blog['slug']))
@if (! empty($blog['image']))
    @section('og_image', asset(ltrim($blog['image']['src'], '/')))
@endif

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $blog['title'],
            'description' => $seoDescription,
            'author' => ['@type' => 'Organization', 'name' => 'DealzyCoup'],
            'publisher' => ['@type' => 'Organization', 'name' => 'DealzyCoup'],
            'mainEntityOfPage' => route('blogs.show', $blog['slug']),
            'image' => isset($blog['image']) ? asset(ltrim($blog['image']['src'], '/')) : null,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    <div class="container mx-auto px-4 py-10 sm:py-12">
        <article class="mx-auto max-w-3xl">
            <a href="{{ route('blogs.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-medium text-ink/70 transition-colors hover:text-grape">
                <x-icon name="arrow-left" class="h-4 w-4" /> All blogs
            </a>

            <header class="mb-8">
                <p class="mb-4 flex flex-wrap items-center gap-3 text-sm text-ink/70">
                    <a href="{{ route('blogs.index', ['category' => $blog['category']]) }}" class="rounded-full bg-grape/10 px-3 py-1 text-xs font-semibold text-grape-deep transition-colors hover:bg-grape/20">{{ $blog['category'] }}</a>
                    <span class="flex items-center gap-1.5"><x-icon name="clock" class="h-4 w-4" /> {{ $blog['readMinutes'] }} min read</span>
                    <span>Updated {{ $blog['updated'] }}</span>
                </p>
                <h1 class="font-display text-3xl font-semibold leading-tight tracking-tight text-ink sm:text-5xl sm:leading-[1.1]">{{ $blog['title'] }}</h1>
                <p class="mt-4 text-lg leading-relaxed text-gray-600">{{ $blog['lede'] ?? $blog['excerpt'] }}</p>
            </header>

            @if (! empty($blog['image']))
                <img src="{{ $blog['image']['src'] }}" width="{{ $blog['image']['width'] }}" height="{{ $blog['image']['height'] }}" alt="{{ $blog['image']['alt'] }}" class="mb-10 h-auto w-full rounded-3xl border border-[#e5e9df]">
            @endif

            @if (! empty($blog['stats']))
                <dl class="mb-10 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ($blog['stats'] as $stat)
                        <div class="rounded-2xl border border-[#e5e9df] bg-white p-4 text-center">
                            <dt class="font-display text-xl font-semibold text-grape-deep">{{ $stat['value'] }}</dt>
                            <dd class="mt-1 text-xs leading-snug text-ink/70">{{ $stat['label'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            <div class="space-y-5 text-[17px] leading-8 text-ink/85">
                @foreach ($blog['blocks'] as $block)
                    @switch($block['type'])
                        @case('h2')
                            <h2 class="pt-6 font-display text-2xl font-semibold tracking-tight text-ink sm:text-3xl">{{ $block['text'] }}</h2>
                            @break
                        @case('h3')
                            <h3 class="pt-2 font-display text-lg font-semibold text-grape-deep sm:text-xl">{{ $block['text'] }}</h3>
                            @break
                        @case('p')
                            <p>{{ Blogs::inline($block['text']) }}</p>
                            @break
                        @case('note')
                            <p class="rounded-2xl border border-[#e5e9df] bg-white px-5 py-4 text-sm italic leading-relaxed text-ink/70">{{ Blogs::inline($block['text']) }}</p>
                            @break
                        @case('callout')
                            <aside class="rounded-2xl border border-amber-300 bg-amber-50 px-5 py-4 text-base leading-relaxed text-ink/85">
                                <p class="font-semibold text-amber-900">{{ $block['title'] }}</p>
                                <p class="mt-1">{{ Blogs::inline($block['text']) }}</p>
                            </aside>
                            @break
                        @case('list')
                            <ul class="space-y-2.5">
                                @foreach ($block['items'] as $item)
                                    <li class="flex gap-3"><span class="mt-3 size-1.5 shrink-0 rounded-full bg-grape" aria-hidden="true"></span><span>{{ Blogs::inline($item) }}</span></li>
                                @endforeach
                            </ul>
                            @break
                        @case('steps')
                            <ol class="space-y-3">
                                @foreach ($block['items'] as $item)
                                    <li class="flex gap-4">
                                        <span class="mt-0.5 grid size-8 shrink-0 place-items-center rounded-full bg-grape text-sm font-semibold text-white">{{ $loop->iteration }}</span>
                                        <span>{{ Blogs::inline($item) }}</span>
                                    </li>
                                @endforeach
                            </ol>
                            @break
                        @case('table')
                            <div class="overflow-x-auto rounded-2xl border border-[#e5e9df] bg-white">
                                <table class="w-full min-w-[480px] text-left text-sm leading-relaxed">
                                    <thead class="bg-mist/60 text-ink">
                                        <tr>
                                            @foreach ($block['head'] as $heading)
                                                <th scope="col" class="px-4 py-3 font-semibold">{{ $heading }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#edf0e8]">
                                        @foreach ($block['rows'] as $row)
                                            <tr>
                                                @foreach ($row as $cell)
                                                    <td class="px-4 py-3 align-top {{ $loop->first ? 'w-1/3 font-medium text-ink' : 'text-ink/80' }}">{{ $cell }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @break
                        @case('offers')
                            <a href="{{ $searchUrl }}" class="inline-flex items-center gap-2 rounded-full bg-grape px-6 py-3 text-base font-semibold text-white transition-colors hover:bg-grape-deep">
                                See current {{ $blog['brand'] }} deals <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                            @break
                    @endswitch
                @endforeach
            </div>

            <aside class="mt-12 overflow-hidden rounded-3xl bg-ink p-8 text-white sm:p-10">
                <h2 class="font-display text-2xl font-semibold">{{ $blog['cta']['heading'] ?? 'Ready to save on '.$blog['brand'].'?' }}</h2>
                <p class="mt-2 max-w-xl leading-relaxed text-white/70">{{ $blog['cta']['text'] ?? 'Open the '.$blog['brand'].' page on DealzyCoup, pick a coupon or deal, and check out for less. New offers are added regularly.' }}</p>
                <a href="{{ $searchUrl }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-citrus px-6 py-3 font-semibold text-ink transition-opacity hover:opacity-90">
                    Find {{ $blog['brand'] }} coupons <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </aside>
        </article>

        @if ($related->isNotEmpty())
            <section class="mx-auto mt-16 max-w-6xl" aria-labelledby="related-heading">
                <h2 id="related-heading" class="mb-6 font-display text-2xl font-semibold text-ink">More to read</h2>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $post)
                        <a href="{{ route('blogs.show', $post['slug']) }}" class="group block overflow-hidden rounded-3xl border border-[#e5e9df] bg-white transition-all duration-300 hover:-translate-y-1 hover:border-[#b9c9ac]">
                            @if (! empty($post['image']))
                                <img src="{{ $post['image']['src'] }}" width="{{ $post['image']['width'] }}" height="{{ $post['image']['height'] }}" alt="" loading="lazy" class="aspect-[2/1] w-full object-cover">
                            @endif
                            <div class="p-6">
                            <span class="rounded-full bg-grape/10 px-3 py-1 text-xs font-semibold text-grape-deep">{{ $post['category'] }}</span>
                            <h3 class="mt-4 line-clamp-3 font-display text-lg font-semibold leading-snug text-ink transition-colors group-hover:text-grape">{{ $post['title'] }}</h3>
                            <p class="mt-3 flex items-center gap-2 text-sm text-ink/70"><x-icon name="clock" class="h-4 w-4 text-grape" /> {{ $post['readMinutes'] }} min read</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
