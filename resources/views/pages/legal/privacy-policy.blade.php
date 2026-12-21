@extends('layouts.app')

@section('title', 'Privacy Policy | DealzyCoup')
@section('description', 'How DealzyCoup collects, uses and shares information, including cookies, the Meta Pixel and your data protection choices.')
@section('canonical', route('privacy-policy'))

@section('content')
    <div class="container mx-auto px-4 py-12">
        <article class="mx-auto max-w-3xl">
            <header class="mb-8">
                <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#dce3d4] bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#5b7048]">
                    <x-icon name="badge-check" class="h-4 w-4" aria-hidden="true" /> Legal
                </p>
                <h1 class="font-display text-4xl font-semibold tracking-tight text-ink sm:text-5xl">Privacy Policy</h1>
                <p class="mt-3 text-sm text-ink/60">Last updated: December 20, 2026</p>
            </header>

            <div class="space-y-5 text-[17px] leading-8 text-ink/85">
            <p>DealzyCoup (“we”, “us”) operates dealzycoup.com. This policy explains what information we collect and how we use it. DealzyCoup is available to visitors in many countries, including the United Kingdom and the European Union. We are the data controller for the information described below.</p>
            <h2 class="pt-4 font-display text-xl font-semibold text-ink sm:text-2xl">Information we collect</h2>
            <ul class="space-y-2.5">
                <li class="flex gap-3"><span class="mt-3 size-1.5 shrink-0 rounded-full bg-grape" aria-hidden="true"></span><span>Usage information, such as pages visited, links clicked, device type, browser, and approximate location, collected through cookies and similar technologies.</span></li>
                <li class="flex gap-3"><span class="mt-3 size-1.5 shrink-0 rounded-full bg-grape" aria-hidden="true"></span><span>Information you send us, such as your email address and message when you contact us.</span></li>
            </ul>
            <h2 class="pt-4 font-display text-xl font-semibold text-ink sm:text-2xl">Cookies and tracking tools</h2>
            <p>We use cookies and similar tools to run the site and understand how it is used. These include the Meta (Facebook) Pixel, which helps us measure the results of our ads and show relevant ads. When you click a link to a store, the store’s affiliate network may also place a cookie so that we can be credited for the referral.</p>
            <p>We only use non-essential cookies, including the Meta Pixel, if you accept them in our cookie banner. You can change your choice at any time, and you can also block or delete cookies in your browser settings. You can also manage ad preferences in your Facebook account settings. Some features may not work if you block cookies.</p>
            <h2 class="pt-4 font-display text-xl font-semibold text-ink sm:text-2xl">How we use information</h2>
            <p>To operate and improve the site, measure ad performance, respond to your messages, prevent fraud and abuse, and meet legal obligations. Our legal bases are your consent (for non-essential cookies and the Meta Pixel), our legitimate interests in running and improving the site, and legal obligations. We keep information only as long as needed for these purposes.</p>
            <h2 class="pt-4 font-display text-xl font-semibold text-ink sm:text-2xl">Sharing</h2>
            <p>We do not sell your personal information. We share information with service providers and partners such as Meta, analytics providers, and affiliate networks, only as needed for the purposes above or when the law requires it. Some of these providers, such as Meta, may process data outside your country, including in the United States, with the safeguards that applicable law requires.</p>
            <h2 class="pt-4 font-display text-xl font-semibold text-ink sm:text-2xl">Third-party sites</h2>
            <p>Our site links to store websites. Their privacy practices are their own, and we are not responsible for them.</p>
            <h2 class="pt-4 font-display text-xl font-semibold text-ink sm:text-2xl">Children</h2>
            <p>DealzyCoup is not intended for children under 16, and we do not knowingly collect their information.</p>
            <h2 class="pt-4 font-display text-xl font-semibold text-ink sm:text-2xl">Your choices</h2>
            <p>Under UK and EU data protection law, and similar laws in other countries, you can ask to access, correct, or delete your information, object to or restrict how we use it, and withdraw your consent at any time. Email info@dealzycoup.com and we will reply within one month. You can also complain to your local data protection authority, such as the Information Commissioner’s Office (ico.org.uk) in the UK.</p>
            <h2 class="pt-4 font-display text-xl font-semibold text-ink sm:text-2xl">Changes</h2>
            <p>We may update this policy and will change the date above when we do.</p>
            <h2 class="pt-4 font-display text-xl font-semibold text-ink sm:text-2xl">Contact</h2>
            <p><a href="mailto:info@dealzycoup.com" class="font-medium text-grape underline-offset-4 hover:underline">info@dealzycoup.com</a></p>
            </div>
        </article>
    </div>
@endsection
