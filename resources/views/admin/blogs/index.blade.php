@extends('layouts.admin')

@section('title', 'Blogs | Admin Panel | DealzyCoup')

@section('content')
    <div class="animate-fadeIn">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="gradient-text text-3xl font-bold">Blogs</h2>
            <div class="flex w-full flex-wrap items-center justify-end gap-2 sm:w-auto">
                @include('partials.admin-table-search', [
                    'action' => route('admin.blogs.index'),
                    'id' => 'admin-blogs-search',
                    'label' => 'Search blogs',
                    'placeholder' => 'Search blogs',
                    'search' => $search,
                ])
                <a href="{{ route('admin.blogs.create') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-700">
                    <x-icon name="plus" class="h-4 w-4" />
                    Write Article
                </a>
            </div>
        </div>

        @if (session('status'))
            <p class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
                {{ session('status') }}</p>
        @endif

        <section class="admin-table-panel rounded-2xl border border-[#dde5d6] bg-white shadow-sm">
            <div class="admin-table-viewport">
                <table class="w-full min-w-[850px] table-fixed border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#e5e9df] text-left text-xs uppercase tracking-wide text-gray-500">
                            <th class="admin-table-title w-[40%] px-4 py-4">Article</th>
                            <th class="w-[16%] px-4 py-4">Category</th>
                            <th class="w-[15%] px-4 py-4">Status</th>
                            <th class="w-[15%] px-4 py-4">Updated</th>
                            <th class="admin-table-actions w-[14%] px-4 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($posts as $post)
                            <tr class="border-b border-[#edf0e8] transition hover:bg-paper/70">
                                <td class="admin-table-title px-4 py-4">
                                    <p class="truncate font-medium text-ink">{{ $post['title'] }}</p>
                                    <p class="mt-1 truncate text-xs text-gray-500">/blogs/{{ $post['slug'] }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="rounded-full border border-[#dde5d6] bg-paper px-2.5 py-1 text-xs text-ink">{{ $post['category'] }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    @if ($post['published'])
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-800">Published</span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">Draft</span>
                                    @endif
                                    @if ($post['source'] === 'edited file')
                                        <span class="mt-1 block text-xs text-gray-500">Edited here</span>
                                    @elseif ($post['source'] === 'file')
                                        <span class="mt-1 block text-xs text-gray-500">Built-in</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-ink">{{ $post['updated'] }}</td>
                                <td class="admin-table-actions px-4 py-4">
                                    <div class="flex justify-end gap-2">
                                        @if ($post['published'])
                                            <a href="{{ route('blogs.show', $post['slug']) }}" target="_blank" rel="noopener noreferrer"
                                                aria-label="View {{ $post['title'] }}" title="View"
                                                class="grid size-9 place-items-center rounded-lg border border-[#dde5d6] text-teal-800 transition hover:bg-paper">
                                                <x-icon name="eye" class="h-4 w-4" />
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.blogs.edit', $post['slug']) }}" aria-label="Edit {{ $post['title'] }}" title="Edit"
                                            class="grid size-9 place-items-center rounded-lg border border-[#dde5d6] text-teal-800 transition hover:bg-paper">
                                            <x-icon name="pencil" class="h-4 w-4" />
                                        </a>
                                        @if ($post['source'] !== 'file')
                                            <form method="POST" action="{{ route('admin.blogs.destroy', $post['slug']) }}"
                                                onsubmit="return confirm('{{ $post['source'] === 'edited file' ? 'Remove your edits and bring back the original article?' : 'Delete this article?' }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="{{ $post['source'] === 'edited file' ? 'Undo edits to' : 'Delete' }} {{ $post['title'] }}"
                                                    title="{{ $post['source'] === 'edited file' ? 'Undo edits' : 'Delete' }}"
                                                    class="grid size-9 place-items-center rounded-lg border border-[#dde5d6] text-red-600 transition hover:bg-red-50">
                                                    <x-icon name="{{ $post['source'] === 'edited file' ? 'rotate-ccw' : 'trash' }}" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-gray-500">
                                    {{ $search !== '' ? 'No articles match your search.' : 'No articles yet.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
