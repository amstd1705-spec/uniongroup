@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
<dl class="facts-list">
    @foreach ($block['items'] as [$label, $value])
        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
    @endforeach
</dl>
