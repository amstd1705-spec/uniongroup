@use('App\Support\Site')
@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['sub'])<p class="block-sub">{{ $block['sub'] }}</p>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset
<div class="rates-table-wrap">
    <table class="rates-table">
        <caption class="sr-only">{{ $block['heading'] ?? __('Information table') }}</caption>
        <thead>
            <tr>@foreach ($block['head'] as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr>
        </thead>
        <tbody>
            @foreach ($block['rows'] as $row)
                <tr>
                    @foreach ($row as $index => $cell)
                        @if ($index === 0)<th scope="row">{{ $cell }}</th>@else<td>{{ $cell }}</td>@endif
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@isset($block['note'])<p class="table-note">{{ $block['note'] }}</p>@endisset
