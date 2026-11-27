@use('App\Support\Site')
@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
<div class="related-link-row">
    @foreach ($block['items'] as $item)
        <a href="{{ Site::href($item['href']) }}">{{ $item['label'] }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
    @endforeach
</div>
