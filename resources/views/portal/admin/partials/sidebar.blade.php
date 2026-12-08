@php
    $activeTab = $activeTab ?? 'ringkasan';
    $needReviewAction = ($stats['awaiting_assign'] ?? 0) + ($stats['awaiting_approval'] ?? 0);
    $pendingInv = $stats['pending_invoices'] ?? 0;
@endphp

<p class="ed-nav-group">Utama</p>
<a class="ed-nav-item {{ $activeTab === 'ringkasan' ? 'is-active' : '' }}" href="{{ route('portal.admin') }}" title="Ringkasan">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        <span class="ed-nav-label">Ringkasan</span>
    </span>
</a>
<a class="ed-nav-item {{ $activeTab === 'abstrak' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'abstrak']) }}" title="Abstrak & Peserta ({{ $needReviewAction }} perlu aksi)">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
        <span class="ed-nav-label">Abstrak &amp; Peserta</span>
    </span>
    @if ($needReviewAction > 0)
        <span class="ed-nav-count">{{ $needReviewAction }}</span>
    @endif
</a>
<a class="ed-nav-item {{ $activeTab === 'jadwal' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'jadwal']) }}" title="Ruangan & Jadwal ({{ $stats['scheduled_total'] ?? 0 }} slot)">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
        <span class="ed-nav-label">Ruangan &amp; Jadwal</span>
    </span>
    @if (($stats['scheduled_total'] ?? 0) > 0)
        <span class="ed-nav-count">{{ $stats['scheduled_total'] }}</span>
    @endif
</a>
<a class="ed-nav-item {{ $activeTab === 'reviewer' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'reviewer']) }}" title="Approve Reviewer ({{ $stats['reviewer_pending'] ?? 0 }} baru)">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        <span class="ed-nav-label">Approve Reviewer</span>
    </span>
    @if (($stats['reviewer_pending'] ?? 0) > 0)
        <span class="ed-nav-count">{{ $stats['reviewer_pending'] }}</span>
    @endif
</a>
<a class="ed-nav-item {{ $activeTab === 'komite' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'komite']) }}" title="Komite ({{ $stats['committee_pending'] ?? 0 }} baru)">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2Z"/></svg>
        <span class="ed-nav-label">Komite</span>
    </span>
    @if (($stats['committee_pending'] ?? 0) > 0)
        <span class="ed-nav-count">{{ $stats['committee_pending'] }}</span>
    @endif
</a>
<a class="ed-nav-item {{ $activeTab === 'partner' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'partner']) }}" title="Host & Partner ({{ $stats['partners_total'] ?? 0 }})">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
        <span class="ed-nav-label">Host &amp; Partner</span>
    </span>
    <span class="ed-nav-count">{{ $stats['partners_total'] ?? 0 }}</span>
</a>
<a class="ed-nav-item {{ $activeTab === 'publikasi' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'publikasi']) }}" title="Journals & Proceeding">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        <span class="ed-nav-label">Journals &amp; Proceeding</span>
    </span>
    <span class="ed-nav-count">{{ ($stats['journals_total'] ?? 0) + ($stats['proceedings_total'] ?? 0) }}</span>
</a>
<a class="ed-nav-item {{ $activeTab === 'news' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'news']) }}" title="News & Gallery">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
        <span class="ed-nav-label">News &amp; Gallery</span>
    </span>
</a>
<a class="ed-nav-item {{ $activeTab === 'pesan' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'pesan']) }}" title="Pesan & Permintaan Publik ({{ $stats['enquiries_new'] ?? 0 }} baru)">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span class="ed-nav-label">Pesan & Permintaan</span>
    </span>
    @if (($stats['enquiries_new'] ?? 0) > 0)
        <span class="ed-nav-count">{{ $stats['enquiries_new'] }}</span>
    @endif
</a>
<a class="ed-nav-item {{ $activeTab === 'keuangan' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'keuangan']) }}" title="Keuangan ({{ $pendingInv }} menunggu)">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
        <span class="ed-nav-label">Keuangan</span>
    </span>
    @if ($pendingInv > 0)
        <span class="ed-nav-count">{{ $pendingInv }}</span>
    @endif
</a>
<a class="ed-nav-item {{ $activeTab === 'pengguna' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'pengguna']) }}" title="Pengguna & Peran">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <span class="ed-nav-label">Pengguna & Peran</span>
    </span>
</a>

<p class="ed-nav-group">Pengaturan Website</p>
<a class="ed-nav-item {{ $activeTab === 'pengaturan' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'pengaturan']) }}" title="Informasi Website">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>
        <span class="ed-nav-label">Informasi Website</span>
    </span>
</a>
<a class="ed-nav-item {{ $activeTab === 'navbar' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'navbar']) }}" title="Menu Navbar">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        <span class="ed-nav-label">Menu Navbar</span>
    </span>
</a>
<a class="ed-nav-item {{ $activeTab === 'halaman' ? 'is-active' : '' }}" href="{{ route('portal.admin', ['tab' => 'halaman']) }}" title="Halaman Website (37)">
    <span class="ed-nav-item-main">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
        <span class="ed-nav-label">Halaman Website</span>
    </span>
    <span class="ed-nav-count">{{ $stats['pages_total'] ?? 37 }}</span>
</a>
