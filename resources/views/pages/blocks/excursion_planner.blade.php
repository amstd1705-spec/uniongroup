@isset($block['heading'])<h2>{{ $block['heading'] }}</h2>@endisset
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset

@if (session('excursion_success'))
    <div class="page-notice" role="status" style="border-left-color: #157347; background: #EDF7F1; color: #0F5132; margin-bottom: 16px;">
        {{ session('excursion_success') }}
    </div>
@endif
@if ($errors->any())
    <div class="page-notice is-important" role="alert" style="margin-bottom: 16px;">
        {{ $errors->first() }}
    </div>
@endif

<form class="excursion-planner conference-form" data-excursion-planner method="POST" action="{{ route('enquiry.submit') }}">
    @csrf
    <input type="hidden" name="enquiry_type" value="excursion">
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
        <div class="form-field"><label for="excursion-first-name">{{ __('First name') }}</label><input id="excursion-first-name" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required></div>
        <div class="form-field"><label for="excursion-last-name">{{ __('Last name') }}</label><input id="excursion-last-name" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required></div>
        <div class="form-field form-field-wide"><label for="excursion-phone">{{ __('Phone / WhatsApp number') }}</label><input id="excursion-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="+62 812-3456-7890" required></div>
        <div class="form-field form-field-wide"><label for="excursion-notes">{{ __('Additional travel preferences or days attending') }}</label><textarea id="excursion-notes" name="notes" rows="3" placeholder="{{ __('e.g., Staying 4 days (19–22 August), interested in cultural heritage and coastal tours.') }}">{{ old('notes') }}</textarea></div>
    </div>

    <p class="form-notice">{{ __('Your excursion itinerary preference is saved directly to the ICSoLT organising committee database.') }}</p>
    <button class="button button-gold" type="submit">{{ __('Save itinerary preference') }} <svg class="icon"><use href="#icon-arrow"/></svg></button>
</form>
