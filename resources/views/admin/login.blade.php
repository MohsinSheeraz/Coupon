<!DOCTYPE html>
<html lang="en" class="light" style="color-scheme: light;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Sign In | DealzyCoup</title>
    <link rel="icon" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=DM+Sans:opsz,wght@9..40,100..1000&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-paper text-ink antialiased">
    <main class="login-shell grid min-h-screen lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)]">
        {{-- Brand panel: what the admin panel is for. Hidden on small screens, where the form comes first. --}}
        <section class="login-brand relative hidden overflow-hidden px-12 py-12 text-white lg:flex lg:flex-col xl:px-16" aria-hidden="true">
            <a href="{{ route('home') }}" tabindex="-1" class="relative z-10 inline-flex w-fit">
                <img src="/logo-wordmark-white.png" width="600" height="145" alt="DealzyCoup" class="h-9 w-auto">
            </a>

            <div class="relative z-10 my-auto max-w-md py-12">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-citrus">Admin Panel</p>
                <h2 class="mt-4 font-display text-[2.6rem] font-semibold leading-[1.08] tracking-tight">
                    Everything behind the deals, in one place.
                </h2>
                <p class="mt-4 text-base leading-relaxed text-white/70">
                    Keep stores, coupons, deals and blog articles up to date for every shopper who visits DealzyCoup.
                </p>

                <ul class="mt-10 space-y-4">
                    <li class="flex items-start gap-4">
                        <span class="login-feature-icon"><x-icon name="store" class="h-5 w-5" /></span>
                        <span><span class="block font-semibold">Stores and categories</span><span class="text-sm text-white/60">Logos, links and where each store appears.</span></span>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="login-feature-icon"><x-icon name="ticket-percent" class="h-5 w-5" /></span>
                        <span><span class="block font-semibold">Coupons and deals</span><span class="text-sm text-white/60">Codes, expiry dates and featured offers.</span></span>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="login-feature-icon"><x-icon name="square-pen" class="h-5 w-5" /></span>
                        <span><span class="block font-semibold">Blog articles</span><span class="text-sm text-white/60">Write, edit and publish shopping guides.</span></span>
                    </li>
                </ul>
            </div>

            <p class="relative z-10 flex items-center gap-2 text-sm text-white/55">
                <x-icon name="shield-check" class="h-4 w-4 text-citrus" />
                Private area for DealzyCoup staff. Every sign-in is checked and rate-limited.
            </p>
        </section>

        {{-- Sign-in form --}}
        <section class="flex flex-col px-5 py-8 sm:px-10">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex lg:hidden">
                    <img src="/logo-wordmark.png" width="600" height="145" alt="DealzyCoup" class="h-7 w-auto">
                </a>
                <a href="{{ route('home') }}" class="ml-auto inline-flex items-center gap-1.5 rounded-full px-3 py-2 text-sm font-medium text-ink/65 transition hover:bg-mist hover:text-ink">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Back to site
                </a>
            </div>

            <div class="mx-auto flex w-full max-w-[400px] flex-1 flex-col justify-center py-10">
                <span class="grid size-12 place-items-center rounded-2xl bg-ink text-citrus shadow-lg shadow-ink/15">
                    <x-icon name="lock" class="h-5 w-5" />
                </span>
                <h1 class="mt-6 font-display text-3xl font-semibold tracking-tight sm:text-[2.1rem]">Welcome back</h1>
                <p class="mt-2 text-[15px] leading-relaxed text-ink/60">Sign in with your admin username and password to manage DealzyCoup.</p>

                @if (! $configured)
                    <p class="mt-6 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm leading-relaxed text-amber-900" role="status">
                        Admin access is not configured. Set Email and Password in your private environment, then run <code class="rounded bg-amber-100 px-1">php artisan admin:sync</code>.
                    </p>
                @endif
                @if (isset($setupError))
                    <p class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">{{ $setupError }}</p>
                @endif
                @if ($errors->has('username') && old('username'))
                    <p class="mt-6 flex items-start gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                        <x-icon name="x" class="mt-0.5 h-4 w-4 shrink-0" />
                        {{ $errors->first('username') }}
                    </p>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="mt-8 space-y-5" data-login-form novalidate>
                    @csrf

                    <div>
                        <label for="username" class="mb-1.5 block text-sm font-medium">Username</label>
                        <div class="login-field">
                            <x-icon name="user" class="login-field-icon" />
                            <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" required autofocus
                                   aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                                   class="login-input" placeholder="you@example.com">
                        </div>
                        @if ($errors->has('username') && ! old('username'))
                            <p class="mt-1.5 text-sm text-red-700">{{ $errors->first('username') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
                        <div class="login-field">
                            <x-icon name="lock" class="login-field-icon" />
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                   aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                   class="login-input pr-12" placeholder="Enter your password">
                            <button type="button" data-password-toggle aria-label="Show password" aria-controls="password"
                                    class="absolute right-2 top-1/2 grid size-9 -translate-y-1/2 cursor-pointer place-items-center rounded-lg text-ink/50 transition hover:bg-mist hover:text-ink">
                                <x-icon name="eye" class="h-[18px] w-[18px]" data-password-show />
                                <x-icon name="eye-off" class="hidden h-[18px] w-[18px]" data-password-hide />
                            </button>
                        </div>
                        <p class="mt-1.5 hidden text-xs font-medium text-amber-700" data-caps-warning>Caps Lock is on.</p>
                        @error('password')
                            <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" data-login-submit @disabled(! $configured)
                            class="login-submit group inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl px-5 py-3.5 text-[15px] font-semibold">
                        <span data-login-label>Sign in</span>
                        <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" data-login-arrow />
                        <x-icon name="loader-circle" class="hidden h-4 w-4 animate-spin" data-login-spinner />
                    </button>
                </form>

                <p class="mt-8 flex items-center gap-2 text-xs leading-relaxed text-ink/50">
                    <x-icon name="shield-check" class="h-4 w-4 shrink-0 text-grape" />
                    After five wrong attempts, sign-in pauses for a minute to keep the account safe.
                </p>
            </div>

            <p class="text-center text-xs text-ink/40">© {{ date('Y') }} DealzyCoup. Admin access only.</p>
        </section>
    </main>

    <script>
        (() => {
            const password = document.getElementById('password');
            const toggle = document.querySelector('[data-password-toggle]');
            toggle?.addEventListener('click', () => {
                const showing = password.type === 'text';
                password.type = showing ? 'password' : 'text';
                toggle.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
                toggle.querySelector('[data-password-show]').classList.toggle('hidden', !showing);
                toggle.querySelector('[data-password-hide]').classList.toggle('hidden', showing);
                password.focus();
            });

            const caps = document.querySelector('[data-caps-warning]');
            const checkCaps = (event) => { if (event.getModifierState) caps.classList.toggle('hidden', !event.getModifierState('CapsLock')); };
            password?.addEventListener('keydown', checkCaps);
            password?.addEventListener('keyup', checkCaps);
            password?.addEventListener('blur', () => caps.classList.add('hidden'));

            const form = document.querySelector('[data-login-form]');
            const submit = document.querySelector('[data-login-submit]');
            form?.addEventListener('submit', (event) => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.querySelector(':invalid')?.focus();
                    form.reportValidity();
                    return;
                }
                submit.disabled = true;
                submit.querySelector('[data-login-label]').textContent = 'Signing in…';
                submit.querySelector('[data-login-arrow]').classList.add('hidden');
                submit.querySelector('[data-login-spinner]').classList.remove('hidden');
            });

            // Coming back with the back button should never show a stale "Signing in…" button.
            window.addEventListener('pageshow', (event) => { if (event.persisted) window.location.reload(); });
        })();
    </script>
</body>
</html>
