@use('App\Models\SiteSetting')
@use('App\Support\Site')
@php
    $siteCfg = SiteSetting::allValues();
@endphp
<footer class="site-footer" id="contact">
    <div class="container footer-main">
        <div class="footer-brand">
            <a class="footer-logo" href="{{ route('home') }}" aria-label="{{ __('ICSoLT home') }}">
                <img src="{{ asset('images/ics.jpeg') }}" alt="{{ __($siteCfg['site_full_name']) }}" width="364" height="140" loading="lazy">
            </a>
            <p>{{ __($siteCfg['footer_tagline']) }}</p>
        </div>
        <div class="footer-column">
            <h2>{{ __('Conference Info') }}</h2>
            <a href="{{ Site::href('conference/about-bali') }}">{{ __('About Bali') }}</a>
            <a href="{{ Site::href('conference/committee') }}">{{ __('Conference Committee') }}</a>
            <a href="{{ Site::href('conference/speakers') }}">{{ __('Speakers') }}</a>
            <a href="{{ Site::href('conference/dates-of-importance') }}">{{ __('Dates of Importance') }}</a>
            <a href="{{ Site::href('conference/venue') }}">{{ __('Venue') }}</a>
            <a href="{{ Site::href('conference/tentative-program') }}">{{ __('Tentative Program') }}</a>
            <a href="{{ Site::href('news') }}">{{ __('News & Gallery') }}</a>
            <a href="{{ Site::href('journal') }}">{{ __('Journal') }}</a>
            <a href="{{ Site::href('proceedings') }}">{{ __('Proceedings') }}</a>
        </div>
        <div class="footer-column">
            <h2>{{ __('Join Conference') }}</h2>
            <a href="{{ Site::href('join/presenter/call-for-papers') }}">{{ __('Call for Papers') }}</a>
            <a href="{{ route('submission') }}">{{ __('Abstract Submission') }}</a>
            <a href="{{ Site::href('join/attendee/attendee-fee') }}">{{ __('Attendee Fee') }}</a>
            <a href="{{ Site::href('join/sponsor/sponsor-registration') }}">{{ __('Join as Sponsor') }}</a>
            <a href="{{ Site::href('join/partner/host') }}">{{ __('Join as Partner') }}</a>
            <a href="{{ Site::href('join/committee') }}">{{ __('Join as Committee') }}</a>
            <a href="{{ Site::href('join/reviewer') }}">{{ __('Join as Reviewer') }}</a>
        </div>
        <div class="footer-column footer-contact">
            <h2>{{ __('Contact the secretariat') }}</h2>
            <a href="mailto:{{ $siteCfg['contact_email'] }}">{{ $siteCfg['contact_email'] }}</a>
            <a href="{{ SiteSetting::whatsappUrl('Hello ' . $siteCfg['site_short_name'] . ' Secretariat') }}" target="_blank" rel="noopener noreferrer">{{ $siteCfg['contact_phone'] }} (WhatsApp)</a>
            @if ($siteCfg['instagram_url'] || $siteCfg['linkedin_url'] || $siteCfg['youtube_url'])
                <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 4px; font-size: 13px;">
                    @if ($siteCfg['instagram_url'])<a href="{{ $siteCfg['instagram_url'] }}" target="_blank" rel="noopener noreferrer">Instagram</a>@endif
                    @if ($siteCfg['linkedin_url'])<a href="{{ $siteCfg['linkedin_url'] }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>@endif
                    @if ($siteCfg['youtube_url'])<a href="{{ $siteCfg['youtube_url'] }}" target="_blank" rel="noopener noreferrer">YouTube</a>@endif
                </div>
            @endif
            <p>{{ __($siteCfg['contact_email_note']) }}</p>
            <form class="newsletter-form" method="POST" action="{{ route('enquiry.submit') }}">
                @csrf
                <input type="hidden" name="enquiry_type" value="newsletter">
                <label for="newsletter-email">{{ __('Receive conference updates') }}</label>
                <div class="newsletter-control">
                    <input id="newsletter-email" name="email" type="email" placeholder="{{ __('Your academic email') }}" required autocomplete="email">
                    <button type="submit" aria-label="{{ __('Subscribe to conference updates') }}">{{ __('Join') }}</button>
                </div>
                @if (session('newsletter_success'))
                    <small class="newsletter-notice" style="color: #86efac;">{{ session('newsletter_success') }}</small>
                @else
                    <small class="newsletter-notice">{{ __('Receive official ICSoLT 2027 announcements from the secretariat.') }}</small>
                @endif
            </form>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <span>{{ __($siteCfg['footer_copyright']) }}</span>
            <span>{{ __($siteCfg['footer_disclaimer']) }}</span>
        </div>
    </div>
</footer>
