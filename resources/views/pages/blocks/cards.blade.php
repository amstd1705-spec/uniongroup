@use('App\Support\Site')
@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset
<div class="info-grid info-grid-{{ $block['cols'] ?? 2 }}">
    @foreach ($block['items'] as $item)
        <article class="info-card">
            @isset($item['tag'])<span class="info-tag">{{ $item['tag'] }}</span>@endisset
            <h3>{{ $item['title'] }}</h3>
            <p>{{ $item['text'] }}</p>

            @isset($item['members'])
                <div class="division-members">
                    @foreach ($item['members'] as $member)
                        <div class="division-member">
                            <img class="division-member-photo" src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" loading="lazy">
                            <div>
                                <strong>{{ $member['name'] }}</strong>
                                <span>{{ $member['role'] }}</span>
                                <small>{{ $member['affiliation'] }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endisset

            @isset($item['read_more'])
                <details class="card-read-more">
                    <summary>{{ __('Read more') }}</summary>
                    @if (is_array($item['read_more']))
                        <ul class="card-read-more-list">
                            @foreach ($item['read_more'] as $extra)
                                <li>{{ $extra }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p>{{ $item['read_more'] }}</p>
                    @endif
                </details>
            @endisset

            @isset($item['links'])
                <div class="card-links">
                    @foreach ($item['links'] as $link)
                        @php($isExternal = str_starts_with($link['href'], 'http'))
                        <a class="text-link" href="{{ Site::href($link['href']) }}" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif>
                            {{ $link['label'] }} <svg class="icon"><use href="#icon-arrow"/></svg>
                        </a>
                    @endforeach
                </div>
            @endisset

            @isset($item['href'])
                @php($isExternal = str_starts_with($item['href'], 'http'))
                <a class="text-link card-cta-link" href="{{ Site::href($item['href']) }}" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif>
                    {{ $item['cta'] ?? __('Learn more') }} <svg class="icon"><use href="#icon-arrow"/></svg>
                </a>
            @endisset
        </article>
    @endforeach
</div>
