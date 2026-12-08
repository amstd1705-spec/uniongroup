@php
    $locale = app()->getLocale();
    $supported = config('localization.supported', []);
    $dir = $supported[$locale]['dir'] ?? 'ltr';
@endphp
<!doctype html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B2D6B">
    <meta name="description" content="@yield('meta_description', __('An interdisciplinary conference connecting social sciences, language and linguistics, and tourism and hospitality.'))">
    <title>@yield('title', __('ICSoLT 2027 | International Conference on Social Sciences, Language, and Tourism'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if ($locale === 'ar')
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @endif
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('images/icsolt-emblem.png') }}">
    <meta property="og:image" content="{{ asset('images/icsolt-logo-full.png') }}">
    <link rel="stylesheet" href="{{ asset('css/icsolt.css') }}?v={{ filemtime(public_path('css/icsolt.css')) }}">
    @stack('head')
</head>
<body>
    <a class="skip-link" href="#main-content">{{ __('Skip to main content') }}</a>
    @include('partials.navbar')

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer')

    <svg class="icon-library" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
        <symbol id="icon-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></symbol>
        <symbol id="icon-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></symbol>
        <symbol id="icon-location" viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
        <symbol id="icon-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></symbol>
        <symbol id="icon-book" viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22V5.5Z"/><path d="M4 17a2.5 2.5 0 0 1 2.5-2.5H20"/></symbol>
        <symbol id="icon-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
        <symbol id="icon-languages" viewBox="0 0 24 24"><path d="m5 8 6 6M4 14l6-6 2-3M2 5h12M7 2v3M14 21l5-12 5 12M16 17h6"/></symbol>
        <symbol id="icon-compass" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m16.2 7.8-2.8 5.6-5.6 2.8 2.8-5.6 5.6-2.8Z"/></symbol>
        <symbol id="icon-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></symbol>
        <symbol id="icon-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></symbol>
    </svg>

    @php
        $jsI18n = [
            'countdownUnavailable' => __('The abstract deadline countdown is unavailable.'),
            'countdownExpired' => __('The abstract submission deadline has passed.'),
            'word' => __('word'),
            'words' => __('words'),
            'formInvalid' => __('Please review the highlighted fields and complete the form requirements.'),
            'abstractWordRange' => __('The abstract must contain 150–250 words. This draft contains :count words.'),
            'formPreviewSuccess' => __('Preview validated in this browser only. Nothing has been sent or stored.'),
        ];
    @endphp
    <script>
        window.ICSOLT_I18N = @json($jsI18n);
    </script>
    <script src="{{ asset('js/icsolt.js') }}?v={{ filemtime(public_path('js/icsolt.js')) }}" defer></script>
    <div id="google_translate_element" style="display:none;" aria-hidden="true"></div>
    <style>
        .goog-te-banner-frame.skiptranslate,
        .goog-te-gadget-icon,
        #goog-gt-tt,
        .goog-te-balloon-frame,
        iframe.skiptranslate { display: none !important; }
        body { top: 0 !important; position: static !important; }
    </style>
    @php
        $gtMap = [
            'id' => 'id',
            'zh' => 'zh-CN',
            'ja' => 'ja',
            'ko' => 'ko',
            'ar' => 'ar',
            'fr' => 'fr',
            'es' => 'es',
            'de' => 'de',
        ];
        $gtTarget = $gtMap[$locale] ?? null;
    @endphp
    <script>
        (function () {
            const target = @json($gtTarget);
            const clearGoogTrans = () => {
                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
                if (location.hostname) {
                    document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=' + location.hostname + ';';
                }
            };
            if (!target) {
                clearGoogTrans();
                return;
            }
            const val = '/en/' + target;
            document.cookie = 'googtrans=' + val + '; path=/;';
            if (location.hostname) {
                document.cookie = 'googtrans=' + val + '; path=/; domain=' + location.hostname + ';';
            }
            window.icsoltGoogleTranslateInit = function () {
                if (!window.google || !window.google.translate) return;
                new window.google.translate.TranslateElement({
                    pageLanguage: 'en',
                    includedLanguages: 'id,zh-CN,ja,ko,ar,fr,es,de',
                    autoDisplay: false
                }, 'google_translate_element');
            };
            const s = document.createElement('script');
            s.src = 'https://translate.google.com/translate_a/element.js?cb=icsoltGoogleTranslateInit';
            s.async = true;
            s.onerror = function () {};
            document.head.appendChild(s);
        })();
    </script>
    @stack('scripts')
</body>
</html>
