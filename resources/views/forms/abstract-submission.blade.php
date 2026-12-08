@extends('layouts.app')

@php
    $cfg = \App\Models\SiteSetting::allValues();
    $guidanceItems = array_values(array_filter(array_map('trim', explode("\n", str_replace(["\r\n", "\r"], "\n", $cfg['abstract_guidance_lines'])))));
@endphp

@section('title', __('Abstract Submission') . ' | ' . $cfg['site_short_name'])
@section('content')
<section class="inner-hero inner-hero-compact"><div class="container inner-hero-content">
    <nav class="breadcrumbs" aria-label="{{ __('Breadcrumb') }}"><a href="{{ route('home') }}">{{ __('Home') }}</a><span aria-hidden="true">/</span><a href="{{ \App\Support\Site::href('join/presenter/call-for-papers') }}">{{ __('Call for papers') }}</a><span aria-hidden="true">/</span><span aria-current="page">{{ __('Abstract submission') }}</span></nav>
    <p class="eyebrow eyebrow-on-dark">{{ __('Call for papers') }} · {{ __($cfg['abstract_deadline_label']) }}</p><h1>{{ __($cfg['abstract_page_heading']) }}</h1>
    <p>{{ __($cfg['abstract_page_lead']) }}</p>
</div></section>
<section class="section submission-section"><div class="container form-layout">
    <div class="form-main"><p class="eyebrow">{{ __('Abstract submission') }}</p><h2>{{ __('Submit your abstract') }}</h2>
        @if (session('abstract_success'))
            <div class="page-notice" role="status" style="border-left-color: #157347; background: #EDF7F1; color: #0F5132; margin-bottom: 18px;">
                {{ session('abstract_success') }}
                <div style="margin-top: 8px;"><a href="{{ route('login') }}" style="font-weight: 600; color: #0F5132; text-decoration: underline;">{{ __('Sign in to Participant Portal') }} &rarr;</a></div>
            </div>
        @endif
        @if ($errors->any())
            <div class="page-notice is-important" role="alert" style="margin-bottom: 18px;">
                {{ $errors->first() }}
            </div>
        @endif
        <form class="conference-form" method="POST" action="{{ route('submission.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-field"><label for="author-first-name">{{ __('First name') }}</label><input id="author-first-name" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required></div>
                <div class="form-field"><label for="author-last-name">{{ __('Last name') }}</label><input id="author-last-name" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required></div>
                <div class="form-field"><label for="author-email">{{ __('Contact email') }}</label><input id="author-email" name="email" type="email" value="{{ old('email', auth()->user()?->isPeserta() ? auth()->user()->email : '') }}" autocomplete="email" required></div>
                <div class="form-field"><label for="author-phone">{{ __('Phone / WhatsApp number') }}</label><input id="author-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="+62 812-3456-7890" required></div>
                <div class="form-field form-field-wide"><label for="author-affiliation">{{ __('Institutional affiliation') }}</label><input id="author-affiliation" name="affiliation" value="{{ old('affiliation') }}" autocomplete="organization" required></div>
                <div class="form-field form-field-wide"><label for="research-track">{{ __('Primary research track') }}</label><select id="research-track" name="track" required><option value="">{{ __('Select a track') }}</option><option value="Track 1 · Social Sciences & Cultural Studies" {{ old('track') === 'Track 1 · Social Sciences & Cultural Studies' ? 'selected' : '' }}>{{ __('Social Sciences & Cultural Studies') }}</option><option value="Track 2 · Language, Linguistics & Communication" {{ old('track') === 'Track 2 · Language, Linguistics & Communication' ? 'selected' : '' }}>{{ __('Language, Linguistics & Communication') }}</option><option value="Track 3 · Tourism, Hospitality & Destination Management" {{ old('track') === 'Track 3 · Tourism, Hospitality & Destination Management' ? 'selected' : '' }}>{{ __('Tourism, Hospitality & Destination Management') }}</option><option value="Track 4 · Interdisciplinary & Emerging Perspectives" {{ old('track') === 'Track 4 · Interdisciplinary & Emerging Perspectives' ? 'selected' : '' }}>{{ __('Interdisciplinary & Emerging Perspectives') }}</option></select></div>
                <div class="form-field form-field-wide"><label for="abstract-title">{{ __('Presentation title') }}</label><input id="abstract-title" name="title" value="{{ old('title') }}" maxlength="200" required></div>
                <div class="form-field form-field-wide"><label for="abstract-text">{{ __('Abstract') }} <span class="field-hint">{{ __('150–250 words') }}</span></label><textarea id="abstract-text" name="abstract" rows="8" minlength="80" maxlength="3500" required aria-describedby="abstract-help abstract-count">{{ old('abstract') }}</textarea><small id="abstract-help">{{ __('State the research question, methods or approach, principal findings or expected contribution, and relevance to the selected track.') }}</small><small id="abstract-count" data-word-count>0 {{ __('words') }}</small></div>
                <div class="form-field"><label for="presentation-format">{{ __('Preferred presentation format') }}</label><select id="presentation-format" name="format" required><option value="">{{ __('Select a format') }}</option><option value="in_person_oral" {{ old('format') === 'in_person_oral' ? 'selected' : '' }}>{{ __('In-person oral presentation') }}</option><option value="in_person_poster" {{ old('format') === 'in_person_poster' ? 'selected' : '' }}>{{ __('In-person poster presentation') }}</option><option value="virtual_live" {{ old('format') === 'virtual_live' ? 'selected' : '' }}>{{ __('Live virtual presentation') }}</option></select></div>
                <div class="form-field"><label for="co-author">{{ __('Co-author names') }} <span class="field-hint">{{ __('Optional') }}</span></label><input id="co-author" name="coauthors" value="{{ old('coauthors') }}" placeholder="{{ __('e.g. Putu Mahendra, Sari Dewi, Budi Santoso') }}" maxlength="1000"><small>{{ __('You may enter more than one name, separated by commas (,).') }}</small></div>
            </div>
            <p class="form-notice">{{ __('Your abstract is submitted directly to the ICSoLT review system. A Participant Portal account is created automatically so you can track review progress, invoice, and schedule.') }}</p>
            <button class="button button-gold" type="submit">{{ __('Submit abstract') }} <svg class="icon"><use href="#icon-arrow"/></svg></button>
        </form>
    </div>
    <aside class="form-sidebar"><span class="overline">{{ __('Before you begin') }}</span><h3>{{ __('Submission guidance') }}</h3>
        <ol>
            @foreach ($guidanceItems as $gItem)
                <li>{{ __($gItem) }}</li>
            @endforeach
        </ol>
        <p class="sidebar-date"><strong>{{ __('Abstract deadline') }}</strong>{{ __($cfg['abstract_deadline_label']) }}</p>
        <p class="sidebar-caveat">{{ __('Dates, submission procedures and review criteria are provisional and subject to confirmation.') }}</p>
    </aside>
</div></section>
@endsection
