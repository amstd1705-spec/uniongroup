@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
<ol class="step-list">
    @foreach ($block['items'] as $item)
        <li>
            <span class="step-number" aria-hidden="true">{{ str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT) }}</span>
            <div><h3>{{ $item['title'] }}</h3><p>{{ $item['text'] }}</p></div>
        </li>
    @endforeach
</ol>
