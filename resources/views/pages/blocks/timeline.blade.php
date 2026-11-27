@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
<ol class="timeline">
    @foreach ($block['items'] as $item)
        <li class="{{ ! empty($item['highlight']) ? 'is-highlight' : '' }}">
            <span class="timeline-date">{{ $item['date'] }}</span>
            <div><h3>{{ $item['title'] }}</h3>@isset($item['text'])<p>{{ $item['text'] }}</p>@endisset</div>
        </li>
    @endforeach
</ol>
