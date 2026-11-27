@use('App\Support\Site')
<div class="utility-bar">
    <div class="container utility-inner">
        <span>Proposed edition · 19–21 August 2027 · Bali, Indonesia</span>
        <div class="utility-links">
            <a href="mailto:secretariat@icsolt-conference.org">Proposed contact: secretariat@icsolt-conference.org</a>
            <a href="{{ Site::href('join/attendee/attendee-registration') }}">Online participation</a>
        </div>
    </div>
</div>
<header class="site-header">
    <div class="container nav-container">
        <a class="brand" href="{{ route('home') }}" aria-label="ICSoLT – International Conference on Social Sciences, Language, and Tourism – home">
            <img class="brand-logo" src="{{ asset('images/icsolt-logo-header.png') }}" alt="ICSoLT – International Conference on Social Sciences, Language, and Tourism" width="364" height="140">
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
            <span class="menu-toggle-label">Menu</span><span class="menu-icon" aria-hidden="true"><i></i><i></i></span>
        </button>
        <nav class="primary-navigation" id="primary-navigation" aria-label="Main navigation">
            <ul class="nav-list">
                @foreach (Site::menu() as $item)
                    @include('partials.nav-item', ['item' => $item, 'level' => 0])
                @endforeach
            </ul>
        </nav>
        <div class="nav-actions">
            <a class="button button-gold button-small" href="{{ route('submission') }}">Submit abstract</a>
        </div>
    </div>
</header>
