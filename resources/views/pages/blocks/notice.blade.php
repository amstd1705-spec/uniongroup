<div class="page-notice {{ ($block['tone'] ?? '') === 'important' ? 'is-important' : '' }}" role="note">
    <svg class="icon" aria-hidden="true"><use href="#icon-info"/></svg>
    <p>{{ $block['text'] }}</p>
</div>
