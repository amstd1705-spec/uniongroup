@php
    $type = $block['enquiry_type'];
    $isCommitteeForm = in_array($type, ['committee', 'reviewer'], true);
    $isPartnerForm = in_array($type, ['partner', 'host', 'co-host'], true);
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

<form class="conference-form" method="POST" action="{{ $formAction }}" @if ($isPartnerForm || $isCommitteeForm) enctype="multipart/form-data" @endif>
    @csrf
    <input type="hidden" name="enquiry_type" value="{{ $type }}">
    <div class="form-grid">
        @if ($type === 'committee')
            <div class="form-field form-field-wide">
                <label for="committee-title">{{ __('Academic title') }} <span class="field-hint">{{ __('e.g. Prof. Dr., Dr., Assoc. Prof.') }}</span></label>
                <input id="committee-title" name="academic_title" value="{{ old('academic_title') }}" placeholder="Prof. Dr. / Dr. / Assoc. Prof." maxlength="80">
            </div>
        @endif

        <div class="form-field"><label for="contact-first-name-{{ $type }}">{{ __('First name') }}</label><input id="contact-first-name-{{ $type }}" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required></div>
        <div class="form-field"><label for="contact-last-name-{{ $type }}">{{ __('Last name') }}</label><input id="contact-last-name-{{ $type }}" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required></div>
        <div class="form-field {{ $type === 'contact' ? 'form-field-wide' : '' }}"><label for="contact-email-{{ $type }}">{{ __('Email') }}</label><input id="contact-email-{{ $type }}" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></div>

        @if ($type === 'contact')
            <div class="form-field form-field-wide">
                <label for="contact-topic">{{ __('Topic') }}</label>
                <select id="contact-topic" name="topic" required>
                    <option value="">{{ __('Select a topic') }}</option>
                    <option {{ old('topic') === 'Abstract submission' ? 'selected' : '' }}>{{ __('Abstract submission') }}</option>
                    <option {{ old('topic') === 'Registration and payment' ? 'selected' : '' }}>{{ __('Registration and payment') }}</option>
                    <option {{ old('topic') === 'Visa and travel' ? 'selected' : '' }}>{{ __('Visa and travel') }}</option>
                    <option {{ old('topic') === 'Publication' ? 'selected' : '' }}>{{ __('Publication') }}</option>
                    <option {{ old('topic') === 'Host, co-host, sponsorship or partnership' ? 'selected' : '' }}>{{ __('Host, co-host, sponsorship or partnership') }}</option>
                    <option {{ old('topic') === 'Other' ? 'selected' : '' }}>{{ __('Other') }}</option>
                </select>
            </div>
        @elseif ($type === 'committee')
            <div class="form-field"><label for="committee-phone">{{ __('Phone / WhatsApp number') }}</label><input id="committee-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="+62 812-3456-7890" required></div>
            <div class="form-field"><label for="committee-org">{{ __('Institution or organisation') }}</label><input id="committee-org" name="organisation" value="{{ old('organisation') }}" autocomplete="organization" required></div>
            <div class="form-field">
                <label for="committee-role">{{ __('Committee role') }}</label>
                <select id="committee-role" name="committee_division" required>
                    <option value="">{{ __('Select a role') }}</option>
                    <option value="Conference Chair" {{ old('committee_division') === 'Conference Chair' ? 'selected' : '' }}>{{ __('Conference Chair') }}</option>
                    <option value="Co-Chair" {{ old('committee_division') === 'Co-Chair' ? 'selected' : '' }}>{{ __('Co-Chair') }}</option>
                    <option value="Advisory" {{ old('committee_division') === 'Advisory' ? 'selected' : '' }}>{{ __('Advisory') }}</option>
                    <option value="Steering Committee" {{ old('committee_division') === 'Steering Committee' ? 'selected' : '' }}>{{ __('Steering Committee') }}</option>
                    <option value="Organising Committee" {{ old('committee_division') === 'Organising Committee' ? 'selected' : '' }}>{{ __('Organising Committee') }}</option>
                    <option value="Scientific Committee" {{ old('committee_division') === 'Scientific Committee' ? 'selected' : '' }}>{{ __('Scientific Committee') }}</option>
                </select>
            </div>
            <div class="form-field form-field-wide">
                <label for="committee-profile-link">{{ __('Link profile') }} <span class="field-hint">{{ __('ORCID, Google Scholar, or institutional profile URL') }}</span></label>
                <input id="committee-profile-link" name="profile_link" type="url" value="{{ old('profile_link') }}" placeholder="https://orcid.org/0000-0000-0000-0000">
            </div>
            <div class="form-field form-field-wide">
                <label for="committee-photo">{{ __('Upload profile photo') }} <span class="field-hint">{{ __('JPG, PNG, or WEBP · max 2 MB') }}</span></label>
                <input id="committee-photo" class="form-file-input" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
            </div>
        @elseif ($type === 'reviewer')
            <div class="form-field"><label for="reviewer-phone">{{ __('Phone / WhatsApp number') }}</label><input id="reviewer-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="+62 812-3456-7890" required></div>
            <div class="form-field"><label for="reviewer-org">{{ __('Institution or organisation') }}</label><input id="reviewer-org" name="organisation" value="{{ old('organisation') }}" autocomplete="organization" required></div>
            <div class="form-field">
                <label for="reviewer-role">{{ __('Role') }}</label>
                <select id="reviewer-role" name="committee_division" required>
                    <option value="">{{ __('Select a role') }}</option>
                    <option value="Reviewer" {{ old('committee_division') === 'Reviewer' ? 'selected' : '' }}>{{ __('Reviewer') }}</option>
                    <option value="Session Chair" {{ old('committee_division') === 'Session Chair' ? 'selected' : '' }}>{{ __('Session Chair') }}</option>
                </select>
            </div>
            <div class="form-field">
                <label for="reviewer-track">{{ __('Primary research track') }}</label>
                <select id="reviewer-track" name="track" required>
                    <option value="">{{ __('Select a track') }}</option>
                    <option value="Track 1 · Social Sciences & Cultural Studies" {{ old('track') === 'Track 1 · Social Sciences & Cultural Studies' ? 'selected' : '' }}>{{ __('Track 1 · Social Sciences & Cultural Studies') }}</option>
                    <option value="Track 2 · Language, Linguistics & Communication" {{ old('track') === 'Track 2 · Language, Linguistics & Communication' ? 'selected' : '' }}>{{ __('Track 2 · Language, Linguistics & Communication') }}</option>
                    <option value="Track 3 · Tourism, Hospitality & Destination Management" {{ old('track') === 'Track 3 · Tourism, Hospitality & Destination Management' ? 'selected' : '' }}>{{ __('Track 3 · Tourism, Hospitality & Destination Management') }}</option>
                    <option value="Track 4 · Interdisciplinary & Emerging Perspectives" {{ old('track') === 'Track 4 · Interdisciplinary & Emerging Perspectives' ? 'selected' : '' }}>{{ __('Track 4 · Interdisciplinary & Emerging Perspectives') }}</option>
                </select>
            </div>
            <div class="form-field">
                <label for="reviewer-title">{{ __('Academic title') }} <span class="field-hint">{{ __('Optional') }}</span></label>
                <input id="reviewer-title" name="academic_title" value="{{ old('academic_title') }}" placeholder="Prof. Dr. / Dr." maxlength="80">
            </div>
            <div class="form-field form-field-wide">
                <label for="reviewer-profile-link">{{ __('Link profile') }} <span class="field-hint">{{ __('ORCID, Google Scholar, or Scopus URL') }}</span></label>
                <input id="reviewer-profile-link" name="profile_link" type="url" value="{{ old('profile_link') }}" placeholder="https://orcid.org/0000-0000-0000-0000">
            </div>
            <div class="form-field form-field-wide">
                <label for="reviewer-photo">{{ __('Upload profile photo') }} <span class="field-hint">{{ __('JPG, PNG, or WEBP · max 2 MB') }}</span></label>
                <input id="reviewer-photo" class="form-file-input" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
            </div>
        @elseif ($isPartnerForm)
            <div class="form-field"><label for="partner-phone-{{ $type }}">{{ __('Phone / WhatsApp number') }}</label><input id="partner-phone-{{ $type }}" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="+62 812-3456-7890" required></div>
            <div class="form-field"><label for="organisation-{{ $type }}">{{ __('Institution or organisation') }}</label><input id="organisation-{{ $type }}" name="organisation" value="{{ old('organisation') }}" autocomplete="organization" required></div>
            <div class="form-field">
                <label for="partner-role-{{ $type }}">{{ __('Partnership category') }}</label>
                <select id="partner-role-{{ $type }}" name="partner_role" required>
                    @php
                        $defaultPartnerRole = $block['default_partner_role'] ?? ($type === 'host' ? 'Host' : ($type === 'co-host' ? 'Co-Host' : ''));
                    @endphp
                    <option value="">{{ __('Select a category') }}</option>
                    <option value="Host" {{ old('partner_role', $defaultPartnerRole) === 'Host' ? 'selected' : '' }}>{{ __('Host') }}</option>
                    <option value="Co-Host" {{ old('partner_role', $defaultPartnerRole) === 'Co-Host' ? 'selected' : '' }}>{{ __('Co-Host') }}</option>
                    <option value="Academic Partner" {{ old('partner_role', $defaultPartnerRole) === 'Academic Partner' ? 'selected' : '' }}>{{ __('Academic Partner') }}</option>
                </select>
            </div>
            <div class="form-field form-field-wide">
                <label for="partner-logo-{{ $type }}">{{ __('Upload institution logo') }} <span class="field-hint">{{ __('JPG, PNG, WEBP or SVG · max 2 MB') }}</span></label>
                <input id="partner-logo-{{ $type }}" class="form-file-input" name="logo_file" type="file" accept="image/jpeg,image/png,image/webp,image/svg+xml">
            </div>
        @elseif ($type === 'viewer')
            <div class="form-field"><label for="viewer-phone">{{ __('Phone / WhatsApp number') }}</label><input id="viewer-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="+62 812-3456-7890" required></div>
            <div class="form-field"><label for="viewer-org">{{ __('Institution or organisation') }}</label><input id="viewer-org" name="organisation" value="{{ old('organisation') }}" autocomplete="organization" required></div>
            <div class="form-field">
                <label for="viewer-mode">{{ __('Preferred attendance format') }}</label>
                <select id="viewer-mode" name="viewer_mode" required>
                    <option value="">{{ __('Select a format') }}</option>
                    <option value="Live online viewer" {{ old('viewer_mode') === 'Live online viewer' ? 'selected' : '' }}>{{ __('Live online viewer') }}</option>
                    <option value="In-person viewer in Bali" {{ old('viewer_mode') === 'In-person viewer in Bali' ? 'selected' : '' }}>{{ __('In-person viewer in Bali') }}</option>
                </select>
            </div>
        @else
            <div class="form-field"><label for="phone-{{ $type }}">{{ __('Phone / WhatsApp number') }}</label><input id="phone-{{ $type }}" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="+62 812-3456-7890"></div>
            <div class="form-field form-field-wide"><label for="organisation-{{ $type }}">{{ __('Institution or organisation') }}</label><input id="organisation-{{ $type }}" name="organisation" value="{{ old('organisation') }}" autocomplete="organization" required></div>
        @endif

        <div class="form-field form-field-wide">
            <label for="interest-{{ $type }}">
                @if ($type === 'contact')
                    {{ __('Message') }}
                @elseif ($type === 'committee')
                    {{ __('Write profile') }}
                @elseif ($type === 'reviewer')
                    {{ __('Write profile') }}
                @elseif ($type === 'viewer')
                    {{ __('Topics or sessions of interest') }}
                @else
                    {{ __('How would you like to collaborate?') }}
                @endif
            </label>
            <textarea id="interest-{{ $type }}" name="interest" rows="5" minlength="15" required>{{ old('interest') }}</textarea>
        </div>
    </div>

    @if ($type === 'committee')
        <p class="form-notice">{{ __('Your committee application is recorded in the ICSoLT for review and public listing.') }}</p>
    @elseif ($type === 'reviewer')
        <p class="form-notice">{{ __('Your reviewer application is recorded in the ICSoLT for review and public listing.') }}</p>
    @else
        <p class="form-notice">{{ __('Your submission is recorded in the ICSoLT database and will be reviewed by our team.') }}</p>
    @endif

    <button class="button button-navy" type="submit">
        @if ($type === 'contact')
            {{ __('Send message') }}
        @elseif ($type === 'committee')
            {{ __('Submit committee registration') }}
        @elseif ($type === 'reviewer')
            {{ __('Submit reviewer registration') }}
        @elseif ($type === 'viewer')
            {{ __('Submit viewer registration') }}
        @elseif ($isPartnerForm)
            {{ __('Submit partner registration') }}
        @else
            {{ __('Submit enquiry') }}
        @endif
        <svg class="icon"><use href="#icon-arrow"/></svg>
    </button>
</form>
