@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@foreach ($block['paragraphs'] as $paragraph)
    <p>{{ $paragraph }}</p>
@endforeach
@isset($block['read_more'])
    <details class="prose-read-more">
        <summary>{{ __('Read more') }}</summary>
        @foreach ((array) $block['read_more'] as $extraParagraph)
            <p>{{ $extraParagraph }}</p>
        @endforeach
    </details>
@endisset
