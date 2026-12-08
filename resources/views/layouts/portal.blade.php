@php
    $curLocale = app()->getLocale();
    $supportedLocales = config('localization.supported', []);
    $curLocaleInfo = $supportedLocales[$curLocale] ?? ['code' => strtoupper($curLocale), 'name' => 'Bahasa Indonesia', 'dir' => 'ltr'];
    $htmlDir = $curLocaleInfo['dir'] ?? 'ltr';
    $currentRedirect = '/' . ltrim(request()->getRequestUri(), '/');
@endphp
<!doctype html>
<html lang="{{ $curLocale }}" dir="{{ $htmlDir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F8F7F4">
    <title>@yield('title', \App\Models\SiteSetting::getValue('site_short_name', 'ICSoLT 2027') . ' · Portal')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;1,6..72,400&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}?v={{ filemtime(public_path('css/portal.css')) }}">
</head>
<body class="ed-body">
@php
    $authUser = auth()->user();
    $initials = collect(explode(' ', trim((string) $authUser->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp
<div class="ed-shell" id="portal-shell">
    <script>
        try {
            if (window.innerWidth > 920 && localStorage.getItem('icsolt_portal_sidebar_collapsed') === '1') {
                document.getElementById('portal-shell').classList.add('is-collapsed');
            }
        } catch (_) {}
    </script>
    <aside class="ed-sidebar" id="portal-sidebar" aria-label="Navigasi Portal">
        <div class="ed-brand-row">
            <a href="{{ route('home') }}" class="ed-brand" title="{{ \App\Models\SiteSetting::getValue('site_short_name', 'ICSoLT 2027') }}">
                <img class="ed-brand-mark" src="{{ asset('images/icsolt-emblem.png') }}" alt="ICSoLT" width="30" height="30">
                <div class="ed-brand-copy">
                    <strong>{{ \App\Models\SiteSetting::getValue('site_short_name', 'ICSoLT 2027') }}</strong>
                    <span>@yield('role_workspace', 'Portal Konferensi')</span>
                </div>
            </a>
            <button type="button" class="ed-rail-toggle" data-sidebar-toggle title="Ciutkan / lebarkan sidebar" aria-label="Ciutkan atau lebarkan sidebar" aria-controls="portal-sidebar" aria-expanded="true">
                <svg class="ed-rail-chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </button>
        </div>

        <nav class="ed-nav">
            @yield('sidebar_nav')

            <p class="ed-nav-group">Tautan Publik</p>
            <a class="ed-nav-item" href="{{ route('home') }}" title="Beranda Situs">
                <span class="ed-nav-item-main">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
                    <span class="ed-nav-label">Beranda Situs</span>
                </span>
            </a>
            <a class="ed-nav-item" href="{{ url('/conference/tentative-program') }}" title="Program Konferensi">
                <span class="ed-nav-item-main">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                    <span class="ed-nav-label">Program Konferensi</span>
                </span>
            </a>
            <a class="ed-nav-item" href="{{ url('/conference/venue') }}" title="Lokasi & Akomodasi">
                <span class="ed-nav-item-main">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    <span class="ed-nav-label">Lokasi & Akomodasi</span>
                </span>
            </a>
        </nav>

        <div class="ed-sidebar-foot">
            @php
                $authAvatarUrl = $authUser->avatarUrl();
            @endphp
            <button type="button" class="ed-user ed-user-btn" data-open-profile-modal title="Edit Profil &amp; Foto ({{ $authUser->name }})">
                <span class="ed-avatar" aria-hidden="true" style="overflow: hidden;">
                    @if ($authAvatarUrl)
                        <img src="{{ $authAvatarUrl }}" alt="{{ $authUser->name }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                    @else
                        {{ $initials ?: 'U' }}
                    @endif
                </span>
                <span class="ed-user-copy">
                    <strong>{{ $authUser->name }}</strong>
                    <span>{{ $authUser->email }}</span>
                </span>
                <svg class="ed-user-edit-ico" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z"/></svg>
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="ed-signout" title="Keluar">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                    <span class="ed-signout-label">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="ed-backdrop" id="portal-backdrop" aria-hidden="true"></div>

    <div class="ed-main">
        <header class="ed-topbar">
            <div class="ed-topbar-left">
                <button type="button" class="ed-menu-trigger" data-sidebar-toggle title="Tutup / buka sidebar" aria-label="Tutup atau buka sidebar navigasi" aria-controls="portal-sidebar" aria-expanded="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16"/></svg>
                </button>
                <div class="ed-topbar-heading">
                    <h1 class="ed-page-title">@yield('page_title')</h1>
                    @hasSection('page_subtitle')
                        <p class="ed-page-sub">@yield('page_subtitle')</p>
                    @endif
                </div>
            </div>
            <div class="ed-topbar-actions">
                @yield('topbar_actions')
                <details class="ed-lang-switch">
                    <summary class="ed-btn ed-btn-ghost ed-btn-sm ed-lang-trigger" title="Ganti Bahasa / Switch Language">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
                        <span>{{ $curLocaleInfo['code'] }}</span>
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="ed-lang-menu" role="menu">
                        @foreach ($supportedLocales as $locKey => $locMeta)
                            <a
                                href="{{ route('locale.switch', ['locale' => $locKey, 'redirect' => $currentRedirect]) }}"
                                class="ed-lang-item {{ $curLocale === $locKey ? 'is-active' : '' }}"
                                role="menuitem"
                                data-no-translate
                            >
                                <span class="ed-lang-name">{{ $locMeta['name'] }}</span>
                                <span class="ed-lang-code">{{ $locMeta['code'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </details>
            </div>
        </header>

        <main class="ed-canvas">
            @if (session('portal_success'))
                <div class="ed-flash is-ok" role="status">
                    <span class="ed-dot is-ok" aria-hidden="true"></span>
                    <span>{{ session('portal_success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="ed-flash is-err" role="alert">
                    <span class="ed-dot is-err" aria-hidden="true"></span>
                    <div>
                        <strong>Periksa kembali isian formulir:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Unified Profile & Photo Modal (all roles) --}}
<div id="portal-profile-modal" class="ed-modal-backdrop" hidden role="dialog" aria-modal="true" aria-labelledby="portal-profile-title">
    <div class="ed-modal-card">
        <div class="ed-modal-head">
            <div>
                <h2 id="portal-profile-title" class="ed-panel-title">Profil &amp; Foto Saya</h2>
                <p class="ed-panel-sub">Ubah foto profil, nama tampilan, atau kata sandi akun Anda.</p>
            </div>
            <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-close-profile-modal aria-label="Tutup">Tutup</button>
        </div>
        <form method="POST" action="{{ route('portal.profile.update') }}" enctype="multipart/form-data" class="ed-modal-body">
            @csrf
            @method('PATCH')

            <div class="ed-profile-photo-row">
                <div id="modal-avatar-preview" class="ed-profile-photo-circle">
                    @if ($authAvatarUrl)
                        <img src="{{ $authAvatarUrl }}" alt="{{ $authUser->name }}">
                    @else
                        {{ $initials ?: 'U' }}
                    @endif
                </div>
                <div style="flex: 1; min-width: 0;">
                    <label for="modal-photo-input" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Foto Profil (JPG, PNG, WEBP · maks. 2 MB)</label>
                    <input id="modal-photo-input" type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" style="font-size: 12.5px; width: 100%;">
                    @if ($authAvatarUrl)
                        <label style="display: inline-flex; align-items: center; gap: 6px; margin-top: 7px; font-size: 12px; color: #b42318; cursor: pointer;">
                            <input type="checkbox" name="remove_photo" value="1" style="width: auto;"> Hapus foto saat ini
                        </label>
                    @endif
                </div>
            </div>

            <div class="ed-form-grid">
                <div class="ed-field ed-field-full">
                    <label for="modal-prof-name">Nama Lengkap &amp; Gelar</label>
                    <input id="modal-prof-name" name="name" value="{{ old('name', $authUser->name) }}" required>
                </div>
                <div class="ed-field ed-field-full">
                    <label>Email Login</label>
                    <input value="{{ $authUser->email }}" disabled style="opacity: .72;">
                </div>
                <div class="ed-field">
                    <label for="modal-prof-pw">Kata Sandi Baru (Opsional)</label>
                    <input id="modal-prof-pw" name="password" type="password" minlength="6" placeholder="Kosongkan jika tetap">
                </div>
                <div class="ed-field">
                    <label for="modal-prof-pwc">Konfirmasi Sandi Baru</label>
                    <input id="modal-prof-pwc" name="password_confirmation" type="password" minlength="6" placeholder="Ulangi sandi baru">
                </div>
            </div>

            <div class="ed-modal-foot">
                <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-close-profile-modal>Batal</button>
                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Profil</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const shell = document.getElementById('portal-shell');
        const toggles = document.querySelectorAll('[data-sidebar-toggle]');
        const sidebar = document.getElementById('portal-sidebar');
        const backdrop = document.getElementById('portal-backdrop');
        const storageKey = 'icsolt_portal_sidebar_collapsed';

        if (!shell || toggles.length === 0 || !sidebar || !backdrop) return;

        const isMobile = () => window.innerWidth <= 920;

        const syncAria = () => {
            const expanded = isMobile()
                ? sidebar.classList.contains('is-open')
                : !shell.classList.contains('is-collapsed');
            toggles.forEach((el) => el.setAttribute('aria-expanded', expanded ? 'true' : 'false'));
        };

        const toggleMobile = (open) => {
            sidebar.classList.toggle('is-open', open);
            backdrop.classList.toggle('is-open', open);
            syncAria();
        };

        const toggleDesktop = () => {
            const collapsed = shell.classList.toggle('is-collapsed');
            try {
                localStorage.setItem(storageKey, collapsed ? '1' : '0');
            } catch (_) {}
            syncAria();
        };

        toggles.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (isMobile()) {
                    toggleMobile(!sidebar.classList.contains('is-open'));
                } else {
                    toggleDesktop();
                }
            });
        });

        backdrop.addEventListener('click', () => toggleMobile(false));

        window.addEventListener('resize', () => {
            if (!isMobile()) {
                toggleMobile(false);
            }
            syncAria();
        });

        syncAria();
    })();

    (function () {
        const modal = document.getElementById('portal-profile-modal');
        if (!modal) return;
        const openers = document.querySelectorAll('[data-open-profile-modal]');
        const closers = modal.querySelectorAll('[data-close-profile-modal]');
        const fileInput = document.getElementById('modal-photo-input');
        const preview = document.getElementById('modal-avatar-preview');

        const openModal = () => { modal.hidden = false; document.body.style.overflow = 'hidden'; };
        const closeModal = () => { modal.hidden = true; document.body.style.overflow = ''; };

        openers.forEach((btn) => btn.addEventListener('click', openModal));
        closers.forEach((btn) => btn.addEventListener('click', closeModal));
        modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) closeModal(); });

        if (fileInput && preview) {
            fileInput.addEventListener('change', () => {
                const file = fileInput.files && fileInput.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (ev) => {
                    preview.innerHTML = '<img src="' + ev.target.result + '" alt="Preview">';
                };
                reader.readAsDataURL(file);
            });
        }
    })();
</script>
@stack('portal_scripts')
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
    $portalGtMap = [
        'en' => 'en',
        'zh' => 'zh-CN',
        'ja' => 'ja',
        'ko' => 'ko',
        'ar' => 'ar',
        'fr' => 'fr',
        'es' => 'es',
        'de' => 'de',
    ];
    $portalGtTarget = $portalGtMap[$curLocale] ?? null;
@endphp
<script>
    (function () {
        const target = @json($portalGtTarget);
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
        const val = '/id/' + target;
        document.cookie = 'googtrans=' + val + '; path=/;';
        if (location.hostname) {
            document.cookie = 'googtrans=' + val + '; path=/; domain=' + location.hostname + ';';
        }
        window.icsoltPortalTranslateInit = function () {
            if (!window.google || !window.google.translate) return;
            new window.google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'en,zh-CN,ja,ko,ar,fr,es,de',
                autoDisplay: false
            }, 'google_translate_element');
        };
        const s = document.createElement('script');
        s.src = 'https://translate.google.com/translate_a/element.js?cb=icsoltPortalTranslateInit';
        s.async = true;
        s.onerror = function () {};
        document.head.appendChild(s);
    })();

    (function () {
        document.addEventListener('click', (e) => {
            document.querySelectorAll('details.adm-action-pop[open]').forEach((pop) => {
                const form = pop.querySelector('.adm-pop-form');
                if (form && !form.contains(e.target) && !pop.querySelector('summary')?.contains(e.target)) {
                    pop.open = false;
                }
            });
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('details.adm-action-pop[open]').forEach((pop) => {
                    pop.open = false;
                });
            }
        });
    })();
</script>
</body>
</html>
