@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@foreach ($block['paragraphs'] as $paragraph)
    <p>{{ $paragraph }}</p>
@endforeach
