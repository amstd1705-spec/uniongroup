@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset

<form class="excursion-planner conference-form" data-excursion-planner data-demo-form>
    <div class="excursion-grid">
        @foreach ($block['items'] as $index => $place)
            <label class="excursion-card">
                <input type="checkbox" name="destinations[]" value="{{ $place['title'] }}" data-day="{{ $place['day'] }}" data-excursion-checkbox>
                <div class="excursion-card-body">
                    <span class="info-tag">{{ $place['day'] }} · {{ $place['duration'] }}</span>
                    <h3>{{ $place['title'] }}</h3>
                    <p>{{ $place['text'] }}</p>
                    <small class="excursion-status">{{ __('Click to add to my itinerary') }}</small>
                </div>
            </label>
        @endforeach
    </div>

    <div class="excursion-summary" data-excursion-summary>
        <h3>{{ __('My selected itinerary') }}</h3>
        <p class="excursion-empty" data-excursion-empty>{{ __('No destinations selected yet. Tick any activity or destination above that you would like to visit.') }}</p>
        <ul class="excursion-selected-list" data-excursion-list hidden></ul>
    </div>

    <div class="form-grid excursion-fields">
        <div class="form-field"><label for="excursion-name">{{ __('Your name') }}</label><input id="excursion-name" name="name" autocomplete="name" required></div>
        <div class="form-field"><label for="excursion-phone">{{ __('Phone / WhatsApp number') }}</label><input id="excursion-phone" name="phone" type="tel" autocomplete="tel" placeholder="+62 812-3456-7890" required></div>
        <div class="form-field form-field-wide"><label for="excursion-notes">{{ __('Additional travel preferences or days attending') }}</label><textarea id="excursion-notes" name="notes" rows="3" placeholder="{{ __('e.g., Staying 4 days (19–22 August), interested in cultural heritage and coastal tours.') }}"></textarea></div>
    </div>

    <p class="form-notice">{{ __('Preview only: your itinerary preference stays in this browser and is not sent or stored.') }}</p>
    <button class="button button-gold" type="submit">{{ __('Save itinerary preference preview') }} <svg class="icon"><use href="#icon-arrow"/></svg></button>
    <p class="form-feedback" aria-live="polite"></p>
</form>
