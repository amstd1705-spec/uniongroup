@use('App\Support\Site')
<div class="news-list">
    @foreach ($block['items'] as $item)
        <article class="news-item">
            <div class="news-meta">
                <time datetime="{{ $item['date'] }}">{{ \Carbon\Carbon::parse($item['date'])->locale(app()->getLocale())->translatedFormat('j F Y') }}</time>
                <span class="info-tag">{{ $item['tag'] }}</span>
            </div>
            <h2>{{ $item['title'] }}</h2>
            <p>{{ $item['summary'] }}</p>
            <details class="news-more"><summary>{{ __('Read more') }}</summary><p>{{ $item['body'] }}</p></details>
            @isset($item['href'])
                <a class="text-link" href="{{ Site::href($item['href']) }}">{{ $item['cta'] ?? __('Learn more') }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
            @endisset
        </article>
    @endforeach
</div>
