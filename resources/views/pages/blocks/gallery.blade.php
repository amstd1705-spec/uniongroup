@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset

<div class="gallery-grid">
    @foreach ($block['items'] ?? [] as $photo)
        <figure class="gallery-card">
            <div class="gallery-media">
                <img src="{{ asset($photo['image']) }}" alt="{{ $photo['caption'] ?? ($photo['title'] ?? 'ICSoLT Gallery') }}" loading="lazy">
            </div>
            <figcaption class="gallery-caption">
                @if (! empty($photo['title']))
                    <strong>{{ $photo['title'] }}</strong>
                @endif
                @if (! empty($photo['caption']))
                    <span>{{ $photo['caption'] }}</span>
                @endif
                @if (! empty($photo['date']))
                    <time>{{ $photo['date'] }}</time>
                @endif
            </figcaption>
        </figure>
    @endforeach
</div>
