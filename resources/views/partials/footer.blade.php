@use('App\Support\Site')
<footer class="site-footer" id="contact">
    <div class="container footer-main">
        <div class="footer-brand">
            <a class="footer-logo" href="{{ route('home') }}" aria-label="ICSoLT home">
                <img src="{{ asset('images/icsolt-logo-header.png') }}" alt="ICSoLT – International Conference on Social Sciences, Language, and Tourism" width="364" height="140" loading="lazy">
            </a>
            <p>An interdisciplinary meeting for researchers, educators, practitioners and communities shaping more inclusive, thoughtful futures.</p>
        </div>
        <div class="footer-column">
            <h2>Conference Info</h2>
            <a href="{{ Site::href('conference/committee') }}">Conference Committee</a>
            <a href="{{ Site::href('conference/speakers') }}">Speakers</a>
            <a href="{{ Site::href('conference/dates-of-importance') }}">Dates of Importance</a>
            <a href="{{ Site::href('conference/venue') }}">Venue</a>
            <a href="{{ Site::href('conference/tentative-program') }}">Tentative Program</a>
            <a href="{{ Site::href('conference/terms-and-conditions') }}">Terms &amp; Conditions</a>
        </div>
        <div class="footer-column">
            <h2>Join Conference</h2>
            <a href="{{ Site::href('join/presenter/call-for-papers') }}">Call for Papers</a>
            <a href="{{ route('submission') }}">Abstract Submission</a>
            <a href="{{ Site::href('join/attendee/attendee-fee') }}">Attendee Fee</a>
            <a href="{{ Site::href('join/co-host/co-host-registration') }}">Join as Co-Host</a>
            <a href="{{ Site::href('join/sponsor/sponsor-registration') }}">Join as Sponsor</a>
            <a href="{{ Site::href('join/partner') }}">Join as Partner</a>
        </div>
        <div class="footer-column footer-contact">
            <h2>Contact the secretariat</h2>
            <a href="mailto:secretariat@icsolt-conference.org">secretariat@icsolt-conference.org</a>
            <p>Sample contact address: replace with a verified organiser email before launch. Event details remain subject to confirmation.</p>
            <form class="newsletter-form" data-demo-form>
                <label for="newsletter-email">Receive conference updates</label>
                <div class="newsletter-control">
                    <input id="newsletter-email" name="email" type="email" placeholder="Your academic email" required autocomplete="email">
                    <button type="submit" aria-label="Preview newsletter subscription">Join</button>
                </div>
                <small class="newsletter-notice">Preview only; no email is sent or stored.</small>
                <p class="form-feedback" aria-live="polite"></p>
            </form>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <span>© 2027 ICSoLT · International Conference on Social Sciences, Language, and Tourism</span>
            <span>Dates, venue, speakers and rates are provisional and subject to confirmation.</span>
        </div>
    </div>
</footer>
