@extends('layouts.app')

@section('title', 'Abstract Submission | ICSoLT 2027')
@section('content')
<section class="inner-hero inner-hero-compact"><div class="container inner-hero-content">
    <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ \App\Support\Site::href('join/presenter/call-for-papers') }}">Call for papers</a><span aria-hidden="true">/</span><span aria-current="page">Abstract submission</span></nav>
    <p class="eyebrow eyebrow-on-dark">Call for papers · Proposed deadline 30 April 2027</p><h1>Share your research with ICSoLT</h1>
    <p>Prepare a concise, original abstract that makes its research question, approach and contribution clear. The form below demonstrates the proposed submission fields; it is not connected to a submission system.</p>
</div></section>
<section class="section submission-section"><div class="container form-layout">
    <div class="form-main"><p class="eyebrow">Proposed abstract details</p><h2>Submission preview</h2>
        <form class="conference-form" data-demo-form>
            <div class="form-grid">
                <div class="form-field"><label for="author-name">Presenting author’s full name</label><input id="author-name" name="author_name" autocomplete="name" required></div>
                <div class="form-field"><label for="author-email">Contact email</label><input id="author-email" name="email" type="email" autocomplete="email" required></div>
                <div class="form-field"><label for="author-affiliation">Institutional affiliation</label><input id="author-affiliation" name="affiliation" autocomplete="organization" required></div>
                <div class="form-field"><label for="research-track">Primary research track</label><select id="research-track" name="track" required><option value="">Select a track</option><option>Social Sciences</option><option>Language &amp; Linguistics</option><option>Tourism &amp; Hospitality</option></select></div>
                <div class="form-field form-field-wide"><label for="abstract-title">Proposed presentation title</label><input id="abstract-title" name="title" maxlength="200" required></div>
                <div class="form-field form-field-wide"><label for="abstract-text">Abstract <span class="field-hint">150–250 words</span></label><textarea id="abstract-text" name="abstract" rows="8" minlength="150" maxlength="2500" required aria-describedby="abstract-help abstract-count"></textarea><small id="abstract-help">State the research question, methods or approach, principal findings or expected contribution, and relevance to the selected track.</small><small id="abstract-count" data-word-count>0 words</small></div>
                <div class="form-field"><label for="presentation-format">Preferred presentation format</label><select id="presentation-format" name="format" required><option value="">Select a format</option><option>In-person oral presentation</option><option>In-person poster presentation</option><option>Live virtual presentation</option></select></div>
                <div class="form-field"><label for="co-author">Co-author names <span class="field-hint">Optional</span></label><input id="co-author" name="coauthors"></div>
            </div>
            <p class="form-notice">Preview only: your information stays in this browser and will not be sent or stored. A secure submission platform must be configured before submissions can be accepted.</p>
            <button class="button button-gold" type="submit">Validate submission preview <svg class="icon"><use href="#icon-arrow"/></svg></button>
            <p class="form-feedback" aria-live="polite"></p>
        </form>
    </div>
    <aside class="form-sidebar"><span class="overline">Before you begin</span><h3>Submission guidance</h3>
        <ol><li>Choose one primary track and a concise, informative title.</li><li>Write an original abstract of 150–250 words in academic English.</li><li>Identify the research question, approach, contribution and track relevance.</li><li>Indicate your preferred presentation format; allocation is subject to review.</li><li>Remove identifying information if a future review process requires anonymisation.</li></ol>
        <p class="sidebar-date"><strong>Proposed deadline</strong>30 April 2027</p>
        <p class="sidebar-caveat">Dates, submission procedures and review criteria are provisional and subject to confirmation.</p>
    </aside>
</div></section>
@endsection
