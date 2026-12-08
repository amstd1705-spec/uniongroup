@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset

<div class="partners-directory">
    @foreach ($block['groups'] ?? [] as $group)
        <section class="partner-tier">
            <header class="partner-tier-head">
                <span class="partner-tier-kicker">{{ $group['kicker'] ?? '' }}</span>
                <h3>{{ $group['title'] }}</h3>
                @if (! empty($group['description']))
                    <p>{{ $group['description'] }}</p>
                @endif
            </header>

            <div class="partner-logo-grid">
                @foreach ($group['items'] ?? [] as $org)
                    <article class="partner-logo-card">
                        <div class="partner-logo-box">
                            <img src="{{ asset($org['logo'] ?? 'images/icsolt-emblem.png') }}" alt="{{ $org['name'] }}" loading="lazy">
                        </div>
                        <div class="partner-logo-copy">
                            <strong>{{ $org['name'] }}</strong>
                            @if (! empty($org['role']))
                                <span class="partner-logo-role">{{ $org['role'] }}</span>
                            @endif
                            @if (! empty($org['location']))
                                <span class="partner-logo-loc">{{ $org['location'] }}</span>
                            @endif
                            @if (! empty($org['summary']))
                                <p>{{ $org['summary'] }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
