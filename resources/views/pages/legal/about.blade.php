@extends('layouts.app')

@section('title', 'About Us | DealzyCoup')
@section('description', 'Learn what DealzyCoup is: a coupon and deals website that sends you to the store to buy, with offers collected in one place.')
@section('canonical', route('about'))

@section('content')
    <div class="container mx-auto px-4 py-12">
        <article class="mx-auto max-w-3xl">
            <header class="mb-8">
                <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#dce3d4] bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#5b7048]">
                    <x-icon name="badge-check" class="h-4 w-4" aria-hidden="true" /> About DealzyCoup
                </p>
                <h1 class="font-display text-4xl font-semibold tracking-tight text-ink sm:text-5xl">About Us</h1>
            </header>

            <div class="space-y-5 text-[17px] leading-8 text-ink/85">
            <p>DealzyCoup is an online coupon and deals website. We collect coupon codes and discounts from online stores so you can find savings in one place.</p>
            <p>We are not a store and we do not sell products ourselves. When you click “Get deal” or “Get code”, we send you to the store’s own website, where you complete your purchase directly with that store.</p>
            <p>We aim to keep our offers current, but stores can change or end deals at any time. Always check the terms on the store’s website before you buy.</p>
            <p>Questions? Email us at <a href="mailto:info@dealzycoup.com" class="font-medium text-grape underline-offset-4 hover:underline">info@dealzycoup.com</a>.</p>
            </div>
        </article>
    </div>
@endsection
