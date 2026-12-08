@php
    $type = $block['enquiry_type'];
    $isCommitteeForm = in_array($type, ['committee', 'reviewer'], true);
    $formAction = $isCommitteeForm ? route('committee.apply') : route('enquiry.submit');
@endphp
<h2 @isset($block['id']) id="{{ $block['id'] }}" @endisset>{{ $block['heading'] }}</h2>
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset

@if (session('public_success'))
    <div class="page-notice" role="status" style="border-left-color: #157347; background: #EDF7F1; color: #0F5132;">
        {{ session('public_success') }}
    </div>
@endif

@if ($errors->any())
    <div class="page-notice is-important" role="alert">
        {{ $errors->first() }}
    </div>
@endif

<form class="conference-form" method="POST" action="{{ $formAction }}">
    @csrf
    <input type="hidden" name="enquiry_type" value="{{ $type }}">
    <div class="form-grid">
        <div class="form-field"><label for="contact-first-name-{{ $type }}">{{ __('First name') }}</label><input id="contact-first-name-{{ $type }}" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required></div>
        <div class="form-field"><label for="contact-last-name-{{ $type }}">{{ __('Last name') }}</label><input id="contact-last-name-{{ $type }}" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required></div>
        <div class="form-field {{ $type === 'contact' ? 'form-field-wide' : '' }}"><label for="contact-email-{{ $type }}">{{ __('Email') }}</label><input id="contact-email-{{ $type }}" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></div>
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
        @elseif ($type === 'committee')
            <div class="form-field"><label for="committee-phone">{{ __('Phone / WhatsApp number') }}</label><input id="committee-phone" name="phone" type="tel" autocomplete="tel" placeholder="+62 812-3456-7890" required></div>
            <div class="form-field"><label for="committee-org">{{ __('Institution or organisation') }}</label><input id="committee-org" name="organisation" autocomplete="organization" required></div>
            <div class="form-field form-field-wide">
                <label for="committee-division">{{ __('Preferred committee division') }}</label>
                <select id="committee-division" name="committee_division" required>
                    <option value="">{{ __('Select a division') }}</option>
                    <option value="Organising Committee (Operations & Hospitality)">{{ __('Organising Committee (Operations & Hospitality)') }}</option>
                    <option value="Advisory / Steering Contributor">{{ __('Advisory / Steering Contributor') }}</option>
                </select>
            </div>
        @elseif ($type === 'reviewer')
            <div class="form-field"><label for="reviewer-phone">{{ __('Phone / WhatsApp number') }}</label><input id="reviewer-phone" name="phone" type="tel" autocomplete="tel" placeholder="+62 812-3456-7890" required></div>
            <div class="form-field"><label for="reviewer-org">{{ __('Institution or organisation') }}</label><input id="reviewer-org" name="organisation" autocomplete="organization" required></div>
            <div class="form-field">
                <label for="reviewer-division">{{ __('Preferred committee division') }}</label>
                <select id="reviewer-division" name="committee_division" required>
                    <option value="">{{ __('Select a division') }}</option>
                    <option value="Scientific Committee / Peer Reviewer">{{ __('Scientific Committee / Peer Reviewer') }}</option>
                    <option value="Session Chair / Moderator">{{ __('Session Chair / Moderator') }}</option>
                </select>
            </div>
            <div class="form-field">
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
                @elseif ($type === 'committee')
                    {{ __('Relevant experience & how you would like to contribute') }}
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
    @if ($type === 'committee')
        <p class="form-notice">{{ __('Your committee application is recorded in the ICSoLT Super Admin committee roster for review and public listing (no portal login account is created).') }}</p>
    @elseif ($type === 'reviewer')
        <p class="form-notice">{{ __('Your reviewer application is submitted directly to the ICSoLT Super Admin. Once approved, a Reviewer Portal login account will be activated automatically.') }}</p>
    @else
        <p class="form-notice">{{ __('Your submission is sent directly to the ICSoLT secretariat database and will be reviewed by our Super Admin team.') }}</p>
    @endif
    <button class="button button-navy" type="submit">
        @if ($type === 'contact')
            {{ __('Send message') }}
        @elseif ($type === 'committee')
            {{ __('Submit committee application') }}
        @elseif ($type === 'reviewer')
            {{ __('Submit reviewer application') }}
        @elseif ($type === 'speaker')
            {{ __('Submit speaker proposal') }}
        @else
            {{ __('Submit enquiry') }}
        @endif
        <svg class="icon"><use href="#icon-arrow"/></svg>
    </button>
</form>
