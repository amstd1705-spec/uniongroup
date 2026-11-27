@extends('layouts.app')

@section('title', __('ICSoLT 2027 | Social Sciences, Language, and Tourism'))
@section('meta_description', __('Explore the proposed International Conference on Social Sciences, Language, and Tourism: research tracks, participation formats, provisional dates, and venue information.'))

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
        <div class="hero-art-caption"><span class="caption-rule"></span><span>{{ __('Proposed host destination · Bali, Indonesia') }}</span></div>
    </div>
    <div class="container hero-content">
        <p class="eyebrow eyebrow-on-dark"><span class="eyebrow-dot"></span> {{ __('Proposed international conference · Hybrid participation') }}</p>
        <h1 id="hero-title">{!! __('International Conference on <em>Social Sciences, Language, and Tourism</em>') !!}</h1>
        <p class="hero-subtitle">{{ __('Listening across disciplines. Rethinking communities, communication and responsible travel.') }}</p>
        <p class="hero-theme"><span>{{ __('Proposed theme') }}</span> {{ __('“Living Heritage, Inclusive Societies and Responsible Futures”') }}</p>
        <div class="hero-facts">
            <span><svg class="icon"><use href="#icon-calendar"/></svg> {{ __('19–21 August 2027') }} <small>{{ __('provisional dates') }}</small></span>
            <span><svg class="icon"><use href="#icon-location"/></svg> {{ __('Bali, Indonesia') }} <small>{{ __('proposed venue: Nusa Dua') }}</small></span>
        </div>
        <div class="hero-actions">
            <a class="button button-gold" href="{{ route('submission') }}">{{ __('Submit an abstract') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
            <a class="button button-outline-light" href="#program">{{ __('Explore the programme') }}</a>
        </div>
        <div class="countdown-panel" data-countdown data-deadline="2027-04-30T23:59:59+08:00">
            <div class="countdown-copy"><span>{{ __('Abstract submission closes') }}</span><strong>{{ __('30 April 2027') }} <small>{{ __('provisional') }}</small></strong></div>
            <div class="countdown-units" aria-label="{{ __('Time remaining until the proposed abstract deadline') }}">
                <span><strong data-days>—</strong><small>{{ __('days') }}</small></span><i>:</i>
                <span><strong data-hours>—</strong><small>{{ __('hours') }}</small></span><i>:</i>
                <span><strong data-minutes>—</strong><small>{{ __('minutes') }}</small></span><i>:</i>
                <span><strong data-seconds>—</strong><small>{{ __('seconds') }}</small></span>
            </div>
            <span class="sr-only" data-countdown-live aria-live="polite"></span>
        </div>
    </div>
    <div class="hero-side-note" aria-hidden="true">ICSoLT · 2027</div>
</section>

<section class="dates-strip" aria-label="{{ __('Provisional important dates') }}">
    <div class="container dates-grid">
        <div class="dates-intro"><span class="overline">{{ __('Plan ahead') }}</span><strong>{{ __('Important dates') }}</strong><small>{{ __('All dates are provisional') }}</small></div>
        <div class="date-item"><span>{{ __('30 Apr 2027') }}</span><strong>{{ __('Abstract deadline') }}</strong></div>
        <div class="date-item"><span>{{ __('21 May 2027') }}</span><strong>{{ __('Acceptance notices') }}</strong></div>
        <div class="date-item"><span>{{ __('15 Jun 2027') }}</span><strong>{{ __('Early registration') }}</strong></div>
        <div class="date-item"><span>{{ __('10 Jul 2027') }}</span><strong>{{ __('Camera-ready paper') }}</strong></div>
        <div class="date-item date-conference"><span>{{ __('19–21 Aug 2027') }}</span><strong>{{ __('Conference dates') }}</strong></div>
    </div>
</section>

<section class="section participation-section" id="participate" aria-labelledby="participation-title">
    <div class="container">
        <div class="section-heading heading-split">
            <div><p class="eyebrow">{{ __('Take part') }}</p><h2 id="participation-title">{{ __('A place for every perspective') }}</h2></div>
            <p>{{ __('Share new findings, listen and connect, or help shape the proposed gathering. Choose the route that fits your work.') }}</p>
        </div>
        <div class="participation-grid">
            <article class="participation-card participation-feature">
                <span class="card-icon"><svg class="icon"><use href="#icon-book"/></svg></span>
                <p class="overline">{{ __('01 · Contribute research') }}</p><h3>{{ __('Present your work') }}</h3>
                <p>{{ __('Propose an oral, poster or virtual presentation across the conference’s three research areas.') }}</p>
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
            <h2 id="about-title">{!! __('Three disciplines.<br><em>Shared questions.</em>') !!}</h2>
            <p>{{ __('Social structures shape whose voices are heard. Language carries memory, identity and knowledge. Tourism changes places and livelihoods. ICSoLT brings these fields into dialogue so research can attend to the people and contexts behind them.') }}</p>
            <p>{{ __('The proposed programme welcomes rigorous empirical studies, critical perspectives and practice-based work. We particularly value contributions that connect disciplines without losing sight of local histories and lived experience.') }}</p>
            <details class="prose-read-more">
                <summary>{{ __('Read more') }}</summary>
                <p>{{ __('Born from a shared conviction among educators and field researchers across Southeast Asia, ICSoLT was conceived as an annual meeting where humanities, social inquiry, and destination studies speak the same language. Across its editions, the forum has grown from regional roundtables into an international hybrid gathering that welcomes both seasoned scholars and emerging postgraduate voices.') }}</p>
            </details>
            <div class="about-metrics" aria-label="{{ __('Conference at a glance') }}"><div><strong>03</strong><span>{{ __('research disciplines') }}</span></div><div><strong>05</strong><span>{{ __('ways to participate') }}</span></div><div><strong>01</strong><span>{{ __('shared forum') }}</span></div></div>
            <a class="button button-navy" href="#tracks">{{ __('Explore the research tracks') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
        </div>
        <div class="about-aside">
            <div class="about-note"><span class="note-number">01</span><div><h3>{{ __('Study social change') }}</h3><p>{{ __('Examine institutions, communities, migration, inequality and the policies that shape everyday life.') }}</p></div></div>
            <div class="about-note"><span class="note-number">02</span><div><h3>{{ __('Listen to language') }}</h3><p>{{ __('Explore multilingual practice, discourse, language learning and the preservation of linguistic heritage.') }}</p></div></div>
            <div class="about-note"><span class="note-number">03</span><div><h3>{{ __('Rethink travel') }}</h3><p>{{ __('Investigate hospitality, cultural heritage, destination stewardship and the distribution of tourism’s benefits.') }}</p></div></div>
            <div class="proposed-note"><strong>{{ __('Planning note') }}</strong><p>{{ __('This is a proposed 2027 conference edition. Dates, programme, venue and participation arrangements are awaiting organiser confirmation.') }}</p></div>
        </div>
    </div>
</section>

<section class="section speakers-section" id="speakers" aria-labelledby="speakers-title">
    <div class="container">
        <div class="section-heading heading-split">
            <div><p class="eyebrow">{{ __('Keynotes & plenary conversations') }}</p><h2 id="speakers-title">{{ __('Research voices, soon to be announced') }}</h2></div>
            <p>{{ __('Invitations are in development. The proposed speaker profiles below describe the intended breadth of the programme; no individual or affiliation is confirmed.') }}</p>
        </div>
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
                    <article class="speaker-card slider-card">
                        <div class="speaker-portrait portrait-social"><img class="person-photo" src="{{ asset('images/portraits/member-1.svg') }}" alt="{{ __('Professor of Social Inquiry') }}" loading="lazy"></div>
                        <div class="speaker-details"><span class="speaker-status">{{ __('Proposed profile · invitation pending') }}</span><h3>{{ __('Professor of Social Inquiry') }}</h3><p class="speaker-affiliation">{{ __('Affiliation and country to be confirmed') }}</p><p class="speaker-talk">{{ __('“Belonging, mobility and the changing social contract”') }}</p><span class="track-label">{{ __('Social Sciences · Plenary keynote') }}</span></div>
                    </article>
                    <article class="speaker-card slider-card">
                        <div class="speaker-portrait portrait-language"><img class="person-photo" src="{{ asset('images/portraits/member-2.svg') }}" alt="{{ __('Professor of Applied Linguistics') }}" loading="lazy"></div>
                        <div class="speaker-details"><span class="speaker-status">{{ __('Proposed profile · invitation pending') }}</span><h3>{{ __('Professor of Applied Linguistics') }}</h3><p class="speaker-affiliation">{{ __('Affiliation and country to be confirmed') }}</p><p class="speaker-talk">{{ __('“Language, memory and the work of cultural transmission”') }}</p><span class="track-label">{{ __('Language & Linguistics · Plenary keynote') }}</span></div>
                    </article>
                    <article class="speaker-card slider-card">
                        <div class="speaker-portrait portrait-tourism"><img class="person-photo" src="{{ asset('images/portraits/member-3.svg') }}" alt="{{ __('Professor of Tourism Studies') }}" loading="lazy"></div>
                        <div class="speaker-details"><span class="speaker-status">{{ __('Proposed profile · invitation pending') }}</span><h3>{{ __('Professor of Tourism Studies') }}</h3><p class="speaker-affiliation">{{ __('Affiliation and country to be confirmed') }}</p><p class="speaker-talk">{{ __('“From visitor economy to shared stewardship”') }}</p><span class="track-label">{{ __('Tourism & Hospitality · Plenary keynote') }}</span></div>
                    </article>
                    <article class="speaker-card slider-card">
                        <div class="speaker-portrait portrait-social"><img class="person-photo" src="{{ asset('images/portraits/member-5.svg') }}" alt="{{ __('Professor of Digital Humanities') }}" loading="lazy"></div>
                        <div class="speaker-details"><span class="speaker-status">{{ __('Proposed profile · invitation pending') }}</span><h3>{{ __('Professor of Digital Humanities') }}</h3><p class="speaker-affiliation">{{ __('Affiliation and country to be confirmed') }}</p><p class="speaker-talk">{{ __('“Human-centred AI across culture, language and place”') }}</p><span class="track-label">{{ __('Interdisciplinary · Plenary keynote') }}</span></div>
                    </article>
                </div>
            </div>
        </div>
        <div class="speaker-cta-row">
            <a class="button button-outline-navy" href="{{ \App\Support\Site::href('conference/speakers') }}#speaker-form">{{ __('Apply as a speaker') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
        </div>
    </div>
</section>

<section class="section tracks-section" id="tracks" aria-labelledby="tracks-title">
    <div class="container tracks-layout">
        <div class="tracks-intro">
            <p class="eyebrow">{{ __('Call for papers') }}</p><h2 id="tracks-title">{{ __('Research that crosses boundaries') }}</h2>
            <p>{{ __('Submit an original abstract aligned with one of three tracks. Interdisciplinary work may identify a primary track and explain its connections in the proposal.') }}</p>
            <a class="button button-gold" href="{{ route('submission') }}">{{ __('Read submission guidance') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
            <p class="deadline-note"><svg class="icon"><use href="#icon-calendar"/></svg> {{ __('Proposed abstract deadline:') }} <strong>{{ __('30 April 2027') }}</strong></p>
        </div>
        <div class="track-tabs" data-tabs>
            <div class="tab-list" role="tablist" aria-label="{{ __('Conference research tracks') }}">
                <button id="tab-social" type="button" role="tab" aria-selected="true" aria-controls="panel-social" tabindex="0">01 <span>{{ __('Social Sciences') }}</span></button>
                <button id="tab-language" type="button" role="tab" aria-selected="false" aria-controls="panel-language" tabindex="-1">02 <span>{{ __('Language & Linguistics') }}</span></button>
                <button id="tab-tourism" type="button" role="tab" aria-selected="false" aria-controls="panel-tourism" tabindex="-1">03 <span>{{ __('Tourism & Hospitality') }}</span></button>
            </div>
            <section class="tab-panel" id="panel-social" role="tabpanel" aria-labelledby="tab-social" tabindex="0">
                <p class="overline">{{ __('Track 01') }}</p><h3>{{ __('People, institutions and social change') }}</h3>
                <p>{{ __('Research on the forces that shape participation, social relations and public life across diverse communities.') }}</p>
                <ul class="topic-list"><li>{{ __('Social inequality, inclusion and community wellbeing') }}</li><li>{{ __('Migration, mobility, identity and belonging') }}</li><li>{{ __('Public policy, governance and civic participation') }}</li><li>{{ __('Gender, family, youth and intergenerational relations') }}</li><li>{{ __('Digital society, media and social transformation') }}</li><li>{{ __('Indigenous knowledge, heritage and community-led research') }}</li></ul>
            </section>
            <section class="tab-panel" id="panel-language" role="tabpanel" aria-labelledby="tab-language" tabindex="0" hidden>
                <p class="overline">{{ __('Track 02') }}</p><h3>{{ __('Language, meaning and communication') }}</h3>
                <p>{{ __('Studies of language as social practice, educational resource, cultural record and means of connection across borders. This track invites research on applied linguistics, English language teaching (ELT), linguistic landscapes, tourism discourse, and intercultural mediation. It also welcomes work on artificial intelligence in language education and community efforts to document and sustain heritage languages.') }}</p>
                <ul class="topic-list"><li>{{ __('Applied linguistics, language learning and multilingual education') }}</li><li>{{ __('Sociolinguistics, language policy and linguistic rights') }}</li><li>{{ __('Translation, interpreting and intercultural communication') }}</li><li>{{ __('Discourse, digital communication and media language') }}</li><li>{{ __('Language, identity, migration and transnational life') }}</li><li>{{ __('Documentation, revitalisation and the transmission of heritage languages') }}</li></ul>
            </section>
            <section class="tab-panel" id="panel-tourism" role="tabpanel" aria-labelledby="tab-tourism" tabindex="0" hidden>
                <p class="overline">{{ __('Track 03') }}</p><h3>{{ __('Tourism, hospitality and place') }}</h3>
                <p>{{ __('Critical and applied perspectives on visitor economies, host communities and the stewardship of destinations.') }}</p>
                <ul class="topic-list"><li>{{ __('Community-based tourism and equitable local livelihoods') }}</li><li>{{ __('Cultural heritage, interpretation and living traditions') }}</li><li>{{ __('Responsible, regenerative and low-impact tourism') }}</li><li>{{ __('Hospitality work, service cultures and workforce wellbeing') }}</li><li>{{ __('Destination governance, planning and resilience') }}</li><li>{{ __('Digital platforms, visitor experience and tourism communication') }}</li></ul>
            </section>
        </div>
    </div>
</section>

<section class="publication-section" id="publications" aria-labelledby="publications-title">
    <div class="container publication-layout">
        <div><p class="eyebrow eyebrow-on-dark">{{ __('Research beyond the meeting') }}</p><h2 id="publications-title">{{ __('A considered path to publication') }}</h2><p>{{ __('Publication opportunities are planned as separate editorial routes. Acceptance to present does not guarantee acceptance for publication.') }}</p></div>
        <div class="publication-options">
            <article><span>01</span><div><h3>{{ __('Peer-reviewed proceedings') }}</h3><p>{{ __('Eligible full papers may be considered for proposed conference proceedings following independent editorial review and the applicable author guidelines.') }}</p></div></article>
            <article><span>02</span><div><h3>{{ __('Journal consideration') }}</h3><p>{{ __('Selected authors may be invited to submit an extended manuscript to a participating journal. Each manuscript would undergo that journal’s own editorial and peer-review process.') }}</p></div></article>
            <article><span>03</span><div><h3>{{ __('Transparent review') }}</h3><p>{{ __('Review criteria, publication partners, fees and any indexing arrangements will be stated only after they are formally confirmed.') }}</p></div></article>
            <p class="publication-caveat">{{ __('No journal partnership, indexing status or publication outcome is currently guaranteed or implied.') }}</p>
        </div>
    </div>
</section>

<section class="section program-section" id="program" aria-labelledby="program-title">
    <div class="container program-layout">
        <div class="program-copy"><p class="eyebrow">{{ __('Programme at a glance') }}</p><h2 id="program-title">{{ __('Three days of exchange') }}</h2><p>{{ __('The outline below is a proposed structure to help participants plan. Session times, speakers and delivery arrangements will be confirmed in the final programme.') }}</p><a class="button button-outline-navy" href="{{ route('registration') }}">{{ __('View participation options') }} <svg class="icon"><use href="#icon-arrow"/></svg></a></div>
        <div class="program-days">
            <article><span class="program-day">{{ __('Day 01') }} <small>{{ __('19 August') }}</small></span><div><h3>{{ __('Welcome & shared foundations') }}</h3><p>{{ __('Opening plenary · Parallel research sessions · Welcome reception') }}</p></div></article>
            <article><span class="program-day">{{ __('Day 02') }} <small>{{ __('20 August') }}</small></span><div><h3>{{ __('Methods, language & place') }}</h3><p>{{ __('Keynote conversation · Track sessions · Research exchange') }}</p></div></article>
            <article><span class="program-day">{{ __('Day 03') }} <small>{{ __('21 August') }}</small></span><div><h3>{{ __('Practice & responsible futures') }}</h3><p>{{ __('Applied panels · Closing plenary · Publication and next steps') }}</p></div></article>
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
                <caption class="sr-only">{{ __('Indicative planning rates for the proposed ICSoLT 2027 conference') }}</caption>
                <thead><tr><th scope="col">{{ __('Participation category') }}</th><th scope="col">{{ __('Early rate') }}</th><th scope="col">{{ __('Standard rate') }}</th><th scope="col">{{ __('Proposed access') }}</th></tr></thead>
                <tbody>
                    <tr><th scope="row">{{ __('In-person presenter') }}</th><td>US$ 320</td><td>US$ 390</td><td>{{ __('In-person sessions') }}</td></tr>
                    <tr><th scope="row">{{ __('Student presenter') }}</th><td>US$ 220</td><td>US$ 270</td><td>{{ __('In-person sessions') }}</td></tr>
                    <tr><th scope="row">{{ __('Listener / attendee') }}</th><td>US$ 190</td><td>US$ 240</td><td>{{ __('In-person sessions') }}</td></tr>
                    <tr><th scope="row">{{ __('Virtual presenter') }}</th><td>US$ 160</td><td>US$ 200</td><td>{{ __('Online sessions') }}</td></tr>
                    <tr><th scope="row">{{ __('Virtual attendee') }}</th><td>US$ 95</td><td>US$ 120</td><td>{{ __('Online sessions') }}</td></tr>
                </tbody>
            </table>
        </div>
        <div class="rates-footnote"><span><svg class="icon"><use href="#icon-calendar"/></svg> {{ __('Proposed early rate closes 15 June 2027') }}</span><a class="text-link" href="{{ route('registration') }}">{{ __('See registration notes') }} <svg class="icon"><use href="#icon-arrow"/></svg></a></div>
    </div>
</section>

<section class="venue-section" id="venue" aria-labelledby="venue-title">
    <div class="venue-graphic" aria-hidden="true">
        <div class="venue-sun"></div><div class="venue-ridge ridge-back"></div><div class="venue-ridge ridge-front"></div>
        <div class="venue-water"><span></span><span></span><span></span></div>
        <div class="venue-seal">BALI<br><small>INDONESIA</small></div>
    </div>
    <div class="container venue-content">
        <div class="venue-copy"><p class="eyebrow eyebrow-on-dark">{{ __('Meet in Bali · connect worldwide') }}</p><h2 id="venue-title">{{ __('A proposed gathering in Nusa Dua') }}</h2><p>{{ __('Bali, Indonesia is the proposed host destination for the in-person programme, with virtual access planned to support participation across time zones. Nusa Dua is under consideration as the conference area; a specific venue and accommodation arrangements have not been confirmed.') }}</p><div class="venue-actions"><a class="button button-gold" href="{{ \App\Support\Site::href('conference/venue') }}">{{ __('Venue & accommodation') }} <svg class="icon"><use href="#icon-arrow"/></svg></a><a class="button button-outline-light" href="https://wa.me/628113802027?text=Hello%20ICSoLT%202027%20Secretariat" target="_blank" rel="noopener noreferrer">{{ __('WhatsApp Secretariat') }}</a><a class="venue-email" href="mailto:secretariat@icsolt-conference.org">{{ __('Ask the secretariat') }}</a></div></div>
        <aside class="venue-facts"><span class="overline">{{ __('Destination notes') }}</span><p><strong>{{ __('Proposed host') }}</strong>{{ __('Bali, Indonesia') }}</p><p><strong>{{ __('Conference area') }}</strong>{{ __('Nusa Dua · under consideration') }}</p><p><strong>{{ __('Participation') }}</strong>{{ __('Proposed hybrid format') }}</p><p class="venue-disclaimer">{{ __('Travel, accommodation, visa and accessibility guidance will be published after venue confirmation.') }}</p></aside>
    </div>
</section>

<section class="closing-cta" aria-labelledby="closing-title">
    <div class="container closing-inner"><div><p class="eyebrow eyebrow-on-dark">{{ __('Be part of the conversation') }}</p><h2 id="closing-title">{{ __('Bring your research to the table.') }}</h2><p>{{ __('Contribute an abstract or follow the proposed conference updates.') }}</p></div><div class="closing-actions"><a class="button button-gold" href="{{ route('submission') }}">{{ __('Prepare an abstract') }} <svg class="icon"><use href="#icon-arrow"/></svg></a><a class="button button-outline-light" href="{{ route('registration') }}">{{ __('Registration information') }}</a></div></div>
</section>
@endsection
