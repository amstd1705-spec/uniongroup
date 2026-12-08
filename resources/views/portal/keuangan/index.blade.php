@extends('layouts.portal')

@php
    $titles = [
        'ringkasan' => ['Ruang Keuangan', 'Pantau arus kas masuk dan verifikasi transfer berdasarkan kode unik 3 digit.'],
        'tagihan' => ['Tagihan & Verifikasi Pembayaran', 'Cocokkan mutasi rekening dengan kode unik 3 digit lalu verifikasi lunas.'],
        'buat' => ['Buat Tagihan Baru', 'Terbitkan invoice registrasi baru dengan kode unik 3 digit otomatis.'],
    ];
    [$activeTitle, $activeSub] = $titles[$tab] ?? $titles['ringkasan'];

    $invTone = fn (string $status): string => match ($status) {
        \App\Models\PaymentInvoice::STATUS_VERIFIED => 'is-ok',
        \App\Models\PaymentInvoice::STATUS_PENDING_VERIFICATION => 'is-warn',
        \App\Models\PaymentInvoice::STATUS_REJECTED => 'is-err',
        default => '',
    };
@endphp

@section('title', $activeTitle . ' · ' . \App\Models\SiteSetting::getValue('site_short_name', 'ICSoLT 2027'))
@section('role_workspace', 'Ruang Keuangan')
@section('page_title', $activeTitle)
@section('page_subtitle', $activeSub)

@section('sidebar_nav')
    <p class="ed-nav-group">Menu Keuangan</p>
    <a class="ed-nav-item {{ $tab === 'ringkasan' ? 'is-active' : '' }}" href="{{ route('portal.keuangan') }}" title="Ringkasan Keuangan">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            <span class="ed-nav-label">Ringkasan</span>
        </span>
    </a>
    <a class="ed-nav-item {{ $tab === 'tagihan' ? 'is-active' : '' }}" href="{{ route('portal.keuangan', ['tab' => 'tagihan']) }}" title="Tagihan & Verifikasi ({{ $stats['pending_count'] }} menunggu)">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
            <span class="ed-nav-label">Tagihan & Verifikasi</span>
        </span>
        @if ($stats['pending_count'] > 0)
            <span class="ed-nav-count">{{ $stats['pending_count'] }}</span>
        @endif
    </a>
    <a class="ed-nav-item {{ $tab === 'buat' ? 'is-active' : '' }}" href="{{ route('portal.keuangan', ['tab' => 'buat']) }}" title="Buat Tagihan Baru">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            <span class="ed-nav-label">Buat Tagihan</span>
        </span>
    </a>
@endsection

@section('topbar_actions')
    <a href="{{ route('portal.keuangan.export') }}" class="ed-btn ed-btn-ghost ed-btn-sm">Export Excel (.xlsx)</a>
    <a href="{{ route('portal.keuangan', ['tab' => 'buat']) }}" class="ed-btn ed-btn-primary ed-btn-sm">+ Tagihan Baru</a>
@endsection

@section('content')
    @if ($tab === 'ringkasan')
        <div class="adm-kpi-grid">
            <article class="adm-kpi">
                <span class="adm-kpi-label">Dana Terverifikasi</span>
                <strong class="adm-kpi-val is-mono">Rp {{ number_format($stats['verified_total'], 0, ',', '.') }}</strong>
                <span class="adm-kpi-meta">{{ $stats['verified_count'] }} tagihan lunas</span>
            </article>
            <article class="adm-kpi">
                <span class="adm-kpi-label">Menunggu Verifikasi</span>
                <strong class="adm-kpi-val">{{ $stats['pending_count'] }}</strong>
                <span class="adm-kpi-meta">Perlu cek mutasi & kode unik</span>
            </article>
            <article class="adm-kpi">
                <span class="adm-kpi-label">Belum Dibayar</span>
                <strong class="adm-kpi-val">{{ $stats['unpaid_count'] }}</strong>
                <span class="adm-kpi-meta">Menunggu konfirmasi transfer</span>
            </article>
            <article class="adm-kpi">
                <span class="adm-kpi-label">Total Tagihan</span>
                <strong class="adm-kpi-val">{{ $stats['total_count'] }}</strong>
                <span class="adm-kpi-meta">{{ $stats['rejected_count'] }} perlu konfirmasi ulang</span>
            </article>
        </div>

        <section class="ed-panel">
            <div class="ed-panel-head">
                <div>
                    <h2 class="ed-panel-title">Antrean Verifikasi Transfer ({{ $pendingInvoices->count() }})</h2>
                    <p class="ed-panel-sub">Cocokkan 3 digit terakhir nominal transfer dengan mutasi bank, lalu klik Verifikasi Lunas.</p>
                </div>
                <a href="{{ route('portal.keuangan', ['tab' => 'tagihan']) }}" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Semua Tagihan →</a>
            </div>

            @include('portal.partials.finance-rows', [
                'invoices' => $pendingInvoices,
                'verifyRoute' => 'portal.keuangan.invoices.verify',
                'rejectRoute' => 'portal.keuangan.invoices.reject',
                'destroyRoute' => 'portal.keuangan.invoices.destroy',
                'emptyMessage' => 'Tidak ada konfirmasi transfer yang menunggu verifikasi saat ini.',
            ])
        </section>

    @elseif ($tab === 'tagihan')
        <div class="rv-toolbar">
            <nav class="rv-tabs" aria-label="Filter status tagihan">
                <a href="{{ route('portal.keuangan', array_filter(['tab' => 'tagihan', 'q' => $search])) }}" class="{{ $statusFilter === '' ? 'is-active' : '' }}">Semua ({{ $stats['total_count'] }})</a>
                <a href="{{ route('portal.keuangan', array_filter(['tab' => 'tagihan', 'status' => 'pending_verification', 'q' => $search])) }}" class="{{ $statusFilter === 'pending_verification' ? 'is-active' : '' }}">Menunggu ({{ $stats['pending_count'] }})</a>
                <a href="{{ route('portal.keuangan', array_filter(['tab' => 'tagihan', 'status' => 'unpaid', 'q' => $search])) }}" class="{{ $statusFilter === 'unpaid' ? 'is-active' : '' }}">Belum Bayar ({{ $stats['unpaid_count'] }})</a>
                <a href="{{ route('portal.keuangan', array_filter(['tab' => 'tagihan', 'status' => 'verified', 'q' => $search])) }}" class="{{ $statusFilter === 'verified' ? 'is-active' : '' }}">Terverifikasi ({{ $stats['verified_count'] }})</a>
                <a href="{{ route('portal.keuangan', array_filter(['tab' => 'tagihan', 'status' => 'rejected', 'q' => $search])) }}" class="{{ $statusFilter === 'rejected' ? 'is-active' : '' }}">Ditolak ({{ $stats['rejected_count'] }})</a>
            </nav>

            <form method="GET" action="{{ route('portal.keuangan') }}" class="adm-search-form">
                <input type="hidden" name="tab" value="tagihan">
                @if ($statusFilter !== '')<input type="hidden" name="status" value="{{ $statusFilter }}">@endif
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari invoice, nama, kode unik..." class="adm-search-input">
                <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Cari</button>
            </form>
        </div>

        <section class="ed-panel">
            @include('portal.partials.finance-rows', [
                'invoices' => $invoices,
                'verifyRoute' => 'portal.keuangan.invoices.verify',
                'rejectRoute' => 'portal.keuangan.invoices.reject',
                'destroyRoute' => 'portal.keuangan.invoices.destroy',
                'emptyMessage' => 'Tidak ada tagihan yang cocok dengan filter ini.',
            ])
        </section>

    @elseif ($tab === 'buat')
        <div class="ps-narrow">
            <section class="ed-panel">
                <div class="ed-panel-head">
                    <div>
                        <h2 class="ed-panel-title">Terbitkan Tagihan Registrasi Baru</h2>
                        <p class="ed-panel-sub">Nominal IDR dan kode unik 3 digit akan dihitung otomatis sesuai kategori.</p>
                    </div>
                </div>
                <div class="ed-panel-body">
                    <form method="POST" action="{{ route('portal.keuangan.invoices.store') }}">
                        @csrf
                        <div class="ed-form-grid">
                            <div class="ed-field ed-field-full">
                                <label for="fin-user">Tautkan ke Akun Peserta (Opsional)</label>
                                <select id="fin-user" name="user_id">
                                    <option value="">— Pembayar eksternal / Co-Host / Sponsor —</option>
                                    @foreach ($participants as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ed-field">
                                <label for="fin-name">Nama Pembayar / Institusi</label>
                                <input id="fin-name" name="payer_name" type="text" value="{{ old('payer_name') }}" required>
                            </div>
                            <div class="ed-field">
                                <label for="fin-email">Email Pembayar</label>
                                <input id="fin-email" name="payer_email" type="email" value="{{ old('payer_email') }}" required>
                            </div>
                            <div class="ed-field">
                                <label for="fin-wa">WhatsApp (Opsional)</label>
                                <input id="fin-wa" name="phone_whatsapp" type="tel" value="{{ old('phone_whatsapp') }}" placeholder="+62 812-...">
                            </div>
                            <div class="ed-field">
                                <label for="fin-aff">Institusi / Afiliasi</label>
                                <input id="fin-aff" name="affiliation" type="text" value="{{ old('affiliation') }}">
                            </div>
                            <div class="ed-field">
                                <label for="fin-cat">Kategori Tagihan</label>
                                <select id="fin-cat" name="category" required>
                                    @foreach ($categories as $cKey => $cMeta)
                                        <option value="{{ $cKey }}" {{ old('category') === $cKey ? 'selected' : '' }}>
                                            {{ $cMeta['label'] }} · US$ {{ $cMeta['usd'] }} (Rp {{ number_format($cMeta['idr'], 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ed-field">
                                <label for="fin-method">Metode Pembayaran</label>
                                <select id="fin-method" name="payment_method" required>
                                    @foreach ($methods as $mKey => $mLabel)
                                        <option value="{{ $mKey }}">{{ $mLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ed-field ed-field-full">
                                <label for="fin-notes">Catatan Keuangan (Opsional)</label>
                                <textarea id="fin-notes" name="finance_notes" rows="2">{{ old('finance_notes') }}</textarea>
                            </div>
                        </div>
                        <div style="margin-top: 16px; display: flex; justify-content: flex-end; gap: 8px;">
                            <a href="{{ route('portal.keuangan', ['tab' => 'tagihan']) }}" class="ed-btn ed-btn-subtle ed-btn-sm">Batal</a>
                            <button type="submit" class="ed-btn ed-btn-primary">Terbitkan Tagihan</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    @endif
@endsection
