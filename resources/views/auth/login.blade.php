@php
    $cfg = \App\Models\SiteSetting::allValues();
    $locale = app()->getLocale();
    $supportedLocales = config('localization.supported', []);
    $curLocMeta = $supportedLocales[$locale] ?? ['code' => strtoupper($locale), 'name' => 'Bahasa Indonesia', 'dir' => 'ltr'];
    $htmlDir = $curLocMeta['dir'] ?? 'ltr';
@endphp
<!doctype html>
<html lang="{{ $locale }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F8F7F4">
    <title>{{ __('Portal Login') }} · {{ $cfg['site_short_name'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,500;6..72,600&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <style>
        :root {
            --bg: #F8F7F4;
            --surface: #FFFFFF;
            --ink: #141923;
            --muted: #5C6470;
            --subtle: #88919E;
            --rule: #E6E2D8;
            --rule-strong: #D3CEC2;
            --navy: #16325C;
            --navy-hover: #0E2344;
            --err-bg: #FEF3F2;
            --err-border: #FECDCA;
            --err-ink: #B42318;
            --ok-bg: #ECFDF3;
            --ok-border: #ABEFC6;
            --ok-ink: #067647;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            display: flex;
            flex-direction: column;
        }
        a { color: inherit; text-decoration: none; }

        .auth-topbar {
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
            padding: 20px 24px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .auth-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            padding: 6px 10px 6px 6px;
            border-radius: 6px;
            transition: color .15s ease, background .15s ease;
        }
        .auth-back:hover {
            color: var(--ink);
            background: rgba(20, 25, 35, .04);
        }
        .auth-edition {
            font-size: 12.5px;
            color: var(--subtle);
        }
        .auth-topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .auth-lang {
            position: relative;
        }
        .auth-lang > summary {
            list-style: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border: 1px solid var(--rule-strong);
            border-radius: 7px;
            background: var(--surface);
            color: var(--ink);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .auth-lang > summary::-webkit-details-marker { display: none; }
        .auth-lang-menu {
            position: absolute;
            inset-inline-end: 0;
            top: calc(100% + 6px);
            z-index: 40;
            min-width: 185px;
            padding: 5px;
            background: var(--surface);
            border: 1px solid var(--rule);
            border-radius: 10px;
            box-shadow: 0 12px 28px rgba(20, 25, 35, .1);
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .auth-lang-menu a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 12.5px;
            color: var(--ink);
        }
        .auth-lang-menu a:hover { background: rgba(20, 25, 35, .05); }
        .auth-lang-menu a.is-active { background: rgba(22, 50, 92, .08); color: var(--navy); font-weight: 600; }

        .auth-stage {
            flex: 1 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 20px 48px;
        }

        .auth-card {
            width: 100%;
            max-width: 410px;
            background: var(--surface);
            border: 1px solid var(--rule);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(20, 25, 35, .04), 0 12px 28px rgba(20, 25, 35, .04);
            padding: 32px 32px 28px;
        }

        .auth-masthead {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 20px;
            margin-bottom: 22px;
            border-bottom: 1px solid var(--rule);
        }
        .auth-masthead img {
            width: 34px;
            height: 34px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .auth-masthead-copy strong {
            display: block;
            font-family: 'Newsreader', Georgia, serif;
            font-size: 17px;
            font-weight: 600;
            letter-spacing: -.01em;
            color: var(--ink);
            line-height: 1.2;
        }
        .auth-masthead-copy span {
            display: block;
            font-size: 12px;
            color: var(--muted);
            margin-top: 2px;
        }

        .auth-title {
            margin: 0 0 6px;
            font-family: 'Newsreader', Georgia, serif;
            font-size: 25px;
            font-weight: 600;
            letter-spacing: -.02em;
            line-height: 1.2;
            color: var(--ink);
        }
        .auth-lead {
            margin: 0 0 22px;
            font-size: 13.5px;
            color: var(--muted);
        }

        .auth-alert {
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
            border: 1px solid;
        }
        .auth-alert.is-err {
            background: var(--err-bg);
            border-color: var(--err-border);
            color: var(--err-ink);
        }
        .auth-alert.is-ok {
            background: var(--ok-bg);
            border-color: var(--ok-border);
            color: var(--ok-ink);
        }

        .auth-field {
            margin-bottom: 16px;
        }
        .auth-label-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 6px;
        }
        .auth-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--ink);
        }
        .auth-toggle-pw {
            border: 0;
            background: none;
            padding: 0;
            font: inherit;
            font-size: 12px;
            font-weight: 500;
            color: var(--navy);
            cursor: pointer;
        }
        .auth-toggle-pw:hover {
            text-decoration: underline;
            text-underline-offset: 2px;
        }
        .auth-input {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            font: inherit;
            font-size: 14px;
            color: var(--ink);
            background: var(--surface);
            border: 1px solid var(--rule-strong);
            border-radius: 8px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .auth-input::placeholder {
            color: var(--subtle);
        }
        .auth-input:focus {
            outline: none;
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(22, 50, 92, .12);
        }

        .auth-remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--muted);
            cursor: pointer;
            margin: 2px 0 20px;
            user-select: none;
        }
        .auth-remember input {
            width: 15px;
            height: 15px;
            accent-color: var(--navy);
            margin: 0;
        }

        .auth-submit {
            width: 100%;
            height: 43px;
            border: 0;
            border-radius: 8px;
            background: var(--navy);
            color: #FFFFFF;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s ease;
        }
        .auth-submit:hover {
            background: var(--navy-hover);
        }
        .auth-submit:focus-visible {
            outline: 2px solid var(--navy);
            outline-offset: 2px;
        }

        .auth-links {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--rule);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px 14px;
            font-size: 12.5px;
            color: var(--muted);
        }
        .auth-links a {
            color: var(--navy);
            font-weight: 500;
        }
        .auth-links a:hover {
            text-decoration: underline;
            text-underline-offset: 2px;
        }
        .auth-links .sep {
            color: var(--rule-strong);
        }

        .auth-foot {
            margin-top: 20px;
            font-size: 12px;
            color: var(--subtle);
            text-align: center;
        }
        .auth-foot a {
            color: var(--muted);
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        @media (max-width: 480px) {
            .auth-card { padding: 26px 22px 24px; }
            .auth-edition { display: none; }
        }
    </style>
</head>
<body>
    <header class="auth-topbar">
        <a href="{{ route('home') }}" class="auth-back">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            <span>{{ __('Back to website') }}</span>
        </a>
        <div class="auth-topbar-right">
            <span class="auth-edition">{{ $cfg['site_short_name'] }} &middot; {{ $cfg['conference_dates_label'] }}</span>
            <details class="auth-lang">
                <summary>
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
                    <span>{{ $curLocMeta['code'] }}</span>
                </summary>
                <div class="auth-lang-menu">
                    @foreach ($supportedLocales as $locKey => $locMeta)
                        <a href="{{ route('locale.switch', ['locale' => $locKey, 'redirect' => '/login']) }}" class="{{ $locale === $locKey ? 'is-active' : '' }}">
                            <span>{{ $locMeta['name'] }}</span>
                            <span style="font-size: 11px; color: var(--subtle);">{{ $locMeta['code'] }}</span>
                        </a>
                    @endforeach
                </div>
            </details>
        </div>
    </header>

    <main class="auth-stage">
        <section class="auth-card" aria-labelledby="login-heading">
            <div class="auth-masthead">
                <img src="{{ asset('images/icsolt-emblem.png') }}" alt="{{ $cfg['site_short_name'] }}">
                <div class="auth-masthead-copy">
                    <strong>{{ $cfg['site_short_name'] }}</strong>
                    <span>{{ $cfg['destination'] }} &middot; {{ $cfg['conference_dates_short'] }}</span>
                </div>
            </div>

            <h1 id="login-heading" class="auth-title">{{ __('Portal Login') }}</h1>
            <p class="auth-lead">{{ __('Enter your registered email and password to continue.') }}</p>

            @if (session('status'))
                <div class="auth-alert is-ok" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="auth-alert is-err" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="auth-field">
                    <div class="auth-label-row">
                        <label for="login-email" class="auth-label">{{ __('Email address') }}</label>
                    </div>
                    <input
                        id="login-email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="nama@institusi.ac.id"
                        class="auth-input"
                    >
                </div>

                <div class="auth-field">
                    <div class="auth-label-row">
                        <label for="login-password" class="auth-label">{{ __('Password') }}</label>
                        <button type="button" id="toggle-pw-btn" class="auth-toggle-pw" aria-controls="login-password" aria-pressed="false">
                            {{ __('Show') }}
                        </button>
                    </div>
                    <input
                        id="login-password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="auth-input"
                    >
                </div>

                <label class="auth-remember">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>{{ __('Keep me signed in') }}</span>
                </label>

                <button type="submit" class="auth-submit">{{ __('Sign in') }}</button>
            </form>

            <nav class="auth-links" aria-label="{{ __('Conference links') }}">
                <a href="{{ route('registration') }}">{{ __('Conference Registration') }}</a>
                <span class="sep" aria-hidden="true">&middot;</span>
                <a href="{{ route('submission') }}">{{ __('Submit Abstract') }}</a>
                <span class="sep" aria-hidden="true">&middot;</span>
                <a href="{{ url('/contact') }}">{{ __('Contact') }}</a>
            </nav>
        </section>

        <p class="auth-foot">
            {{ __('Need help accessing your account?') }}
            <a href="mailto:{{ $cfg['contact_email'] }}">{{ $cfg['contact_email'] }}</a>
        </p>
    </main>

    <script>
        (function () {
            const btn = document.getElementById('toggle-pw-btn');
            const input = document.getElementById('login-password');
            if (!btn || !input) return;
            const showLabel = @json(__('Show'));
            const hideLabel = @json(__('Hide'));
            btn.addEventListener('click', function () {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                btn.textContent = isHidden ? hideLabel : showLabel;
                btn.setAttribute('aria-pressed', String(isHidden));
            });
        })();
    </script>
</body>
</html>
