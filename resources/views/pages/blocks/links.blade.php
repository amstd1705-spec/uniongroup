@use('App\Support\Site')
@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
<div class="related-link-row">
    @foreach ($block['items'] as $item)
        @php($isExternal = str_starts_with($item['href'], 'http'))
        <a href="{{ Site::href($item['href']) }}" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif>{{ $item['label'] }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
    @endforeach
</div>
