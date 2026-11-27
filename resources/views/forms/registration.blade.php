@extends('layouts.app')

@section('title', 'Registration Information | ICSoLT 2027')
@section('content')
<section class="inner-hero inner-hero-compact"><div class="container inner-hero-content">
    <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ \App\Support\Site::href('join/attendee/attendee-registration') }}">Join Conference</a><span aria-hidden="true">/</span><span aria-current="page">Registration</span></nav>
    <p class="eyebrow eyebrow-on-dark">Proposed participation packages</p><h1>Choose how you would like to take part</h1>
    <p>Review the indicative planning categories below. Final registration fees, inclusions, payment methods and terms have not been announced.</p>
</div></section>
<section class="section registration-detail"><div class="container">
    <div class="section-heading heading-split"><div><p class="eyebrow">Illustrative planning rates</p><h2>In-person and virtual access</h2></div><p>All amounts are sample planning figures in United States dollars. They are not confirmed prices, an invitation to pay or a booking facility.</p></div>
    <div class="package-grid">
        <article class="package-card"><span class="package-type">Presenting author</span><h3>Early-bird presenter</h3><p class="package-price">US$ 320 <small>indicative</small></p><p>Proposed in-person access for one presenting author. Student planning rate: US$ 220.</p><ul><li>Research session access</li><li>Proposed participant materials</li><li>Certificate subject to attendance terms</li></ul><a href="{{ route('submission') }}" class="button button-outline-navy">Submission guidance</a></article>
        <article class="package-card package-featured"><span class="package-type">Presenting author</span><h3>Standard presenter</h3><p class="package-price">US$ 390 <small>indicative</small></p><p>Proposed in-person access after the early registration period. Student planning rate: US$ 270.</p><ul><li>Research session access</li><li>Proposed participant materials</li><li>Certificate subject to attendance terms</li></ul><a href="{{ route('submission') }}" class="button button-navy">Submission guidance</a></article>
        <article class="package-card"><span class="package-type">Listener / attendee</span><h3>In-person attendee</h3><p class="package-price">US$ 190 <small>indicative</small></p><p>Proposed access for participants who are not presenting a paper.</p><ul><li>Plenary and track sessions</li><li>Proposed networking programme</li><li>Certificate subject to attendance terms</li></ul><a href="{{ \App\Support\Site::href('join/attendee/attendee-fee') }}" class="button button-outline-navy">Attendee information</a></article>
        <article class="package-card"><span class="package-type">Remote participation</span><h3>Virtual presenter</h3><p class="package-price">US$ 160 <small>indicative</small></p><p>Proposed online access for authors presenting through a virtual session.</p><ul><li>Scheduled virtual presentation</li><li>Online session access</li><li>Certificate subject to attendance terms</li></ul><a href="{{ route('submission') }}" class="button button-outline-navy">Submission guidance</a></article>
        <article class="package-card"><span class="package-type">Remote participation</span><h3>Virtual attendee</h3><p class="package-price">US$ 95 <small>indicative</small></p><p>Proposed online listening access without a presentation.</p><ul><li>Selected online sessions</li><li>Proposed digital programme</li><li>Certificate subject to attendance terms</li></ul><a href="{{ \App\Support\Site::href('join/attendee/attendee-fee') }}" class="button button-outline-navy">Attendee information</a></article>
    </div>
    <div class="registration-note"><svg class="icon"><use href="#icon-calendar"/></svg><p><strong>Proposed early registration deadline: 15 June 2027.</strong><br>Registration is not open. Do not send payment or personal information through this preview website.</p></div>
</div></section>
<section class="section registration-faq"><div class="container faq-layout"><div><p class="eyebrow">Planning questions</p><h2>What is confirmed?</h2></div><div class="faq-list">
    <details><summary>Are the fees final?</summary><p>No. The amounts are illustrative planning estimates only. Confirmed fees and inclusions will be published before registration opens.</p></details>
    <details><summary>Can I register or pay on this website?</summary><p>No. This website is a frontend preview without a payment processor or registration database. Do not submit payment details here.</p></details>
    <details><summary>Will virtual participants be able to present?</summary><p>Live virtual presentations are proposed. Technical requirements, time-zone scheduling and accessibility arrangements remain to be confirmed.</p></details>
</div></div></section>
@endsection
