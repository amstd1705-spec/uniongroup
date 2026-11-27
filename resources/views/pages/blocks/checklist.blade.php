@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset
<ul class="role-list">
    @foreach ($block['items'] as $item)
        <li><span class="role-check" aria-hidden="true">✓</span><span>{{ $item }}</span></li>
    @endforeach
</ul>
