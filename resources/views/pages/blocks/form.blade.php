@php($type = $block['enquiry_type'])
<h2 @isset($block['id']) id="{{ $block['id'] }}" @endisset>{{ $block['heading'] }}</h2>
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset
<form class="conference-form" data-demo-form>
    <input type="hidden" name="enquiry_type" value="{{ $type }}">
    <div class="form-grid">
        <div class="form-field"><label for="contact-name-{{ $type }}">{{ __('Your name') }}</label><input id="contact-name-{{ $type }}" name="name" autocomplete="name" required></div>
        <div class="form-field"><label for="contact-email-{{ $type }}">{{ __('Email') }}</label><input id="contact-email-{{ $type }}" name="email" type="email" autocomplete="email" required></div>
        @if ($type === 'contact')
            <div class="form-field form-field-wide">
                <label for="contact-topic">{{ __('Topic') }}</label>
                <select id="contact-topic" name="topic" required>
                    <option value="">{{ __('Select a topic') }}</option>
                    <option>{{ __('Abstract submission') }}</option>
                    <option>{{ __('Registration and payment') }}</option>
                    <option>{{ __('Visa and travel') }}</option>
                    <option>{{ __('Publication') }}</option>
                    <option>{{ __('Co-hosting, sponsorship or partnership') }}</option>
                    <option>{{ __('Other') }}</option>
                </select>
            </div>
        @elseif ($type === 'reviewer')
            <div class="form-field"><label for="reviewer-phone">{{ __('Phone / WhatsApp number') }}</label><input id="reviewer-phone" name="phone" type="tel" autocomplete="tel" placeholder="+62 812-3456-7890" required></div>
            <div class="form-field"><label for="reviewer-org">{{ __('Institution or organisation') }}</label><input id="reviewer-org" name="organisation" autocomplete="organization" required></div>
            <div class="form-field form-field-wide">
                <label for="reviewer-track">{{ __('Primary research track') }}</label>
                <select id="reviewer-track" name="track" required>
                    <option value="">{{ __('Select a track') }}</option>
                    <option>{{ __('Track 1 · Social Sciences & Cultural Studies') }}</option>
                    <option>{{ __('Track 2 · Language, Linguistics & Communication') }}</option>
                    <option>{{ __('Track 3 · Tourism, Hospitality & Destination Management') }}</option>
                    <option>{{ __('Track 4 · Interdisciplinary & Emerging Perspectives') }}</option>
                </select>
            </div>
        @elseif ($type === 'speaker')
            <div class="form-field"><label for="speaker-phone">{{ __('Phone / WhatsApp number') }}</label><input id="speaker-phone" name="phone" type="tel" autocomplete="tel" placeholder="+62 812-3456-7890" required></div>
            <div class="form-field"><label for="speaker-org">{{ __('Institution or organisation') }}</label><input id="speaker-org" name="organisation" autocomplete="organization" required></div>
            <div class="form-field form-field-wide">
                <label for="speaker-role">{{ __('Speaker category') }}</label>
                <select id="speaker-role" name="speaker_role" required>
                    <option value="">{{ __('Select a category') }}</option>
                    <option>{{ __('Keynote / Plenary speaker') }}</option>
                    <option>{{ __('Invited panel speaker') }}</option>
                    <option>{{ __('Workshop or clinic facilitator') }}</option>
                    <option>{{ __('Industry / Community speaker') }}</option>
                </select>
            </div>
            <div class="form-field form-field-wide"><label for="speaker-title">{{ __('Proposed talk title') }}</label><input id="speaker-title" name="talk_title" maxlength="200" required></div>
        @else
            <div class="form-field form-field-wide"><label for="organisation-{{ $type }}">{{ __('Institution or organisation') }}</label><input id="organisation-{{ $type }}" name="organisation" autocomplete="organization" required></div>
        @endif
        <div class="form-field form-field-wide">
            <label for="interest-{{ $type }}">
                @if ($type === 'contact')
                    {{ __('Message') }}
                @elseif ($type === 'reviewer')
                    {{ __('Areas of expertise & reviewing experience') }}
                @elseif ($type === 'speaker')
                    {{ __('Talk summary & short speaker biography') }}
                @else
                    {{ __('How would you like to contribute?') }}
                @endif
            </label>
            <textarea id="interest-{{ $type }}" name="interest" rows="5" minlength="20" required></textarea>
        </div>
    </div>
    <p class="form-notice">{{ __('Preview only: this form does not transmit or retain your information. A confirmed secretariat contact and a secure enquiry process must be configured before collecting responses.') }}</p>
    <button class="button button-navy" type="submit">
        @if ($type === 'contact')
            {{ __('Preview message') }}
        @elseif ($type === 'reviewer')
            {{ __('Submit reviewer application preview') }}
        @elseif ($type === 'speaker')
            {{ __('Submit speaker application preview') }}
        @else
            {{ __('Preview enquiry') }}
        @endif
        <svg class="icon"><use href="#icon-arrow"/></svg>
    </button>
    <p class="form-feedback" aria-live="polite"></p>
</form>
