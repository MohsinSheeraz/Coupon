@php
    $navLinks = [
        ['href' => '/', 'label' => 'Home'],
        ['label' => 'Offers', 'children' => [
            ['href' => '/coupons', 'label' => 'Coupons'],
            ['href' => '/deals', 'label' => 'Deals'],
        ]],
        ['href' => '/stores', 'label' => 'Stores'],
        ['href' => '/blogs', 'label' => 'Blogs'],
        ['href' => '/about', 'label' => 'About'],
        ['href' => '/contact', 'label' => 'Contact'],
    ];
    $currentPath = '/'.ltrim(request()->path(), '/');
    $isActive = fn (string $href) => $href === '/' ? $currentPath === '/' : str_starts_with($currentPath, $href);
    $isLinkActive = fn (array $link) => isset($link['children'])
        ? collect($link['children'])->contains(fn ($child) => $isActive($child['href']))
        : $isActive($link['href']);
    $isListingPage = collect(['/stores', '/deals', '/coupons'])
        ->contains(fn ($route) => $currentPath === $route || str_starts_with($currentPath, $route.'/'));
@endphp

<header
    id="site-header"
    class="sticky top-0 z-50 transition-all duration-300 bg-paper/90 backdrop-blur-sm"
    data-idle="bg-paper/90 backdrop-blur-sm"
    data-scrolled="bg-white/80 shadow-[0_1px_0_rgb(23_19_46/0.06),0_14px_30px_-16px_rgb(23_19_46/0.25)] backdrop-blur-xl"
>
    <div class="container mx-auto px-4">
        <div class="flex h-16 items-center justify-between md:gap-4">
            <a href="/" class="group flex items-center gap-2.5">
                <img src="/LogoMain.png" width="200" height="200" alt="" decoding="async">
            </a>

            <nav aria-label="Main" class="hidden items-center justify-center gap-1 md:flex">
                @foreach ($navLinks as $link)
                    @if (isset($link['children']))
                        <div class="group relative">
                            <button
                                type="button"
                                aria-haspopup="true"
                                class="relative inline-flex cursor-pointer items-center gap-1 px-3 py-2 text-sm font-medium transition-colors {{ $isLinkActive($link) ? 'text-grape' : 'text-ink/70 hover:text-ink' }}"
                            >
                                {{ $link['label'] }}
                                <x-icon name="chevron-down" class="h-4 w-4 transition-transform duration-200 group-hover:rotate-180 group-has-[:focus-visible]:rotate-180" aria-hidden="true" />
                                <span class="absolute inset-x-3 -bottom-0.5 h-0.5 origin-left rounded-full bg-grape transition-transform duration-300 {{ $isLinkActive($link) ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                            </button>
                            <div class="invisible absolute left-0 top-full z-50 min-w-44 pt-2 opacity-0 transition-all duration-150 group-has-[:focus-visible]:visible group-has-[:focus-visible]:opacity-100 group-hover:visible group-hover:opacity-100">
                                <div class="overflow-hidden rounded-2xl border border-[#e5e9df] bg-white p-1.5 shadow-[0_18px_40px_-18px_rgb(23_19_46/0.35)]">
                                    @foreach ($link['children'] as $child)
                                        <a
                                            href="{{ $child['href'] }}"
                                            class="block rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors {{ $isActive($child['href']) ? 'bg-grape/10 text-grape' : 'text-ink/80 hover:bg-mist' }}"
                                        >
                                            {{ $child['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <a
                            href="{{ $link['href'] }}"
                            class="group relative px-3 py-2 text-sm font-medium transition-colors {{ $isActive($link['href']) ? 'text-grape' : 'text-ink/70 hover:text-ink' }}"
                        >
                            {{ $link['label'] }}
                            <span class="absolute inset-x-3 -bottom-0.5 h-0.5 origin-left rounded-full bg-grape transition-transform duration-300 {{ $isActive($link['href']) ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                        </a>
                    @endif
                @endforeach
            </nav>

            

            <div class="hidden items-center gap-5 md:flex">
                @include('partials.site-search', ['showButton' => false, 'class' => 'w-10 shrink-0 items-center transition-[width] duration-300 ease-out focus-within:w-64'])
                            <a
                href="{{ route('admin.dashboard') }}"
                class="inline-flex shrink-0 items-center gap-2 rounded-full bg-ink px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-grape"
            >
                <x-icon name="users" class="h-4 w-4" aria-hidden="true" /> Admin Login
            </a>
            </div>

            <div class="flex items-center md:hidden">
                <button
                    id="mobile-menu-button"
                    type="button"
                    class="grid size-10 place-items-center rounded-full text-ink transition-colors hover:bg-mist"
                    aria-label="Toggle menu"
                    aria-expanded="false"
                >
                    <x-icon name="menu" class="h-6 w-6" data-icon-open />
                    <x-icon name="x" class="hidden h-6 w-6" data-icon-close />
                </button>
            </div>
        </div>


        @unless ($isListingPage)
            @include('partials.site-search', ['class' => 'pb-3 md:hidden'])
        @endunless

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="anim-menu hidden py-4 md:hidden">
            <div class="flex flex-col gap-1">
                @foreach ($navLinks as $link)
                    @if (isset($link['children']))
                        <p class="px-4 pb-1 pt-3 text-xs font-semibold uppercase tracking-wider text-ink/50">{{ $link['label'] }}</p>
                        @foreach ($link['children'] as $child)
                            <a
                                href="{{ $child['href'] }}"
                                class="rounded-xl py-3 pl-8 pr-4 font-medium transition-colors {{ $isActive($child['href']) ? 'bg-grape/10 text-grape' : 'text-ink/80 hover:bg-mist' }}"
                            >
                                {{ $child['label'] }}
                            </a>
                        @endforeach
                    @else
                        <a
                            href="{{ $link['href'] }}"
                            class="rounded-xl px-4 py-3 font-medium transition-colors {{ $isActive($link['href']) ? 'bg-grape/10 text-grape' : 'text-ink/80 hover:bg-mist' }}"
                        >
                            {{ $link['label'] }}
                        </a>
                    @endif
                @endforeach
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="mt-2 inline-flex items-center justify-center gap-2 rounded-xl border border-ink/15 bg-white px-4 py-3 font-medium text-ink transition-colors hover:bg-mist"
                >
                    <x-icon name="users" class="h-4 w-4" aria-hidden="true" /> Admin Login
                </a>
            </div>
        </div>
    </div>
</header>
