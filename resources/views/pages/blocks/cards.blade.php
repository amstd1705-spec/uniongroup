@use('App\Support\Site')
@php
    $isDirectoryCards = collect($block['items'] ?? [])->contains(fn ($it) => array_key_exists('members', $it));
@endphp
@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset

@if ($isDirectoryCards)
    <div class="committee-directory">
        @foreach ($block['items'] as $gIdx => $item)
            @php
                $isLeadershipTier = $gIdx === 0 || str_contains(strtolower((string) ($item['title'] ?? '')), 'steering');
            @endphp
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
                    @if ($isLeadershipTier)
                        <div class="committee-featured-list">
                            @foreach ($item['members'] as $member)
                                @php
                                    $pUrl = trim((string) ($member['profile_link'] ?? ''));
                                    $bioText = trim((string) ($member['bio'] ?? ''));
                                @endphp
                                <article class="committee-featured-card">
                                    <div class="committee-featured-photo-wrap">
                                        <img class="committee-featured-photo" src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" loading="lazy">
                                    </div>
                                    <div class="committee-featured-body">
                                        <h4>{{ $member['name'] }}</h4>
                                        <span class="committee-featured-role">{{ $member['role'] }}</span>
                                        <p class="committee-featured-aff">{{ $member['affiliation'] }}</p>
                                        <div class="committee-featured-actions">
                                            <button
                                                type="button"
                                                class="committee-profile-btn"
                                                data-open-member-modal
                                                data-name="{{ $member['name'] }}"
                                                data-role="{{ $member['role'] }}"
                                                data-affiliation="{{ $member['affiliation'] }}"
                                                data-track="{{ $member['track'] ?? '' }}"
                                                data-photo="{{ asset($member['photo']) }}"
                                                data-bio="{{ $bioText }}"
                                                data-profile-link="{{ $pUrl }}"
                                                data-email="{{ $member['email'] ?? '' }}"
                                            >{{ __('Profile') }} <span aria-hidden="true">&rarr;</span></button>
                                            @if ($pUrl !== '')
                                                @php
                                                    $isOrcid = str_contains(strtolower($pUrl), 'orcid.org');
                                                    $orcidId = $isOrcid ? trim((string) parse_url($pUrl, PHP_URL_PATH), '/') : '';
                                                @endphp
                                                <a class="division-member-link" href="{{ $pUrl }}" target="_blank" rel="noopener noreferrer">
                                                    {{ $isOrcid ? ('ORCID · ' . $orcidId) : __('External Profile') }} ↗
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="division-members">
                            @foreach ($item['members'] as $member)
                                @php
                                    $pUrl = trim((string) ($member['profile_link'] ?? ''));
                                    $bioText = trim((string) ($member['bio'] ?? ''));
                                @endphp
                                <article class="division-member">
                                    <img class="division-member-photo" src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" loading="lazy">
                                    <div class="division-member-info">
                                        <strong>{{ $member['name'] }}</strong>
                                        <span class="division-member-role">{{ $member['role'] }}</span>
                                        <span class="division-member-aff">{{ $member['affiliation'] }}</span>
                                        @if (! empty($member['track']))
                                            <span class="division-member-track">{{ $member['track'] }}</span>
                                        @endif
                                        <div class="division-member-actions">
                                            <button
                                                type="button"
                                                class="committee-profile-btn is-sm"
                                                data-open-member-modal
                                                data-name="{{ $member['name'] }}"
                                                data-role="{{ $member['role'] }}"
                                                data-affiliation="{{ $member['affiliation'] }}"
                                                data-track="{{ $member['track'] ?? '' }}"
                                                data-photo="{{ asset($member['photo']) }}"
                                                data-bio="{{ $bioText }}"
                                                data-profile-link="{{ $pUrl }}"
                                                data-email="{{ $member['email'] ?? '' }}"
                                            >{{ __('Profile') }} <span aria-hidden="true">&rarr;</span></button>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                @else
                    <p class="division-empty">{{ __('No members published in this group yet.') }}</p>
                @endif
            </section>
        @endforeach
    </div>

    @once
        <div class="member-modal-backdrop" id="committee-member-modal" hidden role="dialog" aria-modal="true" aria-labelledby="cmm-name">
            <div class="member-modal-dialog">
                <button type="button" class="member-modal-close" data-close-member-modal aria-label="{{ __('Close profile') }}">&times;</button>
                <div class="member-modal-header">
                    <div class="member-modal-photo-wrap">
                        <img id="cmm-photo" src="" alt="" class="member-modal-photo">
                    </div>
                    <div class="member-modal-meta">
                        <h3 id="cmm-name"></h3>
                        <p id="cmm-role" class="member-modal-role"></p>
                        <p id="cmm-aff" class="member-modal-aff"></p>
                        <p id="cmm-track" class="member-modal-track" hidden></p>
                        <div class="member-modal-links">
                            <a id="cmm-profile-link" class="member-modal-ext-btn" href="#" target="_blank" rel="noopener noreferrer" hidden></a>
                            <a id="cmm-email-link" class="member-modal-email-btn" href="#" hidden>
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                                <span>{{ __('Email') }}</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="member-modal-body">
                    <p id="cmm-bio" class="member-modal-bio"></p>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const modal = document.getElementById('committee-member-modal');
                if (!modal) return;
                const photoEl = document.getElementById('cmm-photo');
                const nameEl = document.getElementById('cmm-name');
                const roleEl = document.getElementById('cmm-role');
                const affEl = document.getElementById('cmm-aff');
                const trackEl = document.getElementById('cmm-track');
                const bioEl = document.getElementById('cmm-bio');
                const extEl = document.getElementById('cmm-profile-link');
                const mailEl = document.getElementById('cmm-email-link');

                const closeModal = () => {
                    modal.hidden = true;
                    document.body.style.overflow = '';
                };

                document.querySelectorAll('[data-open-member-modal]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const d = btn.dataset;
                        photoEl.src = d.photo || '';
                        photoEl.alt = d.name || '';
                        nameEl.textContent = d.name || '';
                        roleEl.textContent = d.role || '';
                        affEl.textContent = d.affiliation || '';

                        if (d.track) {
                            trackEl.textContent = d.track;
                            trackEl.hidden = false;
                        } else {
                            trackEl.hidden = true;
                        }

                        bioEl.textContent = d.bio || 'Committee member profile at ICSoLT 2027.';

                        if (d.profileLink) {
                            const isOrcid = d.profileLink.toLowerCase().includes('orcid.org');
                            extEl.href = d.profileLink;
                            extEl.textContent = isOrcid ? 'View ORCID Profile ↗' : 'View Academic Profile ↗';
                            extEl.hidden = false;
                        } else {
                            extEl.hidden = true;
                        }

                        if (d.email) {
                            mailEl.href = 'mailto:' + d.email;
                            mailEl.hidden = false;
                        } else {
                            mailEl.hidden = true;
                        }

                        modal.hidden = false;
                        document.body.style.overflow = 'hidden';
                    });
                });

                modal.querySelectorAll('[data-close-member-modal]').forEach((el) => {
                    el.addEventListener('click', closeModal);
                });
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !modal.hidden) closeModal();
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
