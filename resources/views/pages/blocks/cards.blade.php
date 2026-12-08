@use('App\Support\Site')
@php
    $isDirectoryCards = collect($block['items'] ?? [])->contains(fn ($it) => array_key_exists('members', $it));
@endphp
@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset

@if ($isDirectoryCards)
    <div class="committee-directory">
        @foreach ($block['items'] as $item)
            <section class="committee-group">
                <header class="committee-group-head">
                    <div>
                        @isset($item['tag'])<span class="committee-group-kicker">{{ $item['tag'] }}</span>@endisset
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['text'] }}</p>
                    </div>
                    <span class="committee-group-count">{{ count($item['members'] ?? []) }}</span>
                </header>

                @if (! empty($item['members']))
                    <div class="division-members">
                        @foreach ($item['members'] as $member)
                            @php
                                $bioText = trim((string) ($member['bio'] ?? ''));
                                $needsToggle = mb_strlen($bioText) > 75 || str_contains($bioText, "\n");
                            @endphp
                            <article class="division-member" data-member-card>
                                <img class="division-member-photo" src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" loading="lazy">
                                <div class="division-member-info">
                                    <strong>{{ $member['name'] }}</strong>
                                    <span class="division-member-role">{{ $member['role'] }}</span>
                                    <span class="division-member-aff">{{ $member['affiliation'] }}</span>
                                    @if (! empty($member['profile_link']))
                                        @php
                                            $pUrl = (string) $member['profile_link'];
                                            $isOrcid = str_contains(strtolower($pUrl), 'orcid.org');
                                            $orcidId = $isOrcid ? trim((string) parse_url($pUrl, PHP_URL_PATH), '/') : '';
                                        @endphp
                                        <a class="division-member-link" href="{{ $pUrl }}" target="_blank" rel="noopener noreferrer">
                                            @if ($isOrcid)
                                                ORCID{{ $orcidId !== '' ? ' · ' . $orcidId : '' }} ↗
                                            @else
                                                {{ __('Academic profile') }} ↗
                                            @endif
                                        </a>
                                    @endif
                                    @if (! empty($member['track']))
                                        <span class="division-member-track">{{ $member['track'] }}</span>
                                    @endif
                                    @if ($bioText !== '')
                                        <p class="division-member-bio">{{ $bioText }}</p>
                                    @endif
                                    @if ($needsToggle)
                                        <button
                                            type="button"
                                            class="division-readmore-btn"
                                            data-member-toggle
                                            aria-expanded="false"
                                            data-label-more="{{ __('Read more') }}"
                                            data-label-less="{{ __('Show less') }}"
                                        >{{ __('Read more') }}</button>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="division-empty">{{ __('No members published in this group yet.') }}</p>
                @endif
            </section>
        @endforeach
    </div>

    @once
        <script>
            (function () {
                document.querySelectorAll('[data-member-toggle]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const card = btn.closest('[data-member-card]');
                        if (!card) return;
                        const expanded = card.classList.toggle('is-expanded');
                        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                        btn.textContent = expanded ? (btn.dataset.labelLess || 'Show less') : (btn.dataset.labelMore || 'Read more');
                    });
                });
            })();
        </script>
    @endonce
@else
<div class="info-grid info-grid-{{ $block['cols'] ?? 2 }}">
    @foreach ($block['items'] as $item)
        <article class="info-card">
            @isset($item['tag'])<span class="info-tag">{{ $item['tag'] }}</span>@endisset
            <h3>{{ $item['title'] }}</h3>
            <p>{{ $item['text'] }}</p>

            @isset($item['read_more'])
                <details class="card-read-more">
                    <summary>{{ __('Read more') }}</summary>
                    @if (is_array($item['read_more']))
                        <ul class="card-read-more-list">
                            @foreach ($item['read_more'] as $extra)
                                <li>{{ $extra }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p>{{ $item['read_more'] }}</p>
                    @endif
                </details>
            @endisset

            @isset($item['links'])
                <div class="card-links">
                    @foreach ($item['links'] as $link)
                        @php($isExternal = str_starts_with($link['href'], 'http'))
                        <a class="text-link" href="{{ Site::href($link['href']) }}" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif>
                            {{ $link['label'] }} <svg class="icon"><use href="#icon-arrow"/></svg>
                        </a>
                    @endforeach
                </div>
            @endisset

            @isset($item['href'])
                @php($isExternal = str_starts_with($item['href'], 'http'))
                <a class="text-link card-cta-link" href="{{ Site::href($item['href']) }}" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif>
                    {{ $item['cta'] ?? __('Learn more') }} <svg class="icon"><use href="#icon-arrow"/></svg>
                </a>
            @endisset
        </article>
    @endforeach
</div>
@endif
