@use('App\Http\Controllers\AuthController')
@use('App\Models\SiteSetting')
@use('App\Support\Site')
@php($portalUser = AuthController::currentUser(request()))
@php($contactEmail = SiteSetting::getValue('contact_email'))
<div class="utility-bar">
    <div class="container utility-inner">
        <span>{{ SiteSetting::utilityBarSummary() }}</span>
        <div class="utility-links">
            <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
            <a href="{{ Site::href('join/attendee/attendee-registration') }}">{{ __('Online participation') }}</a>
        </div>
    </div>
</div>
<header class="site-header">
    <div class="container nav-container">
        <a class="brand" href="{{ route('home') }}" aria-label="{{ __('ICSoLT – International Conference on Social Sciences, Language, and Tourism – home') }}">
            <img class="brand-logo" src="{{ asset('images/ics.jpeg') }}" alt="{{ __('ICSoLT – International Conference on Social Sciences, Language, and Tourism') }}" width="364" height="140">
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
            <span class="menu-toggle-label">{{ __('Menu') }}</span><span class="menu-icon" aria-hidden="true"><i></i><i></i></span>
        </button>
        <nav class="primary-navigation" id="primary-navigation" aria-label="{{ __('Main navigation') }}">
            <ul class="nav-list">
                @foreach (Site::menu() as $item)
                    @include('partials.nav-item', ['item' => $item, 'level' => 0])
                @endforeach
                <li class="nav-item nav-item-mobile-cta">
                    <a class="button button-gold button-small" href="{{ route('submission') }}">{{ __('Submit abstract') }}</a>
                </li>
                <li class="nav-item nav-item-mobile-cta">
                    @if ($portalUser)
                        <a class="button button-outline-navy button-small" href="{{ route('dashboard') }}">{{ __('Dashboard') }} ({{ __($portalUser['role_label']) }})</a>
                    @else
                        <a class="button button-outline-navy button-small" href="{{ route('login') }}">{{ __('Login') }}</a>
                    @endif
                </li>
            </ul>
        </nav>
        <div class="nav-actions">
            @include('partials.language-switcher')
            @if ($portalUser)
                <a class="button button-outline-navy button-small nav-login-btn" href="{{ route('dashboard') }}">{{ __($portalUser['role_label']) }}</a>
            @else
                <a class="button button-outline-navy button-small nav-login-btn" href="{{ route('login') }}">{{ __('Login') }}</a>
            @endif
            <a class="button button-gold button-small nav-submit-btn" href="{{ route('submission') }}">{{ __('Submit abstract') }}</a>
        </div>
    </div>
</header>
