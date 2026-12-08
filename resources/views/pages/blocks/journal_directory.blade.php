@php
    $items = $block['items'] ?? [];
    $categories = \App\Models\ConferenceJournal::CATEGORIES;
@endphp

@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset

<div class="journal-portal" data-journal-portal>
    <div class="journal-filter-bar">
        <div class="journal-cat-row" role="tablist" aria-label="{{ __('Filter journals by track') }}">
            <span class="journal-cat-label">{{ __('Category:') }}</span>
            <button type="button" class="journal-cat-pill is-active" data-jcat="all" aria-selected="true">{{ __('All Tracks') }}</button>
            @foreach ($categories as $cKey => $cLabel)
                <button type="button" class="journal-cat-pill" data-jcat="{{ $cKey }}" aria-selected="false">{{ __($cLabel) }}</button>
            @endforeach
        </div>
        <div class="journal-meta-row">
            <span class="journal-count" data-jcount>{{ __('Showing') }} {{ count($items) }} {{ count($items) === 1 ? __('journal') : __('journals') }}.</span>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <input type="search" class="journal-search-input" data-jsearch placeholder="{{ __('Search journal title, abbreviation, ISSN...') }}" aria-label="{{ __('Search journals') }}">
                <a class="journal-btn journal-btn-outline" href="#register-journal-form">{{ __('Register a Journal') }} &darr;</a>
            </div>
        </div>
    </div>

    @if (! empty($items))
        <div class="journal-grid" data-jgrid>
            @foreach ($items as $j)
                @php
                    $searchHay = strtolower(implode(' ', array_filter([
                        $j['abbreviation'] ?? '',
                        $j['full_name'] ?? '',
                        $j['publisher'] ?? '',
                        $j['e_issn'] ?? '',
                        $j['p_issn'] ?? '',
                        $j['short_description'] ?? '',
                    ])));
                @endphp
                <article class="journal-card" data-jcard data-cat="{{ $j['category'] ?? 'tourism' }}" data-search="{{ $searchHay }}">
                    <div class="journal-cover-col">
                        <img class="journal-cover" src="{{ asset($j['cover'] ?? 'images/covers/journal-tourism.svg') }}" alt="{{ $j['full_name'] ?? 'Journal Cover' }}" loading="lazy">
                    </div>
                    <div class="journal-body-col">
                        <div class="journal-badges">
                            @if (! empty($j['abbreviation']))
                                <span class="journal-abbr">{{ $j['abbreviation'] }}</span>
                            @endif
                            @if (! empty($j['e_issn']))
                                <span class="journal-issn">e-ISSN: {{ $j['e_issn'] }}</span>
                            @endif
                            @if (! empty($j['p_issn']))
                                <span class="journal-issn">p-ISSN: {{ $j['p_issn'] }}</span>
                            @endif
                        </div>

                        <h3>{{ $j['full_name'] ?? '' }}</h3>

                        @if (! empty($j['publisher']))
                            <p class="journal-publisher">{{ $j['publisher'] }}</p>
                        @endif

                        @if (! empty($j['short_description']))
                            <p class="journal-desc">{{ $j['short_description'] }}</p>
                        @endif

                        <div class="journal-extra" data-jextra hidden>
                            <dl class="journal-dl">
                                @if (! empty($j['category_label']))<dt>{{ __('Track') }}</dt><dd>{{ __($j['category_label']) }}</dd>@endif
                                @if (! empty($j['e_issn']))<dt>e-ISSN</dt><dd>{{ $j['e_issn'] }}</dd>@endif
                                @if (! empty($j['p_issn']))<dt>p-ISSN</dt><dd>{{ $j['p_issn'] }}</dd>@endif
                                @if (! empty($j['publisher']))<dt>{{ __('Publisher') }}</dt><dd>{{ $j['publisher'] }}</dd>@endif
                            </dl>
                            @if (! empty($j['url_current']) || ! empty($j['url_indexing']))
                                <div class="journal-sublinks">
                                    @if (! empty($j['url_current']))
                                        <a href="{{ $j['url_current'] }}" target="_blank" rel="noopener noreferrer">{{ __('Current Journal Issue') }} ↗</a>
                                    @endif
                                    @if (! empty($j['url_indexing']))
                                        <a href="{{ $j['url_indexing'] }}" target="_blank" rel="noopener noreferrer">{{ __('Indexing') }} ↗</a>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="journal-actions">
                            <button type="button" class="journal-btn journal-btn-outline" data-jtoggle aria-expanded="false" data-more="{{ __('Read More') }}" data-less="{{ __('Show Less') }}">
                                {{ __('Read More') }}
                            </button>
                            @if (! empty($j['url_journal']))
                                <a class="journal-btn journal-btn-primary" href="{{ $j['url_journal'] }}" target="_blank" rel="noopener noreferrer">
                                    {{ __('Visit Site') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <p class="journal-empty" data-jempty hidden>{{ __('No journals match the selected category or search query.') }}</p>
    @else
        <p class="journal-empty">{{ __('No journals have been published yet.') }}</p>
    @endif

    <section class="publication-submit-section" id="register-journal-form">
        <div class="publication-submit-head">
            <span class="committee-group-kicker">{{ __('Partner Journals') }}</span>
            <h2>{{ __('Register a Journal') }}</h2>
            <p class="block-intro">{{ __('Submit your peer-reviewed journal details below to be listed on the ICSoLT Journals portal.') }}</p>
        </div>

        @if (session('journal_success'))
            <div class="page-notice" role="status" style="border-left-color: #157347; background: #EDF7F1; color: #0F5132; margin-bottom: 16px;">
                {{ session('journal_success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="page-notice is-important" role="alert" style="margin-bottom: 16px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="conference-form" method="POST" action="{{ route('publications.journal.apply') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="form-field">
                    <label for="j-category">{{ __('Category') }}</label>
                    <select id="j-category" name="category" required>
                        <option value="">{{ __('Select a track') }}</option>
                        @foreach ($categories as $cKey => $cLabel)
                            <option value="{{ $cKey }}" {{ old('category') === $cKey ? 'selected' : '' }}>{{ __($cLabel) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label for="j-abbr">{{ __('Journal Abbreviation') }}</label>
                    <input id="j-abbr" name="abbreviation" value="{{ old('abbreviation') }}" placeholder="e.g. JRET" maxlength="60" required>
                </div>
                <div class="form-field">
                    <label for="j-eissn">{{ __('e-ISSN') }}</label>
                    <input id="j-eissn" name="e_issn" value="{{ old('e_issn') }}" placeholder="e.g. 2443-0668" maxlength="60">
                </div>
                <div class="form-field">
                    <label for="j-pissn">{{ __('p-ISSN') }}</label>
                    <input id="j-pissn" name="p_issn" value="{{ old('p_issn') }}" placeholder="e.g. 2406-9019" maxlength="60">
                </div>
                <div class="form-field form-field-wide">
                    <label for="j-fullname">{{ __('Journal Full Name') }}</label>
                    <input id="j-fullname" name="full_name" value="{{ old('full_name') }}" placeholder="e.g. Journal of Research in Ecotourism and Tourism" maxlength="255" required>
                </div>
                <div class="form-field">
                    <label for="j-publisher">{{ __('Publisher') }}</label>
                    <input id="j-publisher" name="publisher" value="{{ old('publisher') }}" placeholder="e.g. Warmadewa University Press" maxlength="255" required>
                </div>
                <div class="form-field">
                    <label for="j-cover">{{ __('Upload Cover') }} <span class="field-hint">{{ __('JPG, PNG, WEBP or SVG · max 2 MB') }}</span></label>
                    <input id="j-cover" class="form-file-input" name="cover" type="file" accept="image/jpeg,image/png,image/webp,image/svg+xml">
                </div>
                <div class="form-field form-field-wide">
                    <label for="j-desc">{{ __('Short Description about the Journal') }}</label>
                    <textarea id="j-desc" name="short_description" rows="4" minlength="15" required placeholder="{{ __('Briefly describe the journal focus, scope, and review process...') }}">{{ old('short_description') }}</textarea>
                </div>
                <div class="form-field form-field-wide">
                    <label for="j-url">{{ __('URL Journal') }}</label>
                    <input id="j-url" name="url_journal" type="url" value="{{ old('url_journal') }}" placeholder="https://ejournal.warmadewa.ac.id/index.php/jret" required>
                </div>
                <div class="form-field">
                    <label for="j-current">{{ __('URL Current Journal') }}</label>
                    <input id="j-current" name="url_current" type="url" value="{{ old('url_current') }}" placeholder="https://ejournal.warmadewa.ac.id/index.php/jret/issue/current">
                </div>
                <div class="form-field">
                    <label for="j-indexing">{{ __('URL Indexing') }}</label>
                    <input id="j-indexing" name="url_indexing" type="url" value="{{ old('url_indexing') }}" placeholder="https://...">
                </div>
            </div>
            <p class="form-notice">{{ __('Your journal registration is recorded in the ICSoLT database and will be reviewed by our team before public listing.') }}</p>
            <button class="button button-navy" type="submit">{{ __('Submit journal registration') }} <svg class="icon"><use href="#icon-arrow"/></svg></button>
        </form>
    </section>
</div>

@once
<script>
(function () {
    document.querySelectorAll('[data-journal-portal]').forEach((portal) => {
        const pills = portal.querySelectorAll('[data-jcat]');
        const cards = portal.querySelectorAll('[data-jcard]');
        const countEl = portal.querySelector('[data-jcount]');
        const emptyEl = portal.querySelector('[data-jempty]');
        const searchEl = portal.querySelector('[data-jsearch]');
        let activeCat = 'all';

        const applyFilter = () => {
            const q = (searchEl?.value || '').trim().toLowerCase();
            let shown = 0;
            cards.forEach((card) => {
                const matchCat = activeCat === 'all' || card.dataset.cat === activeCat;
                const matchSearch = q === '' || (card.dataset.search || '').includes(q);
                const visible = matchCat && matchSearch;
                card.hidden = !visible;
                if (visible) shown++;
            });
            if (countEl) {
                countEl.textContent = `Showing ${shown} ${shown === 1 ? 'journal' : 'journals'}.`;
            }
            if (emptyEl) {
                emptyEl.hidden = shown > 0;
            }
        };

        pills.forEach((pill) => {
            pill.addEventListener('click', () => {
                activeCat = pill.dataset.jcat || 'all';
                pills.forEach((p) => {
                    const isAct = p === pill;
                    p.classList.toggle('is-active', isAct);
                    p.setAttribute('aria-selected', isAct ? 'true' : 'false');
                });
                applyFilter();
            });
        });

        if (searchEl) {
            searchEl.addEventListener('input', applyFilter);
        }

        portal.querySelectorAll('[data-jtoggle]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const card = btn.closest('[data-jcard]');
                const extra = card?.querySelector('[data-jextra]');
                if (!card || !extra) return;
                const open = card.classList.toggle('is-expanded');
                extra.hidden = !open;
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                btn.textContent = open ? (btn.dataset.less || 'Show Less') : (btn.dataset.more || 'Read More');
            });
        });
    });
})();
</script>
@endonce
