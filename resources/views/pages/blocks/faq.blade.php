@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
<div class="faq-list page-faq">
    @foreach ($block['items'] as $item)
        <details><summary>{{ $item['q'] }}</summary><p>{{ $item['a'] }}</p></details>
    @endforeach
</div>
