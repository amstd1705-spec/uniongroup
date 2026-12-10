@use('App\Support\Site')
@php
    $current = trim(request()->path(), '/');
    $hasChildren = ! empty($item['children']);
    $isActive = $hasChildren ? Site::contains($item, $current) : (($item['path'] ?? null) === '/' ? request()->routeIs('home') : (! empty($item['path']) && trim($item['path'], '/') === $current));
@endphp
@if ($hasChildren)
    <li class="nav-item has-sub {{ $level > 0 ? 'is-nested' : '' }} {{ $isActive ? 'is-active' : '' }}">
        <button class="nav-trigger" type="button" data-menu-key="{{ $item['menu_key'] ?? '' }}" aria-expanded="false" aria-haspopup="true">
            <span>{{ $item['label'] }}</span><svg class="chevron" aria-hidden="true" viewBox="0 0 12 12"><path d="m3 4.5 3 3 3-3"/></svg>
        </button>
        <ul class="submenu {{ $level > 0 ? 'submenu-nested' : '' }}">
            @foreach ($item['children'] as $child)
                @include('partials.nav-item', ['item' => $child, 'level' => $level + 1])
            @endforeach
        </ul>
    </li>
@else
    <li class="nav-item {{ $isActive ? 'is-active' : '' }}">
        <a href="{{ Site::href($item['path']) }}" @if ($isActive) aria-current="page" @endif>{{ $item['label'] }}</a>
    </li>
@endif
