@extends('layouts.app')

@php
    $cfg = \App\Models\SiteSetting::allValues();
@endphp

@section('title', __('Registration Information') . ' | ' . $cfg['site_short_name'])
@section('content')
<section class="inner-hero inner-hero-compact"><div class="container inner-hero-content">
    <nav class="breadcrumbs" aria-label="{{ __('Breadcrumb') }}"><a href="{{ route('home') }}">{{ __('Home') }}</a><span aria-hidden="true">/</span><a href="{{ \App\Support\Site::href('join/attendee/attendee-registration') }}">{{ __('Join Conference') }}</a><span aria-hidden="true">/</span><span aria-current="page">{{ __('Registration') }}</span></nav>
    <p class="eyebrow eyebrow-on-dark">{{ __('Proposed participation packages') }}</p><h1>{{ __($cfg['registration_page_heading']) }}</h1>
    <p>{{ __($cfg['registration_page_lead']) }}</p>
</div></section>
<section class="section registration-detail"><div class="container">
    <div class="section-heading heading-split"><div><p class="eyebrow">{{ __('Illustrative planning rates') }}</p><h2>{{ __('In-person and virtual access') }}</h2></div><p>{{ __('All amounts are sample planning figures in United States dollars. They are not confirmed prices, an invitation to pay or a booking facility.') }}</p></div>
    <div class="package-grid">
        <article class="package-card"><span class="package-type">{{ __('Presenting author') }}</span><h3>{{ __('Early-bird presenter') }}</h3><p class="package-price">US$ {{ $cfg['fee_presenter_early'] }} <small>{{ __('indicative') }}</small></p><p>{{ __('Proposed in-person access for one presenting author.') }} {{ __('Student presenter') }}: US$ {{ $cfg['fee_student_early'] }}.</p><ul><li>{{ __('Research session access') }}</li><li>{{ __('Proposed participant materials') }}</li><li>{{ __('Certificate subject to attendance terms') }}</li></ul><a href="{{ route('submission') }}" class="button button-outline-navy">{{ __('Submission guidance') }}</a></article>
        <article class="package-card package-featured"><span class="package-type">{{ __('Presenting author') }}</span><h3>{{ __('Standard presenter') }}</h3><p class="package-price">US$ {{ $cfg['fee_presenter_standard'] }} <small>{{ __('indicative') }}</small></p><p>{{ __('Proposed in-person access after the early registration period.') }} {{ __('Student presenter') }}: US$ {{ $cfg['fee_student_standard'] }}.</p><ul><li>{{ __('Research session access') }}</li><li>{{ __('Proposed participant materials') }}</li><li>{{ __('Certificate subject to attendance terms') }}</li></ul><a href="{{ route('submission') }}" class="button button-navy">{{ __('Submission guidance') }}</a></article>
        <article class="package-card"><span class="package-type">{{ __('Listener / attendee') }}</span><h3>{{ __('In-person attendee') }}</h3><p class="package-price">US$ {{ $cfg['fee_attendee_early'] }} <small>{{ __('indicative') }}</small></p><p>{{ __('Proposed access for participants who are not presenting a paper.') }}</p><ul><li>{{ __('Plenary and track sessions') }}</li><li>{{ __('Proposed networking programme') }}</li><li>{{ __('Certificate subject to attendance terms') }}</li></ul><a href="{{ \App\Support\Site::href('join/attendee/attendee-fee') }}" class="button button-outline-navy">{{ __('Attendee information') }}</a></article>
        <article class="package-card"><span class="package-type">{{ __('Remote participation') }}</span><h3>{{ __('Virtual presenter') }}</h3><p class="package-price">US$ {{ $cfg['fee_virtual_presenter_early'] }} <small>{{ __('indicative') }}</small></p><p>{{ __('Proposed online access for authors presenting through a virtual session.') }}</p><ul><li>{{ __('Scheduled virtual presentation') }}</li><li>{{ __('Online session access') }}</li><li>{{ __('Certificate subject to attendance terms') }}</li></ul><a href="{{ route('submission') }}" class="button button-outline-navy">{{ __('Submission guidance') }}</a></article>
        <article class="package-card"><span class="package-type">{{ __('Remote participation') }}</span><h3>{{ __('Virtual attendee') }}</h3><p class="package-price">US$ {{ $cfg['fee_virtual_attendee_early'] }} <small>{{ __('indicative') }}</small></p><p>{{ __('Proposed online listening access without a presentation.') }}</p><ul><li>{{ __('Selected online sessions') }}</li><li>{{ __('Proposed digital programme') }}</li><li>{{ __('Certificate subject to attendance terms') }}</li></ul><a href="{{ \App\Support\Site::href('join/attendee/attendee-fee') }}" class="button button-outline-navy">{{ __('Attendee information') }}</a></article>
    </div>
    <div class="registration-note"><svg class="icon"><use href="#icon-calendar"/></svg><p><strong>{{ __('Early registration') }}: {{ __($cfg['early_registration_label']) }}.</strong><br>{{ __($cfg['registration_notice_text']) }}</p></div>
</div></section>
<section class="section submission-section" id="register-form"><div class="container form-layout">
    <div class="form-main">
        <p class="eyebrow">{{ __('Online registration') }}</p>
        <h2>{{ __('Register & generate invoice') }}</h2>
        @if (session('registration_success'))
            <div class="page-notice" role="status" style="border-left-color: #157347; background: #EDF7F1; color: #0F5132; margin-bottom: 18px;">
                {{ session('registration_success') }}
                <div style="margin-top: 8px;"><a href="{{ route('login') }}" style="font-weight: 600; color: #0F5132; text-decoration: underline;">{{ __('Sign in to Participant Portal') }} &rarr;</a></div>
            </div>
        @endif
        @if ($errors->any())
            <div class="page-notice is-important" role="alert" style="margin-bottom: 18px;">
                {{ $errors->first() }}
            </div>
        @endif
        <form class="conference-form" method="POST" action="{{ route('registration.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-field"><label for="reg-first-name">{{ __('First name') }}</label><input id="reg-first-name" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required></div>
                <div class="form-field"><label for="reg-last-name">{{ __('Last name') }}</label><input id="reg-last-name" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required></div>
                <div class="form-field"><label for="reg-email">{{ __('Email') }}</label><input id="reg-email" name="payer_email" type="email" value="{{ old('payer_email', auth()->user()?->isPeserta() ? auth()->user()->email : '') }}" autocomplete="email" required></div>
                <div class="form-field"><label for="reg-phone">{{ __('Phone / WhatsApp number') }}</label><input id="reg-phone" name="phone_whatsapp" type="tel" value="{{ old('phone_whatsapp') }}" placeholder="+62 812-3456-7890" required></div>
                <div class="form-field form-field-wide"><label for="reg-aff">{{ __('Institutional affiliation') }}</label><input id="reg-aff" name="affiliation" value="{{ old('affiliation') }}" autocomplete="organization" required></div>
                <div class="form-field">
                    <label for="reg-cat">{{ __('Participation category') }}</label>
                    <select id="reg-cat" name="category" required>
                        <option value="early_presenter" {{ old('category') === 'early_presenter' ? 'selected' : '' }}>{{ __('Early-bird presenter') }} — US$ {{ $cfg['fee_presenter_early'] }}</option>
                        <option value="standard_presenter" {{ old('category') === 'standard_presenter' ? 'selected' : '' }}>{{ __('Standard presenter') }} — US$ {{ $cfg['fee_presenter_standard'] }}</option>
                        <option value="student_presenter" {{ old('category') === 'student_presenter' ? 'selected' : '' }}>{{ __('Student presenter') }} — US$ {{ $cfg['fee_student_early'] }}</option>
                        <option value="in_person_attendee" {{ old('category') === 'in_person_attendee' ? 'selected' : '' }}>{{ __('In-person attendee') }} — US$ {{ $cfg['fee_attendee_early'] }}</option>
                        <option value="virtual_presenter" {{ old('category') === 'virtual_presenter' ? 'selected' : '' }}>{{ __('Virtual presenter') }} — US$ {{ $cfg['fee_virtual_presenter_early'] }}</option>
                        <option value="virtual_attendee" {{ old('category') === 'virtual_attendee' ? 'selected' : '' }}>{{ __('Virtual attendee') }} — US$ {{ $cfg['fee_virtual_attendee_early'] }}</option>
                    </select>
                </div>
                <div class="form-field">
                    <label for="reg-method">{{ __('Preferred payment method') }}</label>
                    <select id="reg-method" name="payment_method" required>
                        <option value="bank_transfer">{{ __('Bank transfer (IDR + unique verification code)') }}</option>
                        <option value="international_wire">{{ __('International wire transfer (TT)') }}</option>
                        <option value="virtual_account">{{ __('Virtual account') }}</option>
                    </select>
                </div>
            </div>
            <p class="form-notice">{{ __('Submitting this form creates your official conference invoice with a unique 3-digit verification code and activates your Participant Portal account.') }}</p>
            <button class="button button-navy" type="submit">{{ __('Complete registration') }} <svg class="icon"><use href="#icon-arrow"/></svg></button>
        </form>
    </div>
    <aside class="form-sidebar">
        <span class="overline">{{ __('Bank transfer details') }}</span>
        <h3>{{ $cfg['bank_name'] }}</h3>
        <p style="margin-bottom: 10px;"><strong>{{ $cfg['bank_account_number'] }}</strong><br>{{ $cfg['bank_account_holder'] }}</p>
        @if (! empty($cfg['bank_swift_code']))
            <p style="font-size: 13px; color: #526071;">SWIFT / BIC: {{ $cfg['bank_swift_code'] }}</p>
        @endif
        <p class="sidebar-caveat">{{ __('After registering, sign in to the Participant Portal to submit your transfer confirmation for Finance verification.') }}</p>
    </aside>
</div></section>
<section class="section registration-faq"><div class="container faq-layout"><div><p class="eyebrow">{{ __('Registration questions') }}</p><h2>{{ __('How registration works') }}</h2></div><div class="faq-list">
    <details><summary>{{ __('Can I register directly on this website?') }}</summary><p>{{ __('Yes. Submitting the form above registers your account in the ICSoLT database and generates an official invoice with a unique transfer code that our Finance team verifies.') }}</p></details>
    <details><summary>{{ __('How do I confirm my payment?') }}</summary><p>{{ __('Sign in to the Participant Portal using your registered email, select your invoice, and submit your transfer reference so the Finance team can verify it.') }}</p></details>
    <details><summary>{{ __('Will virtual participants be able to present?') }}</summary><p>{{ __('Yes. Select Virtual Presenter during registration or abstract submission to be scheduled for a live online presentation slot.') }}</p></details>
</div></div></section>
@endsection
