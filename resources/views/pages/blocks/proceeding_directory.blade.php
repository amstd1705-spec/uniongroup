@php
    $items = $block['items'] ?? [];
@endphp

@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset

<div style="display: flex; justify-content: flex-end; margin-bottom: 14px;">
    <a class="journal-btn journal-btn-outline" href="#register-proceeding-form">{{ __('Register a Proceeding') }} &darr;</a>
</div>

@if (! empty($items))
    <div class="proceeding-list">
        @foreach ($items as $pr)
            <article class="proceeding-card">
                <div class="proceeding-main">
                    <div class="proceeding-badges">
                        @if (! empty($pr['abbreviation']))
                            <span class="journal-abbr">{{ $pr['abbreviation'] }}</span>
                        @endif
                        @if (! empty($pr['e_isbn']))
                            <span class="journal-issn">e-ISBN: {{ $pr['e_isbn'] }}</span>
                        @endif
                        @if (! empty($pr['p_isbn']))
                            <span class="journal-issn">p-ISBN: {{ $pr['p_isbn'] }}</span>
                        @endif
                    </div>

                    <h3>{{ $pr['full_name'] ?? '' }}</h3>

                    @if (! empty($pr['conference_name']))
                        <p class="proceeding-conf">{{ $pr['conference_name'] }}</p>
                    @endif

                    @if (! empty($pr['publisher']))
                        <p class="proceeding-pub"><strong>{{ __('Publisher:') }}</strong> {{ $pr['publisher'] }}</p>
                    @endif

                    @if (! empty($pr['short_description']))
                        <p class="proceeding-desc">{{ $pr['short_description'] }}</p>
                    @endif

                    <div class="proceeding-actions">
                        @if (! empty($pr['url_proceedings']))
                            <a class="journal-btn journal-btn-primary" href="{{ $pr['url_proceedings'] }}" target="_blank" rel="noopener noreferrer">
                                {{ __('Visit Proceedings') }} ↗
                            </a>
                        @endif
                        @if (! empty($pr['url_indexing']))
                            <a class="journal-btn journal-btn-outline" href="{{ $pr['url_indexing'] }}" target="_blank" rel="noopener noreferrer">
                                {{ __('Indexing') }} ↗
                            </a>
                        @endif
                    </div>
                </div>

                <div class="proceeding-cover-col">
                    <img class="proceeding-cover" src="{{ asset($pr['cover'] ?? 'images/covers/proceeding-icsolt.svg') }}" alt="{{ $pr['full_name'] ?? 'Proceeding Cover' }}" loading="lazy">
                </div>
            </article>
        @endforeach
    </div>
@else
    <p class="journal-empty">{{ __('No conference proceedings have been published yet.') }}</p>
@endif

<section class="publication-submit-section" id="register-proceeding-form">
    <div class="publication-submit-head">
        <span class="committee-group-kicker">{{ __('Conference Proceedings') }}</span>
        <h2>{{ __('Register a Proceeding') }}</h2>
        <p class="block-intro">{{ __('Submit your conference proceedings metadata and cover below for review and listing on the ICSoLT Proceeding page.') }}</p>
    </div>

    @if (session('proceeding_success'))
        <div class="page-notice" role="status" style="border-left-color: #157347; background: #EDF7F1; color: #0F5132; margin-bottom: 16px;">
            {{ session('proceeding_success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="page-notice is-important" role="alert" style="margin-bottom: 16px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form class="conference-form" method="POST" action="{{ route('publications.proceeding.apply') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="form-field">
                <label for="p-eisbn">{{ __('e-ISBN') }}</label>
                <input id="p-eisbn" name="e_isbn" value="{{ old('e_isbn') }}" placeholder="e.g. 978-623-0000-01-4" maxlength="80">
            </div>
            <div class="form-field">
                <label for="p-pisbn">{{ __('p-ISBN') }}</label>
                <input id="p-pisbn" name="p_isbn" value="{{ old('p_isbn') }}" placeholder="e.g. 978-623-0000-02-1" maxlength="80">
            </div>
            <div class="form-field">
                <label for="p-abbr">{{ __('Proceeding Abbreviation') }}</label>
                <input id="p-abbr" name="abbreviation" value="{{ old('abbreviation') }}" placeholder="e.g. ICSoLT-PROC 2027" maxlength="60" required>
            </div>
            <div class="form-field">
                <label for="p-publisher">{{ __('Publisher') }}</label>
                <input id="p-publisher" name="publisher" value="{{ old('publisher') }}" placeholder="e.g. MDPI / ICSoLT Academic Press" maxlength="255" required>
            </div>
            <div class="form-field form-field-wide">
                <label for="p-fullname">{{ __('Proceeding Full Name') }}</label>
                <input id="p-fullname" name="full_name" value="{{ old('full_name') }}" placeholder="e.g. Proceedings of the International Conference on Social Sciences, Language, and Tourism" maxlength="255" required>
            </div>
            <div class="form-field form-field-wide">
                <label for="p-conf">{{ __('Conference Name') }}</label>
                <input id="p-conf" name="conference_name" value="{{ old('conference_name') }}" placeholder="e.g. ICSoLT 2027 · Bali, Indonesia · 19–21 August 2027" maxlength="255" required>
            </div>
            <div class="form-field form-field-wide">
                <label for="p-desc">{{ __('Short Description about the Proceedings') }}</label>
                <textarea id="p-desc" name="short_description" rows="4" minlength="15" required placeholder="{{ __('Briefly describe the proceedings scope, volume details, and editorial coverage...') }}">{{ old('short_description') }}</textarea>
            </div>
            <div class="form-field form-field-wide">
                <label for="p-cover">{{ __('Upload Cover') }} <span class="field-hint">{{ __('JPG, PNG, WEBP or SVG · max 2 MB') }}</span></label>
                <input id="p-cover" class="form-file-input" name="cover" type="file" accept="image/jpeg,image/png,image/webp,image/svg+xml">
            </div>
            <div class="form-field">
                <label for="p-url">{{ __('URL Proceedings') }}</label>
                <input id="p-url" name="url_proceedings" type="url" value="{{ old('url_proceedings') }}" placeholder="https://www.mdpi.com/2504-3900/45/1" required>
            </div>
            <div class="form-field">
                <label for="p-indexing">{{ __('URL Indexing') }}</label>
                <input id="p-indexing" name="url_indexing" type="url" value="{{ old('url_indexing') }}" placeholder="https://...">
            </div>
        </div>
        <p class="form-notice">{{ __('Your proceeding registration is recorded in the ICSoLT database and will be reviewed by our team before public listing.') }}</p>
        <button class="button button-navy" type="submit">{{ __('Submit proceeding registration') }} <svg class="icon"><use href="#icon-arrow"/></svg></button>
    </form>
</section>
