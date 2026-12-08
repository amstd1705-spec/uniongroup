@extends('layouts.app')

@php
    $cfg = \App\Models\SiteSetting::allValues();
@endphp

@section('title', __($cfg['site_short_name'] . ' | Social Sciences, Language, and Tourism'))
@section('meta_description', __('Explore the International Conference on Social Sciences, Language, and Tourism: research tracks, participation formats, dates, and venue information.'))

@section('content')
<section class="hero" aria-labelledby="hero-title">
    <div class="hero-art" aria-hidden="true">
        <svg viewBox="0 0 980 720" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="hero-sky" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#E6F0FF"/><stop offset="1" stop-color="#FFFFFF"/></linearGradient>
                <linearGradient id="hero-sea" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#1E3A8A"/><stop offset="1" stop-color="#0B2D6B"/></linearGradient>
                <linearGradient id="hero-sun" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#F2B705"/><stop offset="1" stop-color="#D4A017"/></linearGradient>
            </defs>
            <rect width="980" height="720" fill="url(#hero-sky)"/>
            <circle cx="727" cy="180" r="76" fill="url(#hero-sun)"/>
            <path d="M0 400 150 280l118 102 161-159 179 177 149-132 223 160v123H0Z" fill="#E6F0FF"/>
            <path d="M0 454 173 347l158 117 163-133 191 129 139-93 156 82v134H0Z" fill="#1E3A8A"/>
            <path d="M0 438c150-32 233 37 376 0s242-35 365 3 163 19 239-7v286H0Z" fill="url(#hero-sea)"/>
            <path d="M0 508c134-31 228 33 370 2s252-28 398 6 143 22 212 1" fill="none" stroke="#E6F0FF" stroke-width="5" opacity=".8"/>
            <path d="M0 576c165-26 231 27 371-3s241-20 394 6 153 15 215-3" fill="none" stroke="#E6F0FF" stroke-width="3" opacity=".58"/>
            <g fill="#0B2D6B">
                <path d="M170 438h18v-75l35-39 35 39v75h18v-69l19 20v49h15v-74l-87-95-87 95v74h14v-49l20-20Zm42-4v-41h22v41h-22Z"/>
                <path d="m205 315 18-21 18 21h-36Zm-47 8-20 22 7 7 13-14Zm93 0 20 22-7 7-13-14Z"/>
            </g>
            <path d="M615 455h292" stroke="#F2B705" stroke-width="4" opacity=".85"/>
            <path d="M657 473h214" stroke="#E6F0FF" stroke-width="2" opacity=".7"/>
        </svg>
        <div class="hero-art-caption"><span class="caption-rule"></span><span>{{ __($cfg['destination']) }}</span></div>
    </div>
    <div class="container hero-content">
        <h1 id="hero-title">{!! __('International Conference on <em>Social Sciences, Language, and Tourism</em>') !!}</h1>
        <p class="hero-subtitle">{{ __($cfg['hero_subtitle']) }}</p>
        <p class="hero-theme"><span>{{ __('Conference theme') }}</span> {{ __($cfg['conference_theme']) }}</p>
        <div class="hero-facts">
            <span><svg class="icon"><use href="#icon-calendar"/></svg> {{ __($cfg['conference_dates_label']) }} <small>{{ __($cfg['dates_status_note']) }}</small></span>
            <span><svg class="icon"><use href="#icon-location"/></svg> {{ __($cfg['destination']) }} <small>{{ __($cfg['venue_area_note']) }}</small></span>
        </div>
        <div class="hero-actions">
            <a class="button button-gold" href="{{ route('submission') }}">{{ __('Submit an abstract') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
            <a class="button button-outline-light" href="#program">{{ __('Explore the programme') }}</a>
        </div>
        <div class="countdown-panel" data-countdown data-deadline="{{ \App\Models\SiteSetting::countdownIsoDeadline() }}">
            <div class="countdown-copy"><span>{{ __('Abstract submission closes') }}</span><strong>{{ __($cfg['abstract_deadline_label']) }} <small>{{ __('provisional') }}</small></strong></div>
            <div class="countdown-units" aria-label="{{ __('Time remaining until the abstract deadline') }}">
                <span><strong data-days>—</strong><small>{{ __('days') }}</small></span><i>:</i>
                <span><strong data-hours>—</strong><small>{{ __('hours') }}</small></span><i>:</i>
                <span><strong data-minutes>—</strong><small>{{ __('minutes') }}</small></span><i>:</i>
                <span><strong data-seconds>—</strong><small>{{ __('seconds') }}</small></span>
            </div>
            <span class="sr-only" data-countdown-live aria-live="polite"></span>
        </div>
    </div>
    <div class="hero-side-note" aria-hidden="true">ICSoLT · {{ $cfg['site_edition_year'] }}</div>
</section>

<section class="dates-strip" aria-label="{{ __('Provisional important dates') }}">
    <div class="container dates-grid">
        <div class="dates-intro"><span class="overline">{{ __('Plan ahead') }}</span><strong>{{ __('Important dates') }}</strong><small>{{ __('All dates are provisional') }}</small></div>
        <div class="date-item"><span>{{ __($cfg['abstract_deadline_short']) }}</span><strong>{{ __('Abstract deadline') }}</strong></div>
        <div class="date-item"><span>{{ __($cfg['acceptance_notice_label']) }}</span><strong>{{ __('Acceptance notices') }}</strong></div>
        <div class="date-item"><span>{{ __($cfg['early_registration_short']) }}</span><strong>{{ __('Early registration') }}</strong></div>
        <div class="date-item"><span>{{ __($cfg['camera_ready_short']) }}</span><strong>{{ __('Camera-ready paper') }}</strong></div>
        <div class="date-item date-conference"><span>{{ __($cfg['conference_dates_short']) }}</span><strong>{{ __('Conference dates') }}</strong></div>
    </div>
</section>

<section class="section participation-section" id="participate" aria-labelledby="participation-title">
    <div class="container">
        <div class="section-heading heading-split">
            <div><p class="eyebrow">{{ __('Take part') }}</p><h2 id="participation-title">{{ __('A place for every perspective') }}</h2></div>
            <p>{{ __('Share new findings, listen and connect, or help shape the gathering across the globe. Choose the route that fits your work.') }}</p>
        </div>
        <div class="participation-grid">
            <article class="participation-card participation-feature">
                <span class="card-icon"><svg class="icon"><use href="#icon-book"/></svg></span>
                <p class="overline">{{ __('01 · Contribute research') }}</p><h3>{{ __('Present your work') }}</h3>
                <p>{{ __('Propose an oral, poster or virtual presentation across the conference’s four research tracks alongside scholars across the globe.') }}</p>
                <a class="text-link" href="{{ \App\Support\Site::href('join/presenter/call-for-papers') }}">{{ __('Presenter information') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
            </article>
            <article class="participation-card">
                <span class="card-icon"><svg class="icon"><use href="#icon-users"/></svg></span>
                <p class="overline">{{ __('02 · Join the discussion') }}</p><h3>{{ __('Attend and listen') }}</h3>
                <p>{{ __('Take part as a listener, postgraduate researcher, educator or practitioner.') }}</p>
                <a class="text-link" href="{{ \App\Support\Site::href('join/attendee/attendee-fee') }}">{{ __('Attendee information') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
            </article>
            <article class="participation-card">
                <span class="card-icon"><svg class="icon"><use href="#icon-globe"/></svg></span>
                <p class="overline">{{ __('03 · Shape the programme') }}</p><h3>{{ __('Co-host with us') }}</h3>
                <p>{{ __('Explore academic collaboration, committee participation and programme development.') }}</p>
                <a class="text-link" href="{{ \App\Support\Site::href('host-and-co-host') }}">{{ __('Host and Co-Host information') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
            </article>
            <article class="participation-card">
                <span class="card-icon"><svg class="icon"><use href="#icon-compass"/></svg></span>
                <p class="overline">{{ __('04 · Support scholarship') }}</p><h3>{{ __('Sponsor an exchange') }}</h3>
                <p>{{ __('Discuss thoughtful visibility or practical support for an interdisciplinary audience.') }}</p>
                <a class="text-link" href="{{ \App\Support\Site::href('join/sponsor/sponsor-registration') }}">{{ __('Sponsorship options') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
            </article>
            <article class="participation-card">
                <span class="card-icon"><svg class="icon"><use href="#icon-languages"/></svg></span>
                <p class="overline">{{ __('05 · Extend the conversation') }}</p><h3>{{ __('Become a partner') }}</h3>
                <p>{{ __('Connect academic, media or community networks with a shared programme.') }}</p>
                <a class="text-link" href="{{ \App\Support\Site::href('join/partner') }}">{{ __('Partnership information') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
            </article>
        </div>
    </div>
</section>

<section class="section about-section" id="about" aria-labelledby="about-title">
    <div class="container about-layout">
        <div class="about-copy">
            <p class="eyebrow">{{ __('Why ICSoLT') }}</p>
            <h2 id="about-title">{!! __('Four tracks.<br><em>Shared questions across the globe.</em>') !!}</h2>
            <p>{{ __($cfg['about_paragraph_1']) }}</p>
            <p>{{ __($cfg['about_paragraph_2']) }}</p>
            <details class="prose-read-more">
                <summary>{{ __('Read more') }}</summary>
                <p>{{ __('Born from a shared conviction among educators and field researchers across the globe, ICSoLT was conceived as an annual meeting where humanities, social inquiry, language studies, and destination research speak the same language. Across its editions, the forum has grown from regional roundtables into an international hybrid gathering that welcomes both seasoned scholars and emerging postgraduate voices.') }}</p>
            </details>
            <div class="about-metrics" aria-label="{{ __('Conference at a glance') }}"><div><strong>04</strong><span>{{ __('research tracks') }}</span></div><div><strong>06</strong><span>{{ __('ways to participate') }}</span></div><div><strong>01</strong><span>{{ __('shared forum') }}</span></div></div>
            <a class="button button-navy" href="#tracks">{{ __('Explore the research tracks') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
        </div>
        <div class="about-aside">
            <div class="about-note"><span class="note-number">01</span><div><h3>{{ __('Social Sciences & Cultural Studies') }}</h3><p>{{ __('Cultural heritage, collective identity, social transformation, public governance, SDGs, digital society, and civic participation across local and global communities.') }}</p></div></div>
            <div class="about-note"><span class="note-number">02</span><div><h3>{{ __('Language, Linguistics & Communication') }}</h3><p>{{ __('Applied linguistics, English language teaching (ELT), linguistic landscapes, tourism discourse, AI in education, and heritage language sustainability.') }}</p></div></div>
            <div class="about-note"><span class="note-number">03</span><div><h3>{{ __('Tourism, Hospitality & Destination Management') }}</h3><p>{{ __('Sustainable and regenerative tourism, digital nomads, smart destinations, hospitality operations, service cultures, and resilient destination governance.') }}</p></div></div>
            <div class="about-note"><span class="note-number">04</span><div><h3>{{ __('Interdisciplinary & Emerging Perspectives') }}</h3><p>{{ __('AI in the humanities, ethical technology adoption, creative economy, micro, small, and medium enterprises (UMKM), spatial planning, and eco-literacy.') }}</p></div></div>
            <div class="proposed-note"><strong>{{ __('Planning note') }}</strong><p>{{ __('ICSoLT 2027 welcomes researchers, educators, and practitioners across the globe. Dates, programme, and session schedules are updated directly by the conference secretariat.') }}</p></div>
        </div>
    </div>
</section>

<section class="section speakers-section" id="speakers" aria-labelledby="speakers-title">
    <div class="container">
        @php
            $speakersPage = \App\Support\Site::page('conference/speakers');
            $homeKeynotes = [];
            foreach ($speakersPage['blocks'] ?? [] as $spBlock) {
                if (($spBlock['type'] ?? null) === 'people' && ! empty($spBlock['items'])) {
                    $homeKeynotes = $spBlock['items'];
                    break;
                }
            }
            $portraitClasses = ['portrait-social', 'portrait-language', 'portrait-tourism', 'portrait-social'];
        @endphp
        <div class="section-heading heading-split">
            <div><p class="eyebrow">{{ __('Confirmed speakers & presenters') }}</p><h2 id="speakers-title">{{ ! empty($homeKeynotes) ? __('Confirmed research voices') : __('Speakers will be announced soon') }}</h2></div>
            <p>{{ ! empty($homeKeynotes) ? __('Accepted presenters published directly from the ICSoLT conference system alongside their assigned sessions.') : __('Accepted presenters and keynote speakers will appear here automatically once published by the conference committee.') }}</p>
        </div>
        @if (! empty($homeKeynotes))
            <div class="people-slider" data-slider>
                <div class="slider-controls">
                    <button type="button" class="slider-btn" data-slider-prev aria-label="{{ __('Previous') }}">
                        <svg class="icon" viewBox="0 0 24 24"><path d="M19 12H5M11 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" class="slider-btn" data-slider-next aria-label="{{ __('Next') }}">
                        <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                    </button>
                </div>
                <div class="people-slider-track" data-slider-track>
                    <div class="people-slider-inner">
                        @foreach ($homeKeynotes as $spIdx => $speaker)
                            <article class="speaker-card slider-card">
                                <div class="speaker-portrait {{ $portraitClasses[$spIdx % count($portraitClasses)] }}">
                                    <img class="person-photo" src="{{ asset($speaker['photo'] ?? 'images/portraits/member-1.svg') }}" alt="{{ $speaker['name'] ?? '' }}" loading="lazy">
                                </div>
                                <div class="speaker-details">
                                    <span class="speaker-status">{{ __('Confirmed Presenter') }}</span>
                                    <h3>{{ $speaker['name'] ?? '' }}</h3>
                                    <p class="speaker-affiliation">{{ $speaker['affiliation'] ?? '' }}</p>
                                    @if (! empty($speaker['talk']))
                                        <p class="speaker-talk">{{ $speaker['talk'] }}</p>
                                    @endif
                                    <span class="track-label">{{ $speaker['role'] ?? '' }}</span>
                                    @if (! empty($speaker['schedule']))
                                        <div class="speaker-schedule-foot">
                                            <span class="speaker-schedule-time"><svg class="icon"><use href="#icon-calendar"/></svg> {{ $speaker['schedule'] }}</span>
                                            @if (! empty($speaker['room']))
                                                <span class="speaker-schedule-room">{{ $speaker['room'] }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="page-notice" style="margin-bottom: 18px;">
                {{ __('Confirmed presenters will appear automatically once approved and published by the admin.') }}
            </div>
        @endif
        <div class="speaker-cta-row">
            <a class="button button-outline-navy" href="{{ route('submission') }}">{{ __('Join as Speaker') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
        </div>
    </div>
</section>

<section class="section tracks-section" id="tracks" aria-labelledby="tracks-title">
    <div class="container tracks-layout">
        <div class="tracks-intro">
            <p class="eyebrow">{{ __('Call for papers') }}</p><h2 id="tracks-title">{{ __('Research that crosses boundaries') }}</h2>
            <p>{{ __('Submit an original abstract aligned with one of four tracks. Interdisciplinary scholars across the globe may select a primary track and connect perspectives in the proposal.') }}</p>
            <a class="button button-gold" href="{{ route('submission') }}">{{ __('Read submission guidance') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
            <p class="deadline-note"><svg class="icon"><use href="#icon-calendar"/></svg> {{ __('Abstract deadline:') }} <strong>{{ __($cfg['abstract_deadline_label']) }}</strong></p>
        </div>
        <div class="track-tabs" data-tabs>
            <div class="tab-list" role="tablist" aria-label="{{ __('Conference research tracks') }}">
                <button id="tab-social" type="button" role="tab" aria-selected="true" aria-controls="panel-social" tabindex="0">01 <span>{{ __('Social Sciences & Cultural Studies') }}</span></button>
                <button id="tab-language" type="button" role="tab" aria-selected="false" aria-controls="panel-language" tabindex="-1">02 <span>{{ __('Language, Linguistics & Communication') }}</span></button>
                <button id="tab-tourism" type="button" role="tab" aria-selected="false" aria-controls="panel-tourism" tabindex="-1">03 <span>{{ __('Tourism, Hospitality & Destination Management') }}</span></button>
                <button id="tab-interdisciplinary" type="button" role="tab" aria-selected="false" aria-controls="panel-interdisciplinary" tabindex="-1">04 <span>{{ __('Interdisciplinary & Emerging Perspectives') }}</span></button>
            </div>
            <section class="tab-panel" id="panel-social" role="tabpanel" aria-labelledby="tab-social" tabindex="0">
                <p class="overline">{{ __('Track 1') }}</p><h3>{{ __('Social Sciences & Cultural Studies') }}</h3>
                <p>{{ __('This track focuses on cultural heritage, collective identity, and social transformation across diverse local and global communities. It examines public governance, inclusive institutions, and policy approaches that advance the Sustainable Development Goals (SDGs). Contributions may also explore how digital society, media ecosystems, and civic participation reshape everyday life and social equity.') }}</p>
                <ul class="topic-list"><li>{{ __('Cultural heritage, collective identity, and social transformation') }}</li><li>{{ __('Public governance, inclusive institutions, and policy approaches') }}</li><li>{{ __('Sustainable Development Goals (SDGs) and social equity') }}</li><li>{{ __('Digital society, media ecosystems, and civic participation') }}</li><li>{{ __('Migration, mobility, inclusion, and community wellbeing') }}</li><li>{{ __('Indigenous knowledge and community-led research') }}</li></ul>
            </section>
            <section class="tab-panel" id="panel-language" role="tabpanel" aria-labelledby="tab-language" tabindex="0" hidden>
                <p class="overline">{{ __('Track 2') }}</p><h3>{{ __('Language, Linguistics & Communication') }}</h3>
                <p>{{ __('This track explores applied linguistics, English language teaching (ELT), and innovative approaches for multilingual and intercultural classrooms. It investigates linguistic landscapes, tourism discourse, and how language shapes cultural representation in public spaces. Submissions may also examine AI in education, digital communication, and efforts to document and sustain heritage languages.') }}</p>
                <ul class="topic-list"><li>{{ __('Applied linguistics and English language teaching (ELT)') }}</li><li>{{ __('Multilingual and intercultural classroom innovation') }}</li><li>{{ __('Linguistic landscapes and cultural representation in public spaces') }}</li><li>{{ __('Tourism discourse, translation, and intercultural communication') }}</li><li>{{ __('AI in language education and digital communication') }}</li><li>{{ __('Documentation, revitalisation, and heritage language sustainability') }}</li></ul>
            </section>
            <section class="tab-panel" id="panel-tourism" role="tabpanel" aria-labelledby="tab-tourism" tabindex="0" hidden>
                <p class="overline">{{ __('Track 3') }}</p><h3>{{ __('Tourism, Hospitality & Destination Management') }}</h3>
                <p>{{ __('This track addresses sustainable and regenerative tourism models that protect local culture and deliver equitable benefits to host communities. It analyses evolving travel patterns, including digital nomads, smart destinations, and technology-enabled visitor experiences. Contributions may also examine hospitality operations, service cultures, workforce wellbeing, and resilient destination governance.') }}</p>
                <ul class="topic-list"><li>{{ __('Sustainable and regenerative tourism models') }}</li><li>{{ __('Local culture protection and equitable host community benefits') }}</li><li>{{ __('Digital nomads and evolving global travel patterns') }}</li><li>{{ __('Smart destinations and technology-enabled visitor experiences') }}</li><li>{{ __('Hospitality operations, service cultures, and workforce wellbeing') }}</li><li>{{ __('Resilient destination governance and management') }}</li></ul>
            </section>
            <section class="tab-panel" id="panel-interdisciplinary" role="tabpanel" aria-labelledby="tab-interdisciplinary" tabindex="0" hidden>
                <p class="overline">{{ __('Track 4') }}</p><h3>{{ __('Interdisciplinary & Emerging Perspectives') }}</h3>
                <p>{{ __('This track brings together cross-disciplinary studies on AI in the humanities, ethical technology adoption, and emerging cultural practices. It highlights the creative economy, micro, small, and medium enterprises (UMKM), and community-led models of inclusive local development. Submissions may also explore spatial planning, eco-literacy, and collaborative approaches linking social inquiry, language, and place.') }}</p>
                <ul class="topic-list"><li>{{ __('AI in the humanities and ethical technology adoption') }}</li><li>{{ __('Emerging cultural practices and digital transformation') }}</li><li>{{ __('Creative economy and micro, small, and medium enterprises (UMKM)') }}</li><li>{{ __('Community-led models of inclusive local development') }}</li><li>{{ __('Spatial planning and eco-literacy') }}</li><li>{{ __('Collaborative approaches linking social inquiry, language, and place') }}</li></ul>
            </section>
        </div>
    </div>
</section>

<section class="publication-section" id="publications" aria-labelledby="publications-title">
    <div class="container publication-layout">
        <div><p class="eyebrow eyebrow-on-dark">{{ __('Research beyond the meeting') }}</p><h2 id="publications-title">{{ __('A considered path to publication') }}</h2><p>{{ __('Publication opportunities are planned as separate editorial routes. Acceptance to present does not guarantee acceptance for publication.') }}</p></div>
        <div class="publication-options">
            <article><span>01</span><div><h3>{{ __('Peer-reviewed proceedings') }}</h3><p>{{ __('Eligible full papers may be considered for conference proceedings following independent editorial review and the applicable author guidelines.') }}</p></div></article>
            <article><span>02</span><div><h3>{{ __('Journal consideration') }}</h3><p>{{ __('Selected authors may be invited to submit an extended manuscript to a participating journal. Each manuscript would undergo that journal’s own editorial and peer-review process.') }}</p></div></article>
            <article><span>03</span><div><h3>{{ __('Transparent review') }}</h3><p>{{ __('Review criteria, publication partners, fees and any indexing arrangements will be stated only after they are formally confirmed.') }}</p></div></article>
            <p class="publication-caveat">{{ __('No journal partnership, indexing status or publication outcome is currently guaranteed or implied.') }}</p>
        </div>
    </div>
</section>

<section class="section program-section" id="program" aria-labelledby="program-title">
    <div class="container program-layout">
        <div class="program-copy"><p class="eyebrow">{{ __('Programme at a glance') }}</p><h2 id="program-title">{{ __('Three days of exchange') }}</h2><p>{{ __('The outline below helps participants plan their attendance. Session times, speakers and delivery arrangements are confirmed in the final programme.') }}</p><a class="button button-outline-navy" href="{{ route('registration') }}">{{ __('View participation options') }} <svg class="icon"><use href="#icon-arrow"/></svg></a></div>
        <div class="program-days">
            <article><span class="program-day">{{ __('Day 01') }} <small>{{ __($cfg['program_day_1_date']) }}</small></span><div><h3>{{ __($cfg['home_program_day1_title']) }}</h3><p>{{ __($cfg['home_program_day1_desc']) }}</p></div></article>
            <article><span class="program-day">{{ __('Day 02') }} <small>{{ __($cfg['program_day_2_date']) }}</small></span><div><h3>{{ __($cfg['home_program_day2_title']) }}</h3><p>{{ __($cfg['home_program_day2_desc']) }}</p></div></article>
            <article><span class="program-day">{{ __('Day 03') }} <small>{{ __($cfg['program_day_3_date']) }}</small></span><div><h3>{{ __($cfg['home_program_day3_title']) }}</h3><p>{{ __($cfg['home_program_day3_desc']) }}</p></div></article>
            <p class="program-caveat">{{ __('Provisional programme outline · All session details are subject to confirmation.') }}</p>
        </div>
    </div>
</section>

<section class="section rates-section" id="registration-preview" aria-labelledby="rates-title">
    <div class="container">
        <div class="section-heading heading-split">
            <div><p class="eyebrow">{{ __('Registration planning') }}</p><h2 id="rates-title">{{ __('Participation options') }}</h2></div>
            <p>{{ __('Illustrative planning rates in United States dollars. These are not live prices or payment offers; final fees, inclusions and tax treatment have not been confirmed.') }}</p>
        </div>
        <div class="rates-table-wrap">
            <table class="rates-table">
                <caption class="sr-only">{{ __('Registration rates for the ICSoLT 2027 conference') }}</caption>
                <thead><tr><th scope="col">{{ __('Participation category') }}</th><th scope="col">{{ __('Early rate') }}</th><th scope="col">{{ __('Standard rate') }}</th><th scope="col">{{ __('Access') }}</th></tr></thead>
                <tbody>
                    <tr><th scope="row">{{ __('In-person presenter') }}</th><td>US$ {{ $cfg['fee_presenter_early'] }}</td><td>US$ {{ $cfg['fee_presenter_standard'] }}</td><td>{{ __('In-person sessions') }}</td></tr>
                    <tr><th scope="row">{{ __('Student presenter') }}</th><td>US$ {{ $cfg['fee_student_early'] }}</td><td>US$ {{ $cfg['fee_student_standard'] }}</td><td>{{ __('In-person sessions') }}</td></tr>
                    <tr><th scope="row">{{ __('Listener / attendee') }}</th><td>US$ {{ $cfg['fee_attendee_early'] }}</td><td>US$ {{ $cfg['fee_attendee_standard'] }}</td><td>{{ __('In-person sessions') }}</td></tr>
                    <tr><th scope="row">{{ __('Virtual presenter') }}</th><td>US$ {{ $cfg['fee_virtual_presenter_early'] }}</td><td>US$ {{ $cfg['fee_virtual_presenter_standard'] }}</td><td>{{ __('Online sessions') }}</td></tr>
                    <tr><th scope="row">{{ __('Virtual attendee') }}</th><td>US$ {{ $cfg['fee_virtual_attendee_early'] }}</td><td>US$ {{ $cfg['fee_virtual_attendee_standard'] }}</td><td>{{ __('Online sessions') }}</td></tr>
                </tbody>
            </table>
        </div>
        <div class="rates-footnote"><span><svg class="icon"><use href="#icon-calendar"/></svg> {{ __('Early registration') }}: {{ __($cfg['early_registration_label']) }}</span><a class="text-link" href="{{ route('registration') }}">{{ __('See registration notes') }} <svg class="icon"><use href="#icon-arrow"/></svg></a></div>
    </div>
</section>

<section class="venue-section" id="venue" aria-labelledby="venue-title">
    <div class="venue-graphic" aria-hidden="true">
        <div class="venue-sun"></div><div class="venue-ridge ridge-back"></div><div class="venue-ridge ridge-front"></div>
        <div class="venue-water"><span></span><span></span><span></span></div>
        <div class="venue-seal">BALI<br><small>INDONESIA</small></div>
    </div>
    <div class="container venue-content">
        <div class="venue-copy"><p class="eyebrow eyebrow-on-dark">{{ __('Meet in Bali · connect across the globe') }}</p><h2 id="venue-title">{{ __($cfg['venue_heading']) }}</h2><p>{{ __($cfg['venue_description']) }}</p><div class="venue-actions"><a class="button button-gold" href="{{ \App\Support\Site::href('conference/venue') }}">{{ __('Venue & accommodation') }} <svg class="icon"><use href="#icon-arrow"/></svg></a><a class="button button-outline-light" href="{{ \App\Models\SiteSetting::whatsappUrl('Hello ' . $cfg['site_short_name'] . ' Secretariat') }}" target="_blank" rel="noopener noreferrer">{{ __('WhatsApp Secretariat') }}</a><a class="venue-email" href="mailto:{{ $cfg['contact_email'] }}">{{ __('Ask the secretariat') }}</a></div></div>
        <aside class="venue-facts"><span class="overline">{{ __('Destination notes') }}</span><p><strong>{{ __('Destination') }}</strong>{{ __($cfg['destination']) }}</p><p><strong>{{ __('Conference area') }}</strong>{{ __($cfg['venue_area']) }}</p><p><strong>{{ __('Participation') }}</strong>{{ __($cfg['conference_format']) }}</p><p class="venue-disclaimer">{{ __('Travel, accommodation, visa and accessibility guidance will be published after venue confirmation.') }}</p></aside>
    </div>
</section>

<section class="closing-cta" aria-labelledby="closing-title">
    <div class="container closing-inner"><div><p class="eyebrow eyebrow-on-dark">{{ __('Be part of the conversation') }}</p><h2 id="closing-title">{{ __($cfg['home_closing_heading']) }}</h2><p>{{ __($cfg['home_closing_text']) }}</p></div><div class="closing-actions"><a class="button button-gold" href="{{ route('submission') }}">{{ __('Prepare an abstract') }} <svg class="icon"><use href="#icon-arrow"/></svg></a><a class="button button-outline-light" href="{{ route('registration') }}">{{ __('Registration information') }}</a></div></div>
</section>
@endsection
