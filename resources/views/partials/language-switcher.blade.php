@php
    $languages = config('localization.supported', []);
    $currentLocale = app()->getLocale();
    if (! isset($languages[$currentLocale])) {
        $currentLocale = config('localization.default', 'id');
    }
    $activeLanguage = $languages[$currentLocale];
    $redirectPath = request()->getRequestUri();
@endphp
<div class="lang-switcher notranslate" data-lang-switcher>
    <button
        type="button"
        class="lang-trigger"
        aria-expanded="false"
        aria-haspopup="menu"
        aria-label="{{ __('Select language') }}: {{ $activeLanguage['name'] }} ({{ $activeLanguage['code'] }})"
    >
        <span class="lang-flag" aria-hidden="true">@include('partials.flag', ['code' => $currentLocale])</span>
        <span class="lang-code">{{ $activeLanguage['code'] }}</span>
        <svg class="chevron" aria-hidden="true" viewBox="0 0 12 12"><path d="m3 4.5 3 3 3-3"/></svg>
    </button>
    <ul class="lang-menu" role="menu" aria-label="{{ __('Available languages') }}">
        @foreach ($languages as $code => $lang)
            @php($isSelected = $currentLocale === $code)
            <li role="none">
                <a
                    href="{{ route('locale.switch', ['locale' => $code, 'redirect' => $redirectPath]) }}"
                    class="lang-option {{ $isSelected ? 'is-active' : '' }}"
                    role="menuitemradio"
                    aria-checked="{{ $isSelected ? 'true' : 'false' }}"
                    lang="{{ $code }}"
                    hreflang="{{ $code }}"
                >
                    <span class="lang-flag" aria-hidden="true">@include('partials.flag', ['code' => $code])</span>
                    <span class="lang-name">{{ $lang['name'] }}</span>
                    <span class="lang-code-badge">{{ $lang['code'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</div>
