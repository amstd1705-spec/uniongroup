@use('App\Support\Site')
<footer class="site-footer" id="contact">
    <div class="container footer-main">
        <div class="footer-brand">
            <a class="footer-logo" href="{{ route('home') }}" aria-label="{{ __('ICSoLT home') }}">
                <img src="{{ asset('images/ics.jpeg') }}" alt="{{ __('ICSoLT – International Conference on Social Sciences, Language, and Tourism') }}" width="364" height="140" loading="lazy">
            </a>
            <p>{{ __('An interdisciplinary meeting for researchers, educators, practitioners and communities shaping more inclusive, thoughtful futures.') }}</p>
        </div>
        <div class="footer-column">
            <h2>{{ __('Conference Info') }}</h2>
            <a href="{{ Site::href('conference/committee') }}">{{ __('Conference Committee') }}</a>
            <a href="{{ Site::href('conference/speakers') }}">{{ __('Speakers') }}</a>
            <a href="{{ Site::href('conference/dates-of-importance') }}">{{ __('Dates of Importance') }}</a>
            <a href="{{ Site::href('conference/venue') }}">{{ __('Venue') }}</a>
            <a href="{{ Site::href('conference/tentative-program') }}">{{ __('Tentative Program') }}</a>
            <a href="{{ Site::href('conference/terms-and-conditions') }}">{{ __('Terms & Conditions') }}</a>
        </div>
        <div class="footer-column">
            <h2>{{ __('Join Conference') }}</h2>
            <a href="{{ Site::href('join/presenter/call-for-papers') }}">{{ __('Call for Papers') }}</a>
            <a href="{{ route('submission') }}">{{ __('Abstract Submission') }}</a>
            <a href="{{ Site::href('join/attendee/attendee-fee') }}">{{ __('Attendee Fee') }}</a>
            <a href="{{ Site::href('join/co-host/co-host-registration') }}">{{ __('Join as Co-Host') }}</a>
            <a href="{{ Site::href('join/sponsor/sponsor-registration') }}">{{ __('Join as Sponsor') }}</a>
            <a href="{{ Site::href('join/partner') }}">{{ __('Join as Partner') }}</a>
        </div>
        <div class="footer-column footer-contact">
            <h2>{{ __('Contact the secretariat') }}</h2>
            <a href="mailto:secretariat@icsolt-conference.org">secretariat@icsolt-conference.org</a>
            <p>{{ __('Sample contact address: replace with a verified organiser email before launch. Event details remain subject to confirmation.') }}</p>
            <form class="newsletter-form" data-demo-form>
                <label for="newsletter-email">{{ __('Receive conference updates') }}</label>
                <div class="newsletter-control">
                    <input id="newsletter-email" name="email" type="email" placeholder="{{ __('Your academic email') }}" required autocomplete="email">
                    <button type="submit" aria-label="{{ __('Preview newsletter subscription') }}">{{ __('Join') }}</button>
                </div>
                <small class="newsletter-notice">{{ __('Preview only; no email is sent or stored.') }}</small>
                <p class="form-feedback" aria-live="polite"></p>
            </form>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <span>{{ __('© 2027 ICSoLT · International Conference on Social Sciences, Language, and Tourism') }}</span>
            <span>{{ __('Dates, venue, speakers and rates are provisional and subject to confirmation.') }}</span>
        </div>
    </div>
</footer>
