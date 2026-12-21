@extends('layouts.app')

@section('title', 'Affiliate Disclosure | DealzyCoup')
@section('description', 'DealzyCoup may earn a commission when you buy through links on our site, at no extra cost to you.')
@section('canonical', route('affiliate-disclosure'))

@section('content')
    <div class="container mx-auto px-4 py-12">
        <article class="mx-auto max-w-3xl">
            <header class="mb-8">
                <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#dce3d4] bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#5b7048]">
                    <x-icon name="badge-check" class="h-4 w-4" aria-hidden="true" /> Legal
                </p>
                <h1 class="font-display text-4xl font-semibold tracking-tight text-ink sm:text-5xl">Affiliate Disclosure</h1>
            </header>

            <div class="space-y-5 text-[17px] leading-8 text-ink/85">
            <p>DealzyCoup is a participant in affiliate programs. This means we may earn a commission when you click a link on our site and make a purchase at a store, at no extra cost to you.</p>
            <p>Commissions help us keep DealzyCoup free to use. They do not change the price you pay. Our listings do not include every deal available, and each store’s terms apply to every offer.</p>
            </div>
        </article>
    </div>
@endsection
