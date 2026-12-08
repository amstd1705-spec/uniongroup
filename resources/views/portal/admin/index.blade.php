@extends('layouts.portal')

@php
    $titles = [
        'ringkasan' => ['Ruang Super Admin', 'Ringkasan abstrak, jadwal, keuangan & website.'],
        'abstrak' => ['Abstrak & Peserta', 'Tugaskan reviewer, ACC naskah & atur Show/Hide.'],
        'jadwal' => ['Ruangan & Jadwal', 'Kelola ruangan paralel & slot presentasi.'],
        'reviewer' => ['Approve Reviewer', 'Setujui pendaftar Reviewer & atur Show/Hide.'],
        'komite' => ['Komite Konferensi', 'Kelola anggota komite (data saja) & Show/Hide.'],
        'partner' => ['Host & Partner', 'Kelola Host, Co-Host & Academic Partner.'],
        'publikasi' => ['Journals & Proceeding', 'Kelola katalog & persetujuan Journals dan Proceeding.'],
        'news' => ['News & Gallery', 'Kelola foto galeri, caption & berita /news.'],
        'pesan' => ['Pesan & Permintaan', 'Pesan kontak, sponsor, partner & rencana wisata.'],
        'keuangan' => ['Keuangan', 'Verifikasi pembayaran peserta & ekspor Excel.'],
        'pengguna' => ['Pengguna & Peran', 'Kelola akun Admin, Keuangan, Reviewer & Peserta.'],
        'pengaturan' => ['Informasi Website', 'Tanggal, venue, kontak, tarif & rekening.'],
        'navbar' => ['Menu Navbar', 'Atur teks, tautan, urutan & status aktif navbar.'],
        'halaman' => ['Halaman Website', 'Edit judul, deskripsi & konten halaman publik.'],
    ];
    [$activeTitle, $activeSub] = $titles[$tab] ?? $titles['ringkasan'];

    $absTone = fn (string $status): string => match ($status) {
        \App\Models\AbstractSubmission::STATUS_ACCEPTED => 'is-ok',
        \App\Models\AbstractSubmission::STATUS_REVIEWED => 'is-info',
        \App\Models\AbstractSubmission::STATUS_UNDER_REVIEW,
        \App\Models\AbstractSubmission::STATUS_SUBMITTED,
        \App\Models\AbstractSubmission::STATUS_REVISION_REQUIRED => 'is-warn',
        \App\Models\AbstractSubmission::STATUS_REJECTED => 'is-err',
        default => '',
    };
@endphp

@section('title', $activeTitle . ' · Super Admin · ' . \App\Models\SiteSetting::getValue('site_short_name', 'ICSoLT 2027'))
@section('role_workspace', 'Super Admin')
@section('page_title', $activeTitle)
@section('page_subtitle', $activeSub)

@section('sidebar_nav')
    @include('portal.admin.partials.sidebar', ['activeTab' => $tab, 'stats' => $stats])
@endsection

@section('topbar_actions')
@endsection

@section('content')
    <div style="display: flex; justify-content: flex-end; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 14px;">
        @if ($tab === 'abstrak')
            <a href="{{ route('admin.exports.abstracts.pdf', ['scope' => 'accepted']) }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Buku Abstrak (PDF)</a>
            <a href="{{ route('admin.exports.abstracts.excel', ['scope' => 'all']) }}" class="ed-btn ed-btn-ghost ed-btn-sm">Excel (.xlsx)</a>
            <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-toggle-box="admin-new-abstract">+ Tambah Abstrak</button>
        @elseif ($tab === 'jadwal')
            <a href="{{ route('admin.exports.schedules.pdf') }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Buku Program (PDF)</a>
            <a href="{{ route('admin.exports.schedules.excel') }}" class="ed-btn ed-btn-ghost ed-btn-sm">Excel (.xlsx)</a>
            <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-toggle-box="admin-auto-schedule">Auto-Jadwalkan Slot</button>
        @elseif ($tab === 'reviewer')
            <a href="{{ url('/conference/committee') }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Halaman Committee ↗</a>
            <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-toggle-box="admin-new-committee">+ Tambah Reviewer</button>
        @elseif ($tab === 'komite')
            <a href="{{ url('/conference/committee') }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Halaman Committee ↗</a>
            <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-toggle-box="admin-new-committee">+ Tambah Komite</button>
        @elseif ($tab === 'partner')
            <a href="{{ url('/host-and-co-host') }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Host &amp; Co-Host ↗</a>
            <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-toggle-box="admin-new-partner">+ Tambah Partner</button>
        @elseif ($tab === 'publikasi')
            @if (($pubSubTab ?? 'journals') === 'journals')
                <a href="{{ url('/journal') }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Journals ↗</a>
                <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-toggle-box="admin-new-journal">+ Tambah Journal</button>
            @else
                <a href="{{ url('/proceedings') }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Proceeding ↗</a>
                <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-toggle-box="admin-new-proceeding">+ Tambah Proceeding</button>
            @endif
        @elseif ($tab === 'news')
            <a href="{{ url('/news') }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat /news ↗</a>
            @if (($newsSubTab ?? 'gallery') === 'gallery')
                <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-toggle-box="admin-new-gallery">+ Tambah Foto</button>
            @else
                <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-toggle-box="admin-new-article">+ Tambah Berita</button>
            @endif
        @elseif ($tab === 'keuangan')
            <a href="{{ route('portal.admin.invoices.export') }}" class="ed-btn ed-btn-ghost ed-btn-sm">Export Excel (.xlsx)</a>
            <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-toggle-box="admin-new-invoice">+ Tagihan Baru</button>
        @elseif ($tab === 'pengguna')
            <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-toggle-box="admin-new-user">+ Tambah Akun</button>
        @elseif ($tab === 'pengaturan')
            <a href="{{ route('home') }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Website ↗</a>
            <form method="POST" action="{{ route('portal.admin.settings.reset') }}" onsubmit="return confirm('Reset semua pengaturan website ke bawaan?');">
                @csrf
                <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Reset Default</button>
            </form>
        @elseif ($tab === 'navbar')
            <a href="{{ route('home') }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Navbar di Website ↗</a>
            @if (! empty($navbarIsCustom))
                <form method="POST" action="{{ route('portal.admin.navbar.reset') }}" onsubmit="return confirm('Reset semua menu navbar ke bawaan?');">
                    @csrf
                    <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Reset Bawaan</button>
                </form>
            @endif
        @elseif ($tab === 'halaman')
            <form method="POST" action="{{ route('portal.admin.pages.sync') }}">
                @csrf
                <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Sinkronkan Halaman</button>
            </form>
        @elseif ($tab === 'ringkasan')
            <a href="{{ route('admin.exports.abstracts.pdf', ['scope' => 'accepted']) }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Buku Abstrak (PDF)</a>
            <a href="{{ route('admin.exports.schedules.pdf') }}" target="_blank" class="ed-btn ed-btn-primary ed-btn-sm">Buku Program (PDF)</a>
        @endif
    </div>
    @if ($tab === 'ringkasan')
        <div class="adm-kpi-grid">
            <article class="adm-kpi">
                <span class="adm-kpi-label">Abstrak Masuk</span>
                <strong class="adm-kpi-val">{{ $stats['abstracts_total'] }}</strong>
                <span class="adm-kpi-meta">{{ $stats['awaiting_assign'] }} tunggu admin · {{ $stats['awaiting_approval'] }} tunggu OK</span>
            </article>
            <a href="{{ route('portal.admin', ['tab' => 'jadwal']) }}" class="adm-kpi" style="text-decoration: none;">
                <span class="adm-kpi-label">Speaker Terjadwal →</span>
                <strong class="adm-kpi-val">{{ $stats['scheduled_total'] }}</strong>
                <span class="adm-kpi-meta">{{ $stats['rooms_total'] }} ruangan paralel aktif</span>
            </a>
            <article class="adm-kpi">
                <span class="adm-kpi-label">Dana Terverifikasi</span>
                <strong class="adm-kpi-val is-mono">Rp {{ number_format($stats['verified_revenue'], 0, ',', '.') }}</strong>
                <span class="adm-kpi-meta">{{ $stats['pending_invoices'] }} transfer menunggu cek</span>
            </article>
            <article class="adm-kpi">
                <span class="adm-kpi-label">Website & Akun</span>
                <strong class="adm-kpi-val">{{ $stats['pages_total'] }} hal</strong>
                <span class="adm-kpi-meta">{{ $stats['users_total'] }} akun · {{ $stats['pages_customized'] }} hal diedit</span>
            </article>
        </div>

        <div class="adm-overview-grid">
            <section class="ed-panel">
                <div class="ed-panel-head">
                    <div>
                        <h2 class="ed-panel-title">Abstrak Perlu Tindak Lanjut & Terbaru</h2>
                        <p class="ed-panel-sub">Urutan prioritas: menunggu penugasan reviewer & menunggu persetujuan final Super Admin.</p>
                    </div>
                    <a href="{{ route('portal.admin', ['tab' => 'abstrak']) }}" class="ed-btn ed-btn-ghost ed-btn-sm">Kelola Semua →</a>
                </div>
                @forelse ($recentSubmissions as $sub)
                    @php
                        $tone = $absTone($sub->status);
                    @endphp
                    <div class="adm-compact-row">
                        <div style="min-width: 0;">
                            <div class="adm-row-top">
                                <span class="ed-code">{{ $sub->code }}</span>
                                <span class="ed-status {{ $tone }}"><span class="ed-dot {{ $tone }}"></span>{{ $sub->statusLabel() }}</span>
                            </div>
                            <strong style="display: block; font-size: 13.5px; margin-top: 2px;">{{ \Illuminate\Support\Str::limit($sub->title, 74) }}</strong>
                            <small style="color: var(--ed-muted); font-size: 12px;">
                                {{ $sub->author_name }} &middot; {{ $sub->reviewer?->name ? 'Reviewer: ' . $sub->reviewer->name : 'Belum ada reviewer' }}
                                @if ($sub->presentationSchedule)
                                    &middot; <strong>{{ $sub->presentationSchedule->room?->name }} ({{ $sub->presentationSchedule->formattedTimeRange() }})</strong>
                                @endif
                            </small>
                        </div>
                        <a href="{{ route('portal.admin', ['tab' => 'abstrak', 'q' => $sub->code]) }}" class="ed-btn ed-btn-subtle ed-btn-sm">Proses</a>
                    </div>
                @empty
                    <div class="ed-panel-body" style="font-size: 13px; color: var(--ed-muted);">
                        Belum ada abstrak masuk. Data akan muncul otomatis saat peserta mengirimkan abstrak atau Admin menambahkan naskah.
                    </div>
                @endforelse
            </section>

            <section class="ed-panel">
                <div class="ed-panel-head">
                    <div>
                        <h2 class="ed-panel-title">Konfirmasi Transfer Menunggu</h2>
                        <p class="ed-panel-sub">Cek mutasi sesuai kode unik 3 digit.</p>
                    </div>
                    <a href="{{ route('portal.admin', ['tab' => 'keuangan']) }}" class="ed-btn ed-btn-ghost ed-btn-sm">Buka Keuangan →</a>
                </div>
                @forelse ($pendingInvoices as $inv)
                    <div class="adm-compact-row">
                        <div>
                            <div class="adm-row-top">
                                <span class="ed-code">{{ $inv->invoice_number }}</span>
                                <span class="ed-code" style="color: var(--ed-brass);">+{{ $inv->formattedUniqueCode() }}</span>
                            </div>
                            <strong style="display: block; font-size: 13.5px; margin-top: 2px;">{{ $inv->payer_name }}</strong>
                            <small style="color: var(--ed-muted); font-size: 12px;">{{ $inv->formattedTotalIdr() }} &middot; Ref {{ $inv->transfer_reference }}</small>
                        </div>
                        <form method="POST" action="{{ route('portal.admin.invoices.verify', $inv) }}">
                            @csrf
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">✓ Lunas</button>
                        </form>
                    </div>
                @empty
                    <div class="ed-panel-body" style="font-size: 13px; color: var(--ed-muted);">
                        Semua konfirmasi transfer sudah diverifikasi.
                    </div>
                @endforelse
            </section>
        </div>

    @elseif ($tab === 'abstrak')
        @include('portal.admin.partials.tab-abstrak')

    @elseif ($tab === 'jadwal')
        @include('portal.admin.partials.tab-jadwal')

    @elseif ($tab === 'reviewer' || $tab === 'komite')
        @include('portal.admin.partials.tab-komite')

    @elseif ($tab === 'partner')
        @include('portal.admin.partials.tab-partner')

    @elseif ($tab === 'publikasi')
        @include('portal.admin.partials.tab-publikasi')

    @elseif ($tab === 'news')
        @include('portal.admin.partials.tab-news')

    @elseif ($tab === 'pesan')
        @include('portal.admin.partials.tab-pesan')

    @elseif ($tab === 'keuangan')
        <div id="admin-new-invoice" class="ed-panel" style="display: none; margin-bottom: 20px;">
            <div class="ed-panel-head">
                <h2 class="ed-panel-title">Terbitkan Tagihan Registrasi Baru</h2>
                <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-new-invoice">Tutup</button>
            </div>
            <div class="ed-panel-body">
                <form method="POST" action="{{ route('portal.admin.invoices.store') }}">
                    @csrf
                    <div class="ed-form-grid">
                        <div class="ed-field">
                            <label>Tautkan Akun Peserta (Opsional)</label>
                            <select name="user_id">
                                <option value="">— Eksternal / Co-Host / Sponsor —</option>
                                @foreach ($participants as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="ed-field"><label>Nama Pembayar</label><input name="payer_name" required></div>
                        <div class="ed-field"><label>Email Pembayar</label><input name="payer_email" type="email" required></div>
                        <div class="ed-field"><label>WhatsApp</label><input name="phone_whatsapp" placeholder="+62 812-..."></div>
                        <div class="ed-field"><label>Institusi</label><input name="affiliation"></div>
                        <div class="ed-field">
                            <label>Kategori</label>
                            <select name="category" required>
                                @foreach ($categories as $cKey => $cMeta)
                                    <option value="{{ $cKey }}">{{ $cMeta['label'] }} (US$ {{ $cMeta['usd'] }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="ed-field">
                            <label>Metode Pembayaran</label>
                            <select name="payment_method" required>
                                @foreach ($methods as $mKey => $mLabel)
                                    <option value="{{ $mKey }}">{{ $mLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="ed-field"><label>Catatan Keuangan</label><input name="finance_notes"></div>
                    </div>
                    <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                        <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Terbitkan Tagihan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="rv-toolbar">
            <nav class="rv-tabs">
                <a href="{{ route('portal.admin', ['tab' => 'keuangan']) }}" class="{{ $statusFilter === '' ? 'is-active' : '' }}">Semua</a>
                <a href="{{ route('portal.admin', ['tab' => 'keuangan', 'status' => 'pending_verification']) }}" class="{{ $statusFilter === 'pending_verification' ? 'is-active' : '' }}">Menunggu ({{ $stats['pending_invoices'] }})</a>
                <a href="{{ route('portal.admin', ['tab' => 'keuangan', 'status' => 'unpaid']) }}" class="{{ $statusFilter === 'unpaid' ? 'is-active' : '' }}">Belum Bayar</a>
                <a href="{{ route('portal.admin', ['tab' => 'keuangan', 'status' => 'verified']) }}" class="{{ $statusFilter === 'verified' ? 'is-active' : '' }}">Terverifikasi</a>
                <a href="{{ route('portal.admin', ['tab' => 'keuangan', 'status' => 'rejected']) }}" class="{{ $statusFilter === 'rejected' ? 'is-active' : '' }}">Ditolak</a>
            </nav>
            <form method="GET" action="{{ route('portal.admin') }}" class="adm-search-form">
                <input type="hidden" name="tab" value="keuangan">
                @if ($statusFilter !== '')<input type="hidden" name="status" value="{{ $statusFilter }}">@endif
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari invoice, nama, kode unik..." class="adm-search-input">
                <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Cari</button>
            </form>
        </div>

        <section class="ed-panel">
            @include('portal.partials.finance-rows', [
                'invoices' => $invoices,
                'verifyRoute' => 'portal.admin.invoices.verify',
                'rejectRoute' => 'portal.admin.invoices.reject',
                'destroyRoute' => 'portal.admin.invoices.destroy',
                'emptyMessage' => 'Tidak ada tagihan pada filter ini.',
            ])
        </section>

    @elseif ($tab === 'pengguna')
        @include('portal.admin.partials.tab-pengguna')

    @elseif ($tab === 'pengaturan')
        @include('portal.admin.partials.tab-pengaturan')

    @elseif ($tab === 'navbar')
        @include('portal.admin.partials.tab-navbar')

    @elseif ($tab === 'halaman')
        <div class="rv-toolbar" style="justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div class="rv-controls">
                <form method="GET" action="{{ route('portal.admin') }}" style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <input type="hidden" name="tab" value="halaman">
                    <select name="group" class="rv-select" onchange="this.form.submit()">
                        <option value="">Semua Grup Menu ({{ $stats['pages_total'] }})</option>
                        @foreach ($pageGroups as $grp)
                            <option value="{{ $grp }}" {{ $groupFilter === $grp ? 'selected' : '' }}>{{ $grp }}</option>
                        @endforeach
                    </select>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau /url..." class="adm-search-input">
                    <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Cari</button>
                </form>
            </div>
            <a href="{{ route('portal.admin', ['tab' => 'pengaturan']) }}" class="ed-btn ed-btn-ghost ed-btn-sm">Edit Teks Halaman Beranda (Home) &rarr;</a>
        </div>

        <section class="ed-panel">
            @forelse ($sitePages as $sp)
                <div class="adm-compact-row">
                    <div>
                        <div class="adm-row-top">
                            <span class="ed-code">/{{ $sp->path }}</span>
                            <span class="ed-hint">{{ $sp->section_group }}</span>
                            <span class="ed-status {{ $sp->is_customized ? 'is-ok' : '' }}">
                                <span class="ed-dot {{ $sp->is_customized ? 'is-ok' : '' }}"></span>
                                {{ $sp->is_customized ? 'Diedit Admin' : 'Bawaan' }}
                            </span>
                        </div>
                        <strong style="display: block; font-size: 14px; margin-top: 2px;">{{ $sp->title }}</strong>
                        <small style="color: var(--ed-muted); font-size: 12px;">{{ count((array) $sp->blocks) }} blok konten</small>
                    </div>
                    <div class="adm-actions" style="justify-content: flex-end;">
                        <a href="{{ route('portal.admin.pages.edit', $sp) }}" class="ed-btn ed-btn-primary ed-btn-sm">Edit Konten</a>
                        <a href="{{ url($sp->path) }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat ↗</a>
                        @if ($sp->is_customized)
                            <form method="POST" action="{{ route('portal.admin.pages.reset', $sp) }}" onsubmit="return confirm('Reset halaman {{ $sp->title }} ke konten bawaan?');">
                                @csrf
                                <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Reset</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="ed-panel-body" style="color: var(--ed-muted);">Tidak ada halaman ditemukan.</div>
            @endforelse
        </section>
    @endif
@endsection

@push('portal_scripts')
<script>
    document.querySelectorAll('[data-toggle-box]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-toggle-box');
            const box = id ? document.getElementById(id) : null;
            if (!box) return;
            const open = box.style.display === 'none';
            box.style.display = open ? 'block' : 'none';
            if (open) box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });
</script>
@endpush
