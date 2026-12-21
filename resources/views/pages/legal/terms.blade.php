@extends('layouts.app')

@section('title', 'Terms & Conditions | DealzyCoup')
@section('description', 'The terms for using dealzycoup.com, including how offers, third-party links and liability work.')
@section('canonical', route('terms'))

@section('content')
    <div class="container mx-auto px-4 py-12">
        <article class="mx-auto max-w-3xl">
            <header class="mb-8">
                <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#dce3d4] bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#5b7048]">
                    <x-icon name="badge-check" class="h-4 w-4" aria-hidden="true" /> Legal
                </p>
                <h1 class="font-display text-4xl font-semibold tracking-tight text-ink sm:text-5xl">Terms &amp; Conditions</h1>
                <p class="mt-3 text-sm text-ink/60">Last updated: December 20, 2026</p>
            </header>

            <div class="space-y-5 text-[17px] leading-8 text-ink/85">
            <p>By using dealzycoup.com you agree to these terms.</p>
            <p><strong>What we provide.</strong> DealzyCoup lists coupons and deals from third-party stores for information only. We are not the seller of any product and we are not responsible for purchases you make on other websites.</p>
            <p><strong>Offers.</strong> Offers, prices, and codes are set by the stores. They can change, expire, or be withdrawn at any time, and we do not guarantee that any code or deal will work. Please read each store’s terms before buying.</p>
            <p><strong>Third-party links.</strong> Links to other websites are provided for your convenience. We do not control those sites and are not responsible for their content or practices.</p>
            <p><strong>Acceptable use.</strong> Do not misuse the site, try to disrupt it, or copy our content for commercial use without our permission.</p>
            <p><strong>No warranty.</strong> The site is provided “as is” without warranties of any kind.</p>
            <p><strong>Limitation of liability.</strong> To the fullest extent allowed by law, DealzyCoup is not liable for any loss or damage arising from your use of the site or from purchases made on third-party websites.</p>
            <p><strong>Changes.</strong> We may update these terms from time to time. Continued use of the site means you accept the updated terms.</p>
            <p><strong>Governing law.</strong> These terms are governed by the laws of England and Wales. Nothing in these terms limits your legal rights as a consumer or any liability that cannot be excluded by law.</p>
            <p><strong>Contact.</strong> <a href="mailto:info@dealzycoup.com" class="font-medium text-grape underline-offset-4 hover:underline">info@dealzycoup.com</a></p>
            </div>
        </article>
    </div>
@endsection
