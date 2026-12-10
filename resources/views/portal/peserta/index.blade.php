@extends('layouts.portal')

@php
    $pageTitles = [
        'ringkasan' => ['Ringkasan Peserta', 'Lihat progres Anda dan langkah berikutnya secara singkat.'],
        'abstrak' => ['Naskah Abstrak', 'Kirim abstrak baru dan pantau hasil review serta persetujuan Super Admin.'],
        'pembayaran' => ['Pembayaran Registrasi', 'Pilih kategori paket, transfer sesuai kode unik 3 digit, lalu kirim konfirmasi.'],
        'jadwal' => ['Jadwal Presentasi Saya', 'Slot ruangan dan waktu presentasi resmi untuk akun Anda.'],
        'agenda' => ['Agenda & Program Bali', 'Pilih sesi konferensi dan program kunjungan budaya yang ingin diikuti.'],
        'profil' => ['Profil & Foto Saya', 'Ubah foto profil (tampil di kartu Speaker/Komite publik bila disetujui), nama tampilan, atau kata sandi.'],
    ];
    [$activeTitle, $activeSub] = $pageTitles[$tab] ?? $pageTitles['ringkasan'];

    $statusTone = fn (string $status): string => match ($status) {
        \App\Models\AbstractSubmission::STATUS_ACCEPTED => 'is-ok',
        \App\Models\AbstractSubmission::STATUS_REVIEWED => 'is-info',
        \App\Models\AbstractSubmission::STATUS_UNDER_REVIEW,
        \App\Models\AbstractSubmission::STATUS_SUBMITTED,
        \App\Models\AbstractSubmission::STATUS_REVISION_REQUIRED => 'is-warn',
        \App\Models\AbstractSubmission::STATUS_REJECTED => 'is-err',
        default => '',
    };

    $invTone = match ($invoice->status) {
        \App\Models\PaymentInvoice::STATUS_VERIFIED => 'is-ok',
        \App\Models\PaymentInvoice::STATUS_PENDING_VERIFICATION => 'is-warn',
        \App\Models\PaymentInvoice::STATUS_REJECTED => 'is-err',
        default => '',
    };

    $formattedTotal = number_format((int) $invoice->total_amount_idr, 0, ',', '.');
    $totalHead = substr($formattedTotal, 0, -3);
    $totalTail = substr($formattedTotal, -3);
    $firstSchedule = $mySchedules->first();
@endphp

@section('title', $activeTitle . ' · ' . \App\Models\SiteSetting::getValue('site_short_name', 'ICSoLT 2027'))
@section('role_workspace', 'Ruang Peserta')
@section('page_title', $activeTitle)
@section('page_subtitle', $activeSub)

@section('sidebar_nav')
    <p class="ed-nav-group">Menu Peserta</p>
    <a class="ed-nav-item {{ $tab === 'ringkasan' ? 'is-active' : '' }}" href="{{ route('portal.peserta') }}" title="Ringkasan">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            <span class="ed-nav-label">Ringkasan</span>
        </span>
    </a>
    <a class="ed-nav-item {{ $tab === 'abstrak' ? 'is-active' : '' }}" href="{{ route('portal.peserta', ['tab' => 'abstrak']) }}" title="Naskah Abstrak ({{ $submissions->count() }})">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
            <span class="ed-nav-label">Naskah Abstrak</span>
        </span>
        <span class="ed-nav-count">{{ $submissions->count() }}</span>
    </a>
    <a class="ed-nav-item {{ $tab === 'pembayaran' ? 'is-active' : '' }}" href="{{ route('portal.peserta', ['tab' => 'pembayaran']) }}" title="Pembayaran">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
            <span class="ed-nav-label">Pembayaran</span>
        </span>
    </a>
    <a class="ed-nav-item {{ $tab === 'jadwal' ? 'is-active' : '' }}" href="{{ route('portal.peserta', ['tab' => 'jadwal']) }}" title="Jadwal Presentasi">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
            <span class="ed-nav-label">Jadwal Presentasi</span>
        </span>
        @if ($mySchedules->isNotEmpty())
            <span class="ed-nav-count">{{ $mySchedules->count() }}</span>
        @endif
    </a>
    <a class="ed-nav-item {{ $tab === 'agenda' ? 'is-active' : '' }}" href="{{ route('portal.peserta', ['tab' => 'agenda']) }}" title="Agenda Bali ({{ $selectedAgendaCount }})">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m16.2 7.8-2.8 5.6-5.6 2.8 2.8-5.6 5.6-2.8Z"/></svg>
            <span class="ed-nav-label">Agenda Bali</span>
        </span>
        <span class="ed-nav-count">{{ $selectedAgendaCount }}</span>
    </a>
@endsection

@section('topbar_actions')
    @if ($tab === 'abstrak')
        <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" id="toggle-abstract-drawer">
            + Kirim Abstrak Baru
        </button>
    @else
        <a href="{{ route('portal.peserta', ['tab' => 'abstrak', 'compose' => 1]) }}" class="ed-btn ed-btn-ghost ed-btn-sm">
            + Kirim Abstrak
        </a>
    @endif
@endsection

@section('content')

    {{-- =====================================================================
         TAB 1: RINGKASAN (1 Clear Next Step + 3 Clean Overview Cards)
         ===================================================================== --}}
    @if ($tab === 'ringkasan')
        <div class="ps-narrow">
            <ol class="ps-track" aria-label="Tahapan kepesertaan">
                @foreach ($milestones as $milestone)
                    <li class="ps-track-step is-{{ $milestone['state'] }}">
                        <span class="ps-track-num" aria-hidden="true">{{ $milestone['state'] === 'done' ? '✓' : $milestone['step'] }}</span>
                        <div>
                            <strong>{{ $milestone['label'] }}</strong>
                            <span>{{ $milestone['detail'] }}</span>
                        </div>
                    </li>
                @endforeach
            </ol>

            {{-- Single Guided Next Step --}}
            <section class="ps-focus" aria-label="Langkah berikutnya">
                <div>
                    <span class="ps-focus-kicker">{{ $nextAction['kicker'] }}</span>
                    <h2>{{ $nextAction['title'] }}</h2>
                    <p>{{ $nextAction['body'] }}</p>
                </div>
                <a href="{{ $nextAction['cta_href'] }}" class="ed-btn ed-btn-primary" style="flex-shrink: 0;">
                    {{ $nextAction['cta_label'] }} →
                </a>
            </section>

            {{-- 3 Clean Summary Cards (No Forms Cluttering the Landing Screen) --}}
            <div class="ps-summary-grid">
                <article class="ps-summary-card">
                    <div>
                        <div class="ps-summary-label">
                            <span>Naskah Abstrak</span>
                            <span class="ed-code">{{ $submissions->count() }}</span>
                        </div>
                        <p class="ps-summary-value">
                            {{ $submissions->first()?->statusLabel() ?? 'Belum Ada' }}
                        </p>
                        <p class="ps-summary-meta">
                            {{ $submissions->first() ? \Illuminate\Support\Str::limit($submissions->first()->title, 56) : 'Kirim abstrak jika hadir sebagai pemakalah.' }}
                        </p>
                    </div>
                    <a class="ps-summary-link" href="{{ route('portal.peserta', ['tab' => 'abstrak']) }}">Kelola abstrak →</a>
                </article>

                <article class="ps-summary-card">
                    <div>
                        <div class="ps-summary-label">
                            <span>Slip Tagihan Registrasi</span>
                            <span class="ed-status {{ $invTone }}">
                                <span class="ed-dot {{ $invTone }}" aria-hidden="true"></span>
                                {{ $invoice->statusLabel() }}
                            </span>
                        </div>
                        <p class="ps-summary-value is-mono">{{ $invoice->formattedTotalIdr() }}</p>
                        <p class="ps-summary-meta">
                            {{ $invoice->invoice_number }} &middot; Kode unik +{{ $invoice->formattedUniqueCode() }}
                        </p>
                    </div>
                    <a class="ps-summary-link" href="{{ route('portal.peserta', ['tab' => 'pembayaran']) }}">Buka pembayaran →</a>
                </article>

                <article class="ps-summary-card">
                    <div>
                        <div class="ps-summary-label">
                            <span>Jadwal Presentasi</span>
                            @if ($firstSchedule)
                                <span class="ed-code">{{ $firstSchedule->room?->name }}</span>
                            @endif
                        </div>
                        <p class="ps-summary-value">
                            {{ $firstSchedule ? $firstSchedule->formattedTimeRange() . ' WITA' : 'Belum Dijadwalkan' }}
                        </p>
                        <p class="ps-summary-meta">
                            {{ $firstSchedule ? $firstSchedule->formattedDate() . ' · ' . ($firstSchedule->room?->location ?? '') : 'Tampil setelah abstrak disetujui & dijadwalkan.' }}
                        </p>
                    </div>
                    <a class="ps-summary-link" href="{{ route('portal.peserta', ['tab' => 'jadwal']) }}">Lihat jadwal saya →</a>
                </article>
            </div>
        </div>

    {{-- =====================================================================
         TAB 2: NASKAH ABSTRAK (Focused Single Column)
         ===================================================================== --}}
    @elseif ($tab === 'abstrak')
        @php
            $showForm = $openCompose || $errors->hasAny(['title', 'track', 'phone_whatsapp', 'affiliation', 'abstract_text']);
        @endphp
        <div class="ps-narrow">
            <section class="ed-panel">
                <div class="ed-panel-head">
                    <div>
                        <h2 class="ed-panel-title">Daftar Abstrak Anda ({{ $submissions->count() }})</h2>
                        <p class="ed-panel-sub">Status diperbarui otomatis saat Reviewer selesai menilai dan Super Admin menyetujui (OK).</p>
                    </div>
                </div>

                <div id="new-abstract-panel" class="ps-drawer" style="{{ $showForm ? '' : 'display: none;' }}">
                    <h3 class="ps-drawer-title">Formulir Pengiriman Abstrak Baru</h3>
                    <form method="POST" action="{{ route('portal.peserta.abstracts.store') }}">
                        @csrf
                        <div class="ed-form-grid">
                            <div class="ed-field ed-field-full">
                                <label for="abs-title">Judul Presentasi</label>
                                <input id="abs-title" name="title" type="text" value="{{ old('title') }}" maxlength="200" required placeholder="Contoh: Community-Led Heritage Tourism in Southern Bali">
                            </div>

                            <div class="ed-field">
                                <label for="abs-track">Jalur Riset (Track)</label>
                                <select id="abs-track" name="track" required>
                                    <option value="">Pilih jalur riset</option>
                                    @foreach ($tracks as $trackValue => $trackLabel)
                                        <option value="{{ $trackValue }}" {{ old('track') === $trackValue ? 'selected' : '' }}>{{ $trackLabel }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="ed-field">
                                <label for="abs-format">Format Presentasi</label>
                                <select id="abs-format" name="presentation_format" required>
                                    @foreach ($formats as $formatKey => $formatLabel)
                                        <option value="{{ $formatKey }}" {{ old('presentation_format') === $formatKey ? 'selected' : '' }}>{{ $formatLabel }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="ed-field">
                                <label for="abs-wa">Nomor HP / WhatsApp Aktif</label>
                                <input id="abs-wa" name="phone_whatsapp" type="tel" value="{{ old('phone_whatsapp', $invoice->phone_whatsapp ?: '+62 ') }}" required placeholder="+62 812-3456-7890">
                            </div>

                            <div class="ed-field">
                                <label for="abs-affiliation">Institusi / Afiliasi</label>
                                <input id="abs-affiliation" name="affiliation" type="text" value="{{ old('affiliation', $invoice->affiliation) }}" required placeholder="Universitas / Lembaga">
                            </div>

                            <div class="ed-field">
                                <label for="abs-coauthors">Rekan Penulis (Opsional)</label>
                                <input id="abs-coauthors" name="co_authors" type="text" value="{{ old('co_authors') }}" placeholder="Pisahkan dengan koma">
                            </div>

                            <div class="ed-field">
                                <label for="abs-keywords">Kata Kunci (Opsional)</label>
                                <input id="abs-keywords" name="keywords" type="text" value="{{ old('keywords') }}" placeholder="pariwisata, linguistik, budaya">
                            </div>

                            <div class="ed-field ed-field-full">
                                <label for="abs-text">Isi Abstrak (Anjuran 150–250 kata)</label>
                                <textarea id="abs-text" name="abstract_text" rows="5" required placeholder="Jelaskan rumusan masalah, metode, temuan utama, serta relevansi dengan track.">{{ old('abstract_text') }}</textarea>
                                <span class="ed-hint" id="ps-word-count">0 kata</span>
                            </div>
                        </div>

                        <div style="margin-top: 14px; display: flex; gap: 8px; justify-content: flex-end;">
                            <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-close-abstract-form>Batal</button>
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Kirim Abstrak</button>
                        </div>
                    </form>
                </div>

                @forelse ($submissions as $submission)
                    @php
                        $tone = $statusTone($submission->status);
                    @endphp
                    <article class="ps-paper">
                        <div class="ps-paper-top">
                            <span class="ed-code">{{ $submission->code }}</span>
                            <span class="ed-status {{ $tone }}">
                                <span class="ed-dot {{ $tone }}" aria-hidden="true"></span>
                                {{ $submission->statusLabel() }}
                            </span>
                        </div>
                        <h3 class="ps-paper-title">{{ $submission->title }}</h3>
                        <div class="ps-paper-meta">
                            <span>{{ $submission->track }}</span>
                            <span>{{ $submission->formatLabel() }}</span>
                            <span>{{ $submission->wordCount() }} kata</span>
                            <span>WA {{ $submission->phone_whatsapp }}</span>
                        </div>

                        @if ($submission->status === \App\Models\AbstractSubmission::STATUS_REVIEWED)
                            <div class="ps-paper-note is-pending">
                                <strong>Penilaian Reviewer Selesai &middot; Menunggu Persetujuan Final Super Admin</strong>
                                Hasil evaluasi sedang ditinjau Super Admin untuk keputusan akhir (OK).
                            </div>
                        @elseif (in_array($submission->status, [\App\Models\AbstractSubmission::STATUS_ACCEPTED, \App\Models\AbstractSubmission::STATUS_REVISION_REQUIRED, \App\Models\AbstractSubmission::STATUS_REJECTED], true) && $submission->latestReview && $submission->latestReview->isCompleted())
                            <div class="ps-paper-note">
                                <strong>
                                    Hasil Review: {{ $submission->latestReview->recommendationLabel() }}
                                    @if ($submission->latestReview->averageScore() !== null)
                                        &middot; Skor {{ number_format($submission->latestReview->averageScore(), 1) }} / 5.0
                                    @endif
                                </strong>
                                <div>{{ $submission->latestReview->comments_for_author }}</div>
                                @if ($submission->super_admin_notes)
                                    <div style="margin-top: 6px; color: var(--ed-ink);"><strong>Catatan Super Admin:</strong> {{ $submission->super_admin_notes }}</div>
                                @endif
                            </div>
                        @endif

                        <details class="ps-paper-details">
                            <summary>Baca naskah abstrak</summary>
                            <p>{{ $submission->abstract_text }}</p>
                        </details>
                    </article>
                @empty
                    <div class="ed-panel-body">
                        <p style="margin: 0 0 12px; color: var(--ed-muted);">Anda belum mengirimkan abstrak.</p>
                        <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" data-open-abstract-form>+ Kirim Abstrak Pertama</button>
                    </div>
                @endforelse
            </section>
        </div>

    {{-- =====================================================================
         TAB 3: PEMBAYARAN (Clean 2-Column: Left Slip & Bank, Right Form)
         ===================================================================== --}}
    @elseif ($tab === 'pembayaran')
        <div class="ps-pay-grid">
            <section class="ps-ledger" style="position: static;">
                <div class="ps-ledger-head">
                    <div>
                        <h2>Slip Tagihan Registrasi</h2>
                        <span class="ps-ledger-inv">{{ $invoice->invoice_number }}</span>
                    </div>
                    <span class="ed-status {{ $invTone }}">
                        <span class="ed-dot {{ $invTone }}" aria-hidden="true"></span>
                        {{ $invoice->statusLabel() }}
                    </span>
                </div>

                @if ($invoice->status !== \App\Models\PaymentInvoice::STATUS_VERIFIED)
                    <div class="ps-ledger-block">
                        <form method="POST" action="{{ route('portal.peserta.invoices.package', $invoice) }}">
                            @csrf
                            @method('PATCH')
                            <div class="ed-field">
                                <label for="inv-category">Kategori Partisipasi</label>
                                <select id="inv-category" name="category" onchange="this.form.submit()">
                                    @foreach ($packages as $pkgKey => $pkgMeta)
                                        <option value="{{ $pkgKey }}" {{ $invoice->category === $pkgKey ? 'selected' : '' }}>
                                            {{ $pkgMeta['label'] }} (US$ {{ $pkgMeta['usd'] }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                @endif

                @php
                    $rateInfo = \App\Support\CurrencyRate::usdToIdrInfo();
                @endphp
                <div class="ps-ledger-block">
                    <div class="ps-ledger-row">
                        <span>Biaya registrasi (US$ {{ number_format((int) $invoice->amount_usd) }})</span>
                        <strong>{{ $invoice->formattedBaseIdr() }}</strong>
                    </div>
                    <div class="ps-ledger-row">
                        <span style="font-size: 11px; color: var(--ed-ink-faint);">Kurs acuan: 1 USD = Rp {{ number_format((float) $rateInfo['rate'], 0, ',', '.') }}{{ $rateInfo['is_live'] ? ' · Live (' . $rateInfo['source'] . ')' : '' }}</span>
                        <span></span>
                    </div>
                    <div class="ps-ledger-row">
                        <span>Kode unik verifikasi</span>
                        <strong style="color: var(--ed-brass);">+{{ $invoice->formattedUniqueCode() }}</strong>
                    </div>

                    <div class="ps-total-box">
                        <div>
                            <small>Transfer tepat hingga 3 digit terakhir</small>
                            <span class="ps-total-amount">Rp {{ $totalHead }}<span class="ps-total-tail">{{ $totalTail }}</span></span>
                        </div>
                        <button type="button" class="ed-btn ed-btn-ghost ed-btn-sm" data-copy-amount="{{ (int) $invoice->total_amount_idr }}">
                            Salin
                        </button>
                    </div>
                </div>

                <div class="ps-ledger-block ps-bank">
                    <span>Rekening Tujuan Sekretariat</span>
                    <strong>{{ \App\Models\SiteSetting::getValue('bank_name') }} &middot; {{ \App\Models\SiteSetting::getValue('bank_account_number') }}</strong>
                    <span>a.n. {{ \App\Models\SiteSetting::getValue('bank_account_holder') }}</span>
                </div>
            </section>

            <section class="ed-panel">
                <div class="ed-panel-head">
                    <div>
                        <h2 class="ed-panel-title">Konfirmasi Transfer</h2>
                        <p class="ed-panel-sub">Isi setelah Anda menyelesaikan transfer sesuai nominal di slip tagihan.</p>
                    </div>
                </div>

                <div class="ed-panel-body">
                    @if ($invoice->status === \App\Models\PaymentInvoice::STATUS_VERIFIED)
                        <div class="ed-flash is-ok" style="margin-bottom: 0;">
                            <span class="ed-dot is-ok" aria-hidden="true"></span>
                            <div>
                                <strong>Pembayaran Terverifikasi</strong>
                                <div style="font-size: 12.5px; margin-top: 3px;">
                                    Kode unik {{ $invoice->formattedUniqueCode() }} cocok pada {{ $invoice->verified_at?->format('d M Y, H:i') }}.
                                    @if ($invoice->finance_notes)
                                        <br>{{ $invoice->finance_notes }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        @if ($invoice->status === \App\Models\PaymentInvoice::STATUS_PENDING_VERIFICATION)
                            <div class="ed-flash" style="margin-bottom: 16px; background: var(--ed-warn-soft); border-color: #EBD8A0; color: var(--ed-warn);">
                                <span class="ed-dot is-warn" aria-hidden="true"></span>
                                <div>
                                    <strong>Menunggu Verifikasi Tim Keuangan</strong>
                                    <div style="font-size: 12px; margin-top: 2px;">Ref {{ $invoice->transfer_reference }} ({{ $invoice->transfer_date?->format('d M Y') }}). Anda tetap dapat memperbarui data di bawah bila ada koreksi.</div>
                                </div>
                            </div>
                        @elseif ($invoice->status === \App\Models\PaymentInvoice::STATUS_REJECTED && $invoice->finance_notes)
                            <div class="ed-flash is-err" style="margin-bottom: 16px;">
                                <span class="ed-dot is-err" aria-hidden="true"></span>
                                <div>
                                    <strong>Perlu Konfirmasi Ulang</strong>
                                    <div style="font-size: 12px; margin-top: 2px;">{{ $invoice->finance_notes }}</div>
                                </div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('portal.peserta.invoices.confirm', $invoice) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="ed-form-grid">
                                <div class="ed-field ed-field-full">
                                    <label for="pay-method">Metode Pembayaran</label>
                                    <select id="pay-method" name="payment_method" required>
                                        @foreach (\App\Models\PaymentInvoice::PAYMENT_METHODS as $mKey => $mLabel)
                                            <option value="{{ $mKey }}" {{ old('payment_method', $invoice->payment_method) === $mKey ? 'selected' : '' }}>{{ $mLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="ed-field ed-field-full">
                                    <label for="pay-ref">Nomor Referensi / Bukti Transfer</label>
                                    <input id="pay-ref" name="transfer_reference" type="text" value="{{ old('transfer_reference', $invoice->transfer_reference) }}" required placeholder="Contoh: BNI-TRF-20270518-4920">
                                </div>

                                <div class="ed-field">
                                    <label for="pay-date">Tanggal Transfer</label>
                                    <input id="pay-date" name="transfer_date" type="date" value="{{ old('transfer_date', $invoice->transfer_date?->toDateString() ?? now()->toDateString()) }}" required>
                                </div>

                                <div class="ed-field">
                                    <label for="pay-wa">Nomor WhatsApp</label>
                                    <input id="pay-wa" name="phone_whatsapp" type="tel" value="{{ old('phone_whatsapp', $invoice->phone_whatsapp) }}" placeholder="+62 812-...">
                                </div>

                                <div class="ed-field ed-field-full">
                                    <label for="pay-proof-file">Upload Bukti Transfer (Foto Struk / Screenshot / PDF · maks. 4 MB)</label>
                                    <input id="pay-proof-file" name="proof_file" type="file" accept="image/jpeg,image/png,image/webp,application/pdf" style="font-size: 13px;">
                                    <div id="pay-proof-preview" style="margin-top: 8px; {{ $invoice->proofUrl() ? '' : 'display: none;' }}">
                                        @if ($invoice->proofUrl())
                                            @if ($invoice->isProofPdf())
                                                <a href="{{ $invoice->proofUrl() }}" target="_blank" rel="noopener" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Bukti PDF Terunggah ↗</a>
                                            @else
                                                <a href="{{ $invoice->proofUrl() }}" target="_blank" rel="noopener" style="display: inline-flex; align-items: center; gap: 10px; font-size: 12.5px; color: var(--ed-brand); font-weight: 600;">
                                                    <img src="{{ $invoice->proofUrl() }}" alt="Bukti transfer" style="width: 56px; height: 56px; object-fit: cover; border-radius: 8px; border: 1px solid var(--ed-rule);">
                                                    <span>Lihat Bukti Transfer Terunggah ↗</span>
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                </div>

                                <div class="ed-field ed-field-full">
                                    <label for="pay-note">Catatan Transfer (Opsional)</label>
                                    <textarea id="pay-note" name="proof_note" rows="3" placeholder="Nama pemilik rekening pengirim atau catatan untuk Tim Keuangan.">{{ old('proof_note', $invoice->proof_note) }}</textarea>
                                </div>
                            </div>

                            <button type="submit" class="ed-btn ed-btn-primary" style="width: 100%; margin-top: 14px;">
                                Kirim Konfirmasi &amp; Bukti Pembayaran
                            </button>
                        </form>
                    @endif

                    <div style="margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--ed-rule); display: flex; align-items: center; justify-content: space-between; font-size: 12.5px; color: var(--ed-muted);">
                        <span>Butuh bantuan pembayaran?</span>
                        <a href="{{ \App\Models\SiteSetting::whatsappUrl('Halo Sekretariat ICSoLT, saya butuh bantuan pembayaran ' . $invoice->invoice_number) }}" target="_blank" rel="noopener" style="color: var(--ed-brand); font-weight: 600;">WhatsApp Sekretariat →</a>
                    </div>
                </div>
            </section>
        </div>

    {{-- =====================================================================
         TAB 4: JADWAL PRESENTASI SAYA (Private Only)
         ===================================================================== --}}
    @elseif ($tab === 'jadwal')
        <div class="ps-narrow">
            <section class="ps-pass">
                <div class="ed-panel-head">
                    <div>
                        <h2 class="ed-panel-title">Slot Presentasi Pribadi Anda</h2>
                        <p class="ed-panel-sub">Menampilkan ruangan, hari, dan jam presentasi khusus untuk naskah Anda yang telah disetujui.</p>
                    </div>
                </div>

                @forelse ($mySchedules as $mySched)
                    <div class="ps-pass-item">
                        <div>
                            <div class="ps-pass-kicker">
                                <span>{{ $mySched->submission?->code }}</span>
                                <span aria-hidden="true">&middot;</span>
                                <span>Slot #{{ $mySched->slot_order }}</span>
                                @if ($mySched->session_label)
                                    <span aria-hidden="true">&middot;</span>
                                    <span>{{ $mySched->session_label }}</span>
                                @endif
                            </div>
                            <h3 class="ps-pass-title">{{ $mySched->submission?->title }}</h3>
                            <div class="ps-pass-meta">
                                <span>{{ $mySched->room?->track }}</span>
                                @if ($mySched->room?->location)
                                    <span>{{ $mySched->room->location }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="ps-pass-slot">
                            <span class="ps-pass-time">{{ $mySched->formattedTimeRange() }} WITA</span>
                            <span class="ps-pass-date">{{ $mySched->formattedDate() }}</span>
                            <span class="ps-pass-room">{{ $mySched->room?->name }}</span>
                        </div>
                    </div>
                @empty
                    <div class="ed-panel-body">
                        <p style="margin: 0; font-size: 13.5px; color: var(--ed-muted);">
                            Belum ada slot presentasi untuk akun Anda. Jadwal ruangan akan tampil otomatis setelah abstrak disetujui (OK) oleh Super Admin dan ditempatkan ke ruangan.
                        </p>
                    </div>
                @endforelse
            </section>
        </div>

    {{-- =====================================================================
         TAB 5: AGENDA BALI (Focused Single Column)
         ===================================================================== --}}
    @elseif ($tab === 'agenda')
        <div class="ps-narrow">
            <section class="ed-panel">
                <div class="ed-panel-head">
                    <div>
                        <h2 class="ed-panel-title">Rencana Kunjungan & Sesi Konferensi</h2>
                        <p class="ed-panel-sub">{{ $selectedAgendaCount }} agenda terpilih dalam rencana Anda.</p>
                    </div>
                    <button type="button" class="ed-btn ed-btn-primary ed-btn-sm" onclick="const box = document.getElementById('peserta-new-agenda'); box.style.display = box.style.display === 'none' ? 'block' : 'none';">
                        + Tambah Agenda
                    </button>
                </div>

                <div id="peserta-new-agenda" style="display: none; padding: 16px 20px; border-bottom: 1px solid var(--ed-rule); background: var(--ed-paper-tint);">
                    <form method="POST" action="{{ route('portal.peserta.itineraries.store') }}">
                        @csrf
                        <div class="ed-form-grid">
                            <div class="ed-field">
                                <label>Kategori Agenda</label>
                                <select name="category" required>
                                    <option value="{{ \App\Models\ParticipantItinerary::CATEGORY_CONFERENCE }}">Sesi Konferensi</option>
                                    <option value="{{ \App\Models\ParticipantItinerary::CATEGORY_ADDITIONAL }}">Program Kunjungan Budaya Bali</option>
                                </select>
                            </div>
                            <div class="ed-field"><label>Hari / Tanggal</label><input name="day_label" required placeholder="Contoh: Day 2 · 20 Aug"></div>
                            <div class="ed-field ed-field-full"><label>Nama Sesi / Agenda Kunjungan</label><input name="title" required placeholder="Contoh: Workshop Penelitian & Kunjungan Desa Budaya"></div>
                            <div class="ed-field"><label>Jam</label><input name="schedule_time" required placeholder="Contoh: 13:00 – 15:00 WITA"></div>
                            <div class="ed-field"><label>Lokasi</label><input name="location" required placeholder="Contoh: Nusa Dua / Ubud, Bali"></div>
                        </div>
                        <div style="margin-top: 12px; display: flex; justify-content: flex-end; gap: 8px;">
                            <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" onclick="document.getElementById('peserta-new-agenda').style.display='none';">Batal</button>
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Agenda</button>
                        </div>
                    </form>
                </div>

                <div class="ps-agenda-section">
                    <h3 class="ps-agenda-label">Sesi Konferensi</h3>
                    @forelse ($conferenceSessions as $item)
                        <div class="ps-agenda-row">
                            <div>
                                <strong>{{ $item->title }}</strong>
                                <small>{{ $item->day_label }} &middot; {{ $item->schedule_time }} &middot; {{ $item->location }}</small>
                            </div>
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <form method="POST" action="{{ route('portal.peserta.itineraries.toggle', $item) }}">
                                    @csrf
                                    <button type="submit" class="ps-check-btn {{ $item->is_selected ? 'is-on' : '' }}">
                                        {{ $item->is_selected ? '✓ Terpilih' : '+ Pilih' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('portal.peserta.itineraries.destroy', $item) }}" onsubmit="return confirm('Hapus agenda ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p style="margin: 0; font-size: 13px; color: var(--ed-muted);">Belum ada sesi konferensi yang dibuka panitia untuk akun ini.</p>
                    @endforelse
                </div>

                <div class="ps-agenda-section">
                    <h3 class="ps-agenda-label">Program Kunjungan Budaya Bali</h3>
                    @forelse ($additionalPrograms as $item)
                        <div class="ps-agenda-row">
                            <div>
                                <strong>{{ $item->title }}</strong>
                                <small>{{ $item->day_label }} &middot; {{ $item->schedule_time }} &middot; {{ $item->location }}</small>
                            </div>
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <form method="POST" action="{{ route('portal.peserta.itineraries.toggle', $item) }}">
                                    @csrf
                                    <button type="submit" class="ps-check-btn {{ $item->is_selected ? 'is-on' : '' }}">
                                        {{ $item->is_selected ? '✓ Masuk Rencana' : '+ Ikut' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('portal.peserta.itineraries.destroy', $item) }}" onsubmit="return confirm('Hapus agenda ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p style="margin: 0; font-size: 13px; color: var(--ed-muted);">Belum ada program kunjungan tambahan yang terdaftar.</p>
                    @endforelse
                </div>
            </section>
        </div>

    {{-- =====================================================================
         TAB 6: PROFIL & FOTO SAYA
         ===================================================================== --}}
    @elseif ($tab === 'profil')
        @php
            $me = auth()->user();
            $myAvatar = $me->avatarUrl();
            $myInitials = collect(explode(' ', trim((string) $me->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
        @endphp
        <div class="ps-narrow">
            <section class="ed-panel">
                <div class="ed-panel-head">
                    <div>
                        <h2 class="ed-panel-title">Foto Profil &amp; Identitas Akun</h2>
                        <p class="ed-panel-sub">Foto yang diunggah akan tampil di portal dan otomatis digunakan pada kartu Speaker / Komite publik jika Anda sudah di-ACC &amp; Show.</p>
                    </div>
                </div>
                <div class="ed-panel-body">
                    <form method="POST" action="{{ route('portal.peserta.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div style="display: flex; align-items: center; gap: 18px; margin-bottom: 20px; padding: 14px 16px; border: 1px solid var(--ed-rule); border-radius: 12px; background: var(--ed-canvas);">
                            <div id="ps-avatar-preview" style="width: 72px; height: 72px; border-radius: 50%; overflow: hidden; background: var(--ed-brand, #16325C); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 600; flex-shrink: 0;">
                                @if ($myAvatar)
                                    <img src="{{ $myAvatar }}" alt="{{ $me->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    {{ $myInitials ?: 'P' }}
                                @endif
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <label for="ps-photo-input" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Unggah Foto Profil Baru</label>
                                <input id="ps-photo-input" type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" style="font-size: 13px;">
                                <p style="margin: 5px 0 0; font-size: 12px; color: var(--ed-muted);">Format JPG, PNG, atau WEBP (maks. 2 MB). Disarankan rasio 1:1 (persegi).</p>
                                @if ($myAvatar)
                                    <label style="display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; font-size: 12.5px; color: #b42318; cursor: pointer;">
                                        <input type="checkbox" name="remove_photo" value="1" style="width: auto;"> Hapus foto profil saat ini
                                    </label>
                                @endif
                            </div>
                        </div>

                        <div class="ed-form-grid">
                            <div class="ed-field">
                                <label>Nama Lengkap &amp; Gelar</label>
                                <input name="name" value="{{ old('name', $me->name) }}" required>
                            </div>
                            <div class="ed-field">
                                <label>Email Login</label>
                                <input value="{{ $me->email }}" disabled style="opacity: 0.7;">
                            </div>
                            <div class="ed-field">
                                <label>Kata Sandi Baru (Opsional)</label>
                                <input name="password" type="password" minlength="6" placeholder="Kosongkan jika tidak ingin mengganti">
                            </div>
                            <div class="ed-field">
                                <label>Konfirmasi Kata Sandi Baru</label>
                                <input name="password_confirmation" type="password" minlength="6" placeholder="Ulangi kata sandi baru">
                            </div>
                        </div>

                        <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--ed-rule); display: flex; justify-content: flex-end;">
                            <button type="submit" class="ed-btn ed-btn-primary">Simpan Profil</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    @endif
@endsection

@push('portal_scripts')
<script>
    (function () {
        const panel = document.getElementById('new-abstract-panel');
        const toggleTop = document.getElementById('toggle-abstract-drawer');
        const openBtns = document.querySelectorAll('[data-open-abstract-form]');
        const closeBtns = document.querySelectorAll('[data-close-abstract-form]');

        const setOpen = (show) => {
            if (!panel) return;
            panel.style.display = show ? 'block' : 'none';
            if (show) {
                panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        };

        if (toggleTop) {
            toggleTop.addEventListener('click', () => setOpen(panel.style.display === 'none'));
        }
        openBtns.forEach((btn) => btn.addEventListener('click', () => setOpen(true)));
        closeBtns.forEach((btn) => btn.addEventListener('click', () => setOpen(false)));

        const absTextarea = document.getElementById('abs-text');
        const wordOut = document.getElementById('ps-word-count');
        if (absTextarea && wordOut) {
            const recount = () => {
                const words = absTextarea.value.trim().split(/\s+/).filter(Boolean).length;
                wordOut.textContent = words + ' kata (anjuran 150–250 kata)';
            };
            absTextarea.addEventListener('input', recount);
            recount();
        }

        document.querySelectorAll('[data-copy-amount]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const raw = btn.getAttribute('data-copy-amount');
                try {
                    await navigator.clipboard.writeText(raw);
                    const original = btn.textContent;
                    btn.textContent = 'Tersalin';
                    setTimeout(() => { btn.textContent = original; }, 1600);
                } catch (_) {
                    btn.textContent = raw;
                }
            });
        });

        const photoInput = document.getElementById('ps-photo-input');
        const photoPreview = document.getElementById('ps-avatar-preview');
        if (photoInput && photoPreview) {
            photoInput.addEventListener('change', () => {
                const file = photoInput.files && photoInput.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (e) => {
                    photoPreview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="width:100%;height:100%;object-fit:cover;">';
                };
                reader.readAsDataURL(file);
            });
        }

        const proofInput = document.getElementById('pay-proof-file');
        const proofPreview = document.getElementById('pay-proof-preview');
        if (proofInput && proofPreview) {
            proofInput.addEventListener('change', () => {
                const file = proofInput.files && proofInput.files[0];
                if (!file) return;
                proofPreview.style.display = 'block';
                if (file.type === 'application/pdf') {
                    proofPreview.innerHTML = '<span style="font-size:12.5px; color:var(--ed-brand); font-weight:600;">PDF siap diunggah: ' + file.name + '</span>';
                    return;
                }
                const reader = new FileReader();
                reader.onload = (e) => {
                    proofPreview.innerHTML = '<div style="display:inline-flex;align-items:center;gap:10px;"><img src="' + e.target.result + '" alt="Preview bukti" style="width:64px;height:64px;object-fit:cover;border-radius:8px;border:1px solid var(--ed-rule);"><span style="font-size:12.5px;color:#157347;font-weight:500;">' + file.name + ' siap diunggah</span></div>';
                };
                reader.readAsDataURL(file);
            });
        }
    })();
</script>
@endpush
