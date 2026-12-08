@use('App\Support\Site')
@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset

<div class="partners-directory">
    @foreach ($block['groups'] ?? [] as $group)
        @php
            $items = $group['items'] ?? [];
            $isFeatured = ($group['layout'] ?? '') === 'featured';
        @endphp
        <section class="partner-tier">
            <header class="partner-tier-head partner-tier-head-centered">
                @if (! empty($group['kicker']))
                    <span class="partner-tier-kicker">{{ $group['kicker'] }}</span>
                @endif
                <h3>{{ $group['title'] }}</h3>
                @if (! empty($group['description']))
                    <p>{{ $group['description'] }}</p>
                @endif
            </header>

            <div class="partner-logo-grid {{ $isFeatured ? 'is-featured-tier' : 'is-multi-tier' }}">
                @foreach ($items as $org)
                    <article class="partner-logo-card">
                        <div class="partner-logo-box">
                            <img src="{{ asset($org['logo'] ?? 'images/icsolt-emblem.png') }}" alt="{{ $org['name'] }}" loading="lazy">
                        </div>
                        <div class="partner-logo-copy">
                            @if (! empty($org['role']))
                                <span class="partner-logo-role">{{ $org['role'] }}</span>
                            @endif
                            <strong>{{ $org['name'] }}</strong>
                            @if (! empty($org['location']))
                                <span class="partner-logo-loc">{{ $org['location'] }}</span>
                            @endif
                            @if (! empty($org['summary']))
                                <p>{{ $org['summary'] }}</p>
                            @endif
                            @if (! empty($org['cta_label']) && ! empty($org['cta_href']))
                                @php($isExternal = str_starts_with($org['cta_href'], 'http'))
                                <a class="partner-cta-pill" href="{{ Site::href($org['cta_href']) }}" @if ($isExternal) target="_blank" rel="noopener noreferrer" @endif>
                                    {{ $org['cta_label'] }}
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
