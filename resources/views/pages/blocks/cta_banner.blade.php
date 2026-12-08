@use('App\Support\Site')
<div class="editorial-cta-band">
    <div class="editorial-cta-copy">
        @if (! empty($block['kicker']))
            <span class="editorial-cta-kicker">{{ $block['kicker'] }}</span>
        @endif
        @if (! empty($block['heading']))
            <h2>{{ $block['heading'] }}</h2>
        @endif
        @if (! empty($block['text']))
            <p>{{ $block['text'] }}</p>
        @endif
    </div>
    <div class="editorial-cta-actions">
        @if (! empty($block['primary']))
            <a class="button button-navy" href="{{ Site::href($block['primary']['href']) }}">
                {{ $block['primary']['label'] }} <svg class="icon"><use href="#icon-arrow"/></svg>
            </a>
        @endif
        @if (! empty($block['secondary']))
            <a class="button button-outline-navy" href="{{ Site::href($block['secondary']['href']) }}">
                {{ $block['secondary']['label'] }}
            </a>
        @endif
    </div>
</div>
