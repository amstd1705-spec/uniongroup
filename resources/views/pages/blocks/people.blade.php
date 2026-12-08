@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset

@php($isSlider = ! empty($block['slider']))
@if ($isSlider)
    <div class="people-slider" data-slider>
        <div class="slider-controls">
            <button type="button" class="slider-btn" data-slider-prev aria-label="{{ __('Previous') }}">
                <svg class="icon" viewBox="0 0 24 24"><path d="M19 12H5M11 19l-7-7 7-7"/></svg>
            </button>
            <button type="button" class="slider-btn" data-slider-next aria-label="{{ __('Next') }}">
                <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            </button>
        </div>
        <div class="people-slider-track" data-slider-track>
@endif

<div class="{{ $isSlider ? 'people-slider-inner' : 'people-grid' }}">
    @foreach ($block['items'] as $person)
        <article class="person-card {{ $isSlider ? 'slider-card' : '' }}">
            <div class="person-avatar" aria-hidden="{{ empty($person['photo']) ? 'true' : 'false' }}">
                @if (! empty($person['photo']))
                    <img class="person-photo" src="{{ asset($person['photo']) }}" alt="{{ $person['name'] }}" loading="lazy">
                @else
                    <svg class="icon"><use href="#icon-users"/></svg>
                @endif
            </div>
            <span class="person-role">{{ $person['role'] }}</span>
            <h3>{{ $person['name'] }}</h3>
            <p class="person-affiliation">{{ $person['affiliation'] }}</p>
            @isset($person['talk'])<p class="person-talk">{{ $person['talk'] }}</p>@endisset
            @isset($person['read_more'])
                <details class="card-read-more">
                    <summary>{{ __('Read more') }}</summary>
                    <p>{{ $person['read_more'] }}</p>
                </details>
            @endisset
            @if (! empty($person['schedule']))
                <div class="speaker-schedule-foot">
                    <span class="speaker-schedule-time"><svg class="icon"><use href="#icon-calendar"/></svg> {{ $person['schedule'] }}</span>
                    @if (! empty($person['room']))
                        <span class="speaker-schedule-room">{{ $person['room'] }}</span>
                    @endif
                </div>
            @endif
        </article>
    @endforeach
</div>

@if ($isSlider)
        </div>
    </div>
@endif
