@php($type = $block['enquiry_type'])
<h2>{{ $block['heading'] }}</h2>
@isset($block['intro'])<p class="block-intro">{{ $block['intro'] }}</p>@endisset
<form class="conference-form" data-demo-form>
    <input type="hidden" name="enquiry_type" value="{{ $type }}">
    <div class="form-grid">
        <div class="form-field"><label for="contact-name">Your name</label><input id="contact-name" name="name" autocomplete="name" required></div>
        <div class="form-field"><label for="contact-email">Email</label><input id="contact-email" name="email" type="email" autocomplete="email" required></div>
        @if ($type === 'contact')
            <div class="form-field form-field-wide">
                <label for="contact-topic">Topic</label>
                <select id="contact-topic" name="topic" required>
                    <option value="">Select a topic</option>
                    <option>Abstract submission</option>
                    <option>Registration and payment</option>
                    <option>Visa and travel</option>
                    <option>Publication</option>
                    <option>Co-hosting, sponsorship or partnership</option>
                    <option>Other</option>
                </select>
            </div>
        @else
            <div class="form-field form-field-wide"><label for="organisation">Institution or organisation</label><input id="organisation" name="organisation" autocomplete="organization" required></div>
        @endif
        <div class="form-field form-field-wide"><label for="interest">{{ $type === 'contact' ? 'Message' : 'How would you like to contribute?' }}</label><textarea id="interest" name="interest" rows="5" minlength="20" required></textarea></div>
    </div>
    <p class="form-notice">Preview only: this form does not transmit or retain your information. A confirmed secretariat contact and a secure enquiry process must be configured before collecting responses.</p>
    <button class="button button-navy" type="submit">{{ $type === 'contact' ? 'Preview message' : 'Preview enquiry' }} <svg class="icon"><use href="#icon-arrow"/></svg></button>
    <p class="form-feedback" aria-live="polite"></p>
</form>
