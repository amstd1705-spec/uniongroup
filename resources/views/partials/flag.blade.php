@switch($code)
    @case('id')
        <svg class="lang-flag-svg" viewBox="0 0 24 16" aria-hidden="true"><rect width="24" height="8" fill="#CE1126"/><rect y="8" width="24" height="8" fill="#FFFFFF"/></svg>
        @break
    @case('en')
        <svg class="lang-flag-svg" viewBox="0 0 24 16" overflow="hidden" aria-hidden="true"><rect width="24" height="16" fill="#012169"/><path d="M0 0 24 16M24 0 0 16" stroke="#FFFFFF" stroke-width="3.2"/><path d="M0 0 24 16M24 0 0 16" stroke="#C8102E" stroke-width="1.6"/><path d="M12 0v16M0 8h24" stroke="#FFFFFF" stroke-width="5"/><path d="M12 0v16M0 8h24" stroke="#C8102E" stroke-width="3"/></svg>
        @break
    @case('zh')
        <svg class="lang-flag-svg" viewBox="0 0 24 16" aria-hidden="true"><rect width="24" height="16" fill="#DE2910"/><polygon points="5,2.2 5.6,4.1 7.6,4.1 6,5.2 6.6,7.1 5,5.9 3.4,7.1 4,5.2 2.4,4.1 4.4,4.1" fill="#FFDE00"/><circle cx="9.2" cy="2.3" r=".6" fill="#FFDE00"/><circle cx="10.4" cy="3.8" r=".6" fill="#FFDE00"/><circle cx="10.4" cy="5.7" r=".6" fill="#FFDE00"/><circle cx="9.2" cy="7.2" r=".6" fill="#FFDE00"/></svg>
        @break
    @case('ja')
        <svg class="lang-flag-svg" viewBox="0 0 24 16" aria-hidden="true"><rect width="24" height="16" fill="#FFFFFF"/><circle cx="12" cy="8" r="4.5" fill="#BC002D"/></svg>
        @break
    @case('ko')
        <svg class="lang-flag-svg" viewBox="0 0 24 16" aria-hidden="true"><rect width="24" height="16" fill="#FFFFFF"/><path d="M12 4.4a3.6 3.6 0 0 1 0 7.2 1.8 1.8 0 0 1 0-3.6 1.8 1.8 0 0 0 0-3.6Z" fill="#0047A0"/><path d="M12 4.4a3.6 3.6 0 0 0 0 7.2 1.8 1.8 0 0 0 0-3.6 1.8 1.8 0 0 1 0-3.6Z" fill="#CD2E3A"/><path d="M4.3 4.6 6.7 2.4M5.1 5.4 7.5 3.2M16.5 3.2l2.4 2.2M17.3 2.4l2.4 2.2M4.3 11.4l2.4 2.2M5.1 10.6l2.4 2.2M16.5 12.8l2.4-2.2M17.3 13.6l2.4-2.2" stroke="#111827" stroke-width="1"/></svg>
        @break
    @case('ar')
        <svg class="lang-flag-svg" viewBox="0 0 24 16" aria-hidden="true"><rect width="24" height="16" fill="#006C35"/><path d="M6.5 6.4h11M7.5 8.5c2 0 3.2-.9 4.5-.9s2.5.9 4.5.9M6.5 11.2h10l1.2-1" stroke="#FFFFFF" stroke-width="1.2" stroke-linecap="round" fill="none"/></svg>
        @break
    @case('fr')
        <svg class="lang-flag-svg" viewBox="0 0 24 16" aria-hidden="true"><rect width="8" height="16" fill="#002395"/><rect x="8" width="8" height="16" fill="#FFFFFF"/><rect x="16" width="8" height="16" fill="#ED2939"/></svg>
        @break
    @case('es')
        <svg class="lang-flag-svg" viewBox="0 0 24 16" aria-hidden="true"><rect width="24" height="4" fill="#AA151B"/><rect y="4" width="24" height="8" fill="#F1BF00"/><rect y="12" width="24" height="4" fill="#AA151B"/><rect x="5.5" y="6" width="2.6" height="4" rx=".6" fill="#AA151B"/></svg>
        @break
    @case('de')
        <svg class="lang-flag-svg" viewBox="0 0 24 16" aria-hidden="true"><rect width="24" height="5.33" fill="#111111"/><rect y="5.33" width="24" height="5.34" fill="#DD0000"/><rect y="10.67" width="24" height="5.33" fill="#FFCE00"/></svg>
        @break
@endswitch
