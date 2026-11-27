@use('App\Support\Site')
<ul class="section-nav-list">
    @foreach ($nodes as $node)
        @if (! empty($node['children']))
            <li class="section-nav-group">
                <details @if (Site::contains($node, $current)) open @endif>
                    <summary>{{ $node['label'] }}</summary>
                    @include('pages.partials.nav-tree', ['nodes' => $node['children'], 'current' => $current])
                </details>
            </li>
        @else
            @php($isCurrent = trim($node['path'], '/') === trim($current, '/'))
            <li>
                <a href="{{ Site::href($node['path']) }}" @if ($isCurrent) aria-current="page" class="is-current" @endif>{{ $node['label'] }}</a>
            </li>
        @endif
    @endforeach
</ul>
