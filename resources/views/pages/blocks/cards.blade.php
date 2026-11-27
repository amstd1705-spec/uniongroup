@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset
<div class="info-grid info-grid-{{ $block['cols'] ?? 2 }}">
    @foreach ($block['items'] as $item)
        <article class="info-card">
            @isset($item['tag'])<span class="info-tag">{{ $item['tag'] }}</span>@endisset
            <h3>{{ $item['title'] }}</h3>
            <p>{{ $item['text'] }}</p>
        </article>
    @endforeach
</div>
