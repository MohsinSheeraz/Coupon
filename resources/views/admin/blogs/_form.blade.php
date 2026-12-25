@php
    $input = 'w-full rounded-lg border border-ink/15 bg-white px-3 py-2.5 focus:border-grape focus:outline-none focus:ring-2 focus:ring-grape/20';
    $value = fn (string $key) => old($key, $form[$key] ?? '');
@endphp

<form method="POST" action="{{ $slug ? route('admin.blogs.update', $slug) : route('admin.blogs.store') }}" enctype="multipart/form-data" class="mx-auto max-w-6xl space-y-6">
    @csrf
    @if ($slug)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            <p class="mb-2 font-semibold">Please correct the following:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($isEditedFile)
        <p class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            This is a built-in article you have edited. Your version is the one shown on the site. To go back to the original, use “Undo edits” on the Blogs list.
        </p>
    @elseif ($hasFile)
        <p class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-900">
            This is a built-in article. Saving it here stores your edited version, which then replaces the original on the site.
        </p>
    @endif

    <section data-slot="card" class="rounded-2xl p-6 sm:p-8">
        <header class="mb-6 border-b border-[#e5e9df] pb-4">
            <h3 class="text-lg font-semibold text-teal-900">Article Details</h3>
        </header>

        <div class="grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="title" class="mb-1.5 block text-sm font-medium">Title</label>
                <input id="title" name="title" data-blog-title value="{{ $value('title') }}" maxlength="255" required class="{{ $input }}" placeholder="e.g. Save on Projectors With Aurzen Coupons">
                @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="slug" class="mb-1.5 block text-sm font-medium">URL Slug</label>
                <input id="slug" name="slug" data-blog-slug value="{{ $value('slug') }}" maxlength="120" required pattern="[a-z0-9-]+" @readonly($hasFile) class="{{ $input }} {{ $hasFile ? 'bg-paper text-gray-500' : '' }}" placeholder="e.g. aurzen">
                <p class="mt-1 text-xs text-gray-500">Article page: /blogs/<span data-blog-slug-preview>{{ $value('slug') ?: 'article-slug' }}</span>{{ $hasFile ? ' (built-in articles keep their URL)' : '' }}</p>
                @error('slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="brand" class="mb-1.5 block text-sm font-medium">Store / Brand</label>
                <input id="brand" name="brand" value="{{ $value('brand') }}" maxlength="120" required class="{{ $input }}" placeholder="e.g. Aurzen">
                <p class="mt-1 text-xs text-gray-500">Used for the “See current deals” button and the closing box.</p>
                @error('brand')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="category" class="mb-1.5 block text-sm font-medium">Category</label>
                <input id="category" name="category" list="blog-categories" value="{{ $value('category') }}" maxlength="80" required class="{{ $input }}" placeholder="Pick one or type a new category">
                <datalist id="blog-categories">
                    @foreach ($categories as $category)
                        <option value="{{ $category }}"></option>
                    @endforeach
                </datalist>
                @error('category')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="read_minutes" class="mb-1.5 block text-sm font-medium">Reading Time <span class="text-gray-500">(minutes, optional)</span></label>
                <input id="read_minutes" name="read_minutes" type="number" min="1" max="120" value="{{ $value('read_minutes') }}" class="{{ $input }}" placeholder="Worked out from the length if empty">
                @error('read_minutes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="excerpt" class="mb-1.5 block text-sm font-medium">Short Summary</label>
                <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" required class="{{ $input }}" placeholder="One or two sentences shown on the blog list and in search results.">{{ $value('excerpt') }}</textarea>
                @error('excerpt')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="lede" class="mb-1.5 block text-sm font-medium">Intro Paragraph <span class="text-gray-500">(optional)</span></label>
                <textarea id="lede" name="lede" rows="3" maxlength="2000" class="{{ $input }}" placeholder="Shown large under the title. Leave empty to show the short summary there.">{{ $value('lede') }}</textarea>
                @error('lede')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    <section data-slot="card" class="rounded-2xl p-6 sm:p-8">
        <header class="mb-6 border-b border-[#e5e9df] pb-4">
            <h3 class="text-lg font-semibold text-teal-900">Cover Image</h3>
        </header>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium">Upload Image</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-ink/15 bg-white text-sm file:mr-3 file:border-0 file:bg-paper file:px-4 file:py-2.5">
                <p class="mt-1 text-xs text-gray-500">JPG, PNG or WebP, up to 4 MB. A wide image works best, such as 1600 × 667 px.</p>
                @error('image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="image_alt" class="mb-1.5 block text-sm font-medium">Image Description <span class="text-gray-500">(alt text)</span></label>
                <input id="image_alt" name="image_alt" value="{{ $value('image_alt') }}" maxlength="255" class="{{ $input }}" placeholder="e.g. Aurzen coupons and deals on DealzyCoup">
                @error('image_alt')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            @if ($form['image'])
                <div class="flex items-center gap-3 rounded-xl border border-ink/10 bg-paper p-3 md:col-span-2">
                    <img src="{{ $form['image'] }}" alt="" class="h-16 w-36 rounded-lg bg-white object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium">Current cover image</p>
                        <p class="truncate text-xs text-gray-500">{{ $form['image'] }}</p>
                    </div>
                    <label class="inline-flex shrink-0 cursor-pointer items-center gap-2 rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-semibold text-red-700">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-red-300 text-red-600 focus:ring-red-500">
                        Remove image
                    </label>
                </div>
            @endif
        </div>
    </section>

    <section data-slot="card" class="rounded-2xl p-6 sm:p-8">
        <header class="mb-6 border-b border-[#e5e9df] pb-4">
            <h3 class="text-lg font-semibold text-teal-900">Article Body</h3>
        </header>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
            <div>
                <label for="body" class="sr-only">Article body</label>
                <textarea id="body" name="body" rows="28" required class="{{ $input }} font-mono text-sm leading-6" placeholder="## About the store&#10;&#10;Write a paragraph here.&#10;&#10;- A bullet point&#10;- Another one">{{ $value('body') }}</textarea>
                @error('body')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <aside class="h-fit rounded-xl border border-[#e5e9df] bg-paper p-4 text-sm leading-6 text-ink/80">
                <p class="mb-2 font-semibold text-ink">How to format</p>
                <dl class="space-y-2">
                    <div><dt class="font-mono text-xs text-teal-800">## Heading</dt><dd>Section heading</dd></div>
                    <div><dt class="font-mono text-xs text-teal-800">### Heading</dt><dd>Smaller heading, e.g. a question</dd></div>
                    <div><dt class="font-mono text-xs text-teal-800">Plain text</dt><dd>A paragraph. Leave an empty line between paragraphs.</dd></div>
                    <div><dt class="font-mono text-xs text-teal-800">- item</dt><dd>Bullet list, one item per line</dd></div>
                    <div><dt class="font-mono text-xs text-teal-800">1. step</dt><dd>Numbered steps, one per line</dd></div>
                    <div><dt class="font-mono text-xs text-teal-800">&gt; text</dt><dd>Small grey note</dd></div>
                    <div><dt class="font-mono text-xs text-teal-800">!&gt; Title | text</dt><dd>Yellow warning box</dd></div>
                    <div><dt class="font-mono text-xs text-teal-800">| Topic | Details |</dt><dd>A table. The first row is the header; add one row per line.</dd></div>
                    <div><dt class="font-mono text-xs text-teal-800">[offers]</dt><dd>“See current deals” button</dd></div>
                    <div><dt class="font-mono text-xs text-teal-800">**bold**</dt><dd>Bold words inside any text</dd></div>
                </dl>
            </aside>
        </div>
    </section>

    <section data-slot="card" class="rounded-2xl p-6 sm:p-8">
        <header class="mb-6 border-b border-[#e5e9df] pb-4">
            <h3 class="text-lg font-semibold text-teal-900">Extras <span class="text-sm font-normal text-gray-500">(all optional)</span></h3>
        </header>

        <div class="grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="stats" class="mb-1.5 block text-sm font-medium">Quick Facts Strip</label>
                <textarea id="stats" name="stats" rows="4" maxlength="2000" class="{{ $input }} font-mono text-sm" placeholder="Free | shipping on all orders&#10;30 days | returns">{{ $value('stats') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">One fact per line: <span class="font-mono">value | label</span>. Shown as small boxes under the title.</p>
                @error('stats')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="cta_heading" class="mb-1.5 block text-sm font-medium">Closing Box Heading</label>
                <input id="cta_heading" name="cta_heading" value="{{ $value('cta_heading') }}" maxlength="160" class="{{ $input }}" placeholder="e.g. Ready to start movie night?">
                @error('cta_heading')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="cta_text" class="mb-1.5 block text-sm font-medium">Closing Box Text</label>
                <input id="cta_text" name="cta_text" value="{{ $value('cta_text') }}" maxlength="500" class="{{ $input }}" placeholder="e.g. Visit the store page on DealzyCoup…">
                @error('cta_text')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="seo_title" class="mb-1.5 block text-sm font-medium">SEO Title</label>
                <input id="seo_title" name="seo_title" value="{{ $value('seo_title') }}" maxlength="160" class="{{ $input }}" placeholder="Uses the article title if empty">
                @error('seo_title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="seo_description" class="mb-1.5 block text-sm font-medium">SEO Description</label>
                <input id="seo_description" name="seo_description" value="{{ $value('seo_description') }}" maxlength="320" class="{{ $input }}" placeholder="Uses the short summary if empty">
                @error('seo_description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    <footer class="flex flex-col-reverse items-stretch justify-between gap-3 sm:flex-row sm:items-center">
        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $form['is_published'])) class="rounded border-ink/20 text-grape focus:ring-grape">
            Published (untick to save as a draft that is not shown on the site)
        </label>
        <div class="flex flex-col-reverse gap-3 sm:flex-row">
            <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center justify-center rounded-full border border-ink/15 px-5 py-2.5 text-sm font-semibold text-ink transition hover:bg-paper">Cancel</a>
            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800">
                {{ $slug ? 'Update Article' : 'Save Article' }}
            </button>
        </div>
    </footer>
</form>

@unless ($hasFile)
    <script>
        // Fill the slug from the title until the slug is typed by hand.
        (() => {
            const title = document.querySelector('[data-blog-title]');
            const slug = document.querySelector('[data-blog-slug]');
            const preview = document.querySelector('[data-blog-slug-preview]');
            if (!title || !slug) return;
            let edited = slug.value !== '';
            const slugify = (text) => text.toLowerCase().normalize('NFKD').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 120);
            const show = () => { if (preview) preview.textContent = slug.value || 'article-slug'; };
            title.addEventListener('input', () => { if (!edited) { slug.value = slugify(title.value); show(); } });
            slug.addEventListener('input', () => { edited = slug.value !== ''; show(); });
            slug.addEventListener('change', () => { slug.value = slugify(slug.value); show(); });
        })();
    </script>
@endunless
