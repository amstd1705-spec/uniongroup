@php
    $invTone = fn (string $status): string => match ($status) {
        \App\Models\PaymentInvoice::STATUS_VERIFIED => 'is-ok',
        \App\Models\PaymentInvoice::STATUS_PENDING_VERIFICATION => 'is-warn',
        \App\Models\PaymentInvoice::STATUS_REJECTED => 'is-err',
        default => '',
    };
@endphp

@forelse ($invoices as $inv)
    @php
        $tone = $invTone($inv->status);
    @endphp
    <div class="adm-row">
        <div class="adm-row-main">
            <div class="adm-row-top">
                <span class="ed-code">{{ $inv->invoice_number }}</span>
                <span class="ed-code" style="color: var(--ed-brass); font-weight: 600;">Kode +{{ $inv->formattedUniqueCode() }}</span>
                <span class="ed-status {{ $tone }}">
                    <span class="ed-dot {{ $tone }}" aria-hidden="true"></span>
                    {{ $inv->statusLabel() }}
                </span>
            </div>
            <div class="adm-row-title">
                {{ $inv->payer_name }}
                <span class="adm-row-sub-inline">&middot; {{ $inv->categoryLabel() }}</span>
            </div>
            <div class="adm-row-meta">
                <span>{{ $inv->payer_email }}</span>
                @if ($inv->phone_whatsapp)<span>WA {{ $inv->phone_whatsapp }}</span>@endif
                @if ($inv->affiliation)<span>{{ $inv->affiliation }}</span>@endif
                @if ($inv->transfer_reference)
                    <span><strong>Ref:</strong> {{ $inv->transfer_reference }} ({{ $inv->transfer_date?->format('d M Y') }})</span>
                @endif
            </div>
            @if ($inv->proofUrl())
                <div style="margin-top: 8px; display: flex; align-items: center; gap: 10px;">
                    @if (! $inv->isProofPdf())
                        <a href="{{ $inv->proofUrl() }}" target="_blank" rel="noopener">
                            <img src="{{ $inv->proofUrl() }}" alt="Bukti transfer {{ $inv->invoice_number }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: 7px; border: 1px solid var(--ed-rule); display: block;">
                        </a>
                    @endif
                    <a href="{{ $inv->proofUrl() }}" target="_blank" rel="noopener" class="ed-btn ed-btn-ghost ed-btn-sm">
                        Lihat Bukti Transfer {{ $inv->isProofPdf() ? '(PDF)' : '' }} ↗
                    </a>
                </div>
            @endif
            @if ($inv->proof_note)
                <p class="adm-row-note"><strong>Catatan Pembayar:</strong> {{ $inv->proof_note }}</p>
            @endif
            @if ($inv->finance_notes)
                <p class="adm-row-note" style="border-left-color: var(--ed-brand);"><strong>Catatan Keuangan:</strong> {{ $inv->finance_notes }}</p>
            @endif
        </div>

        <div class="adm-row-side">
            <div class="adm-amount">{{ $inv->formattedTotalIdr() }}</div>
            <span class="ed-hint">Dasar {{ $inv->formattedBaseIdr() }}</span>

            <div class="adm-actions">
                <details class="adm-action-pop">
                    <summary class="ed-btn ed-btn-ghost ed-btn-sm">Detail</summary>
                    <div class="adm-pop-form adm-detail-pop">
                        <dl class="adm-dl">
                            <dt>Invoice</dt><dd>{{ $inv->invoice_number }}</dd>
                            <dt>Pembayar</dt><dd>{{ $inv->payer_name }}</dd>
                            <dt>Email</dt><dd>{{ $inv->payer_email }}</dd>
                            @if ($inv->phone_whatsapp)<dt>WhatsApp</dt><dd>{{ $inv->phone_whatsapp }}</dd>@endif
                            @if ($inv->affiliation)<dt>Institusi</dt><dd>{{ $inv->affiliation }}</dd>@endif
                            <dt>Kategori</dt><dd>{{ $inv->categoryLabel() }}</dd>
                            <dt>Metode</dt><dd>{{ $inv->paymentMethodLabel() }}</dd>
                            <dt>Nominal Total</dt><dd><strong>{{ $inv->formattedTotalIdr() }}</strong> (kode +{{ $inv->formattedUniqueCode() }})</dd>
                            <dt>Status</dt><dd>{{ $inv->statusLabel() }}</dd>
                            @if ($inv->transfer_reference)<dt>Ref Transfer</dt><dd>{{ $inv->transfer_reference }} ({{ $inv->transfer_date?->format('d M Y') }})</dd>@endif
                            @if ($inv->proof_note)<dt>Catatan Pembayar</dt><dd style="overflow-wrap: anywhere;">{{ $inv->proof_note }}</dd>@endif
                            @if ($inv->finance_notes)<dt>Catatan Keuangan</dt><dd style="overflow-wrap: anywhere;">{{ $inv->finance_notes }}</dd>@endif
                            @if ($inv->proofUrl())<dt>Bukti Transfer</dt><dd><a href="{{ $inv->proofUrl() }}" target="_blank" rel="noopener" style="color: var(--ed-brand); font-weight: 600;">Buka File Bukti ↗</a></dd>@endif
                        </dl>
                    </div>
                </details>

                @if ($inv->status !== \App\Models\PaymentInvoice::STATUS_VERIFIED)
                    <details class="adm-action-pop">
                        <summary class="ed-btn ed-btn-primary ed-btn-sm">✓ Verifikasi Lunas</summary>
                        <form method="POST" action="{{ route($verifyRoute, $inv) }}" class="adm-pop-form">
                            @csrf
                            <div class="ed-field">
                                <label>Catatan Verifikasi (Opsional)</label>
                                <input type="text" name="finance_notes" placeholder="Mutasi cocok dengan kode unik {{ $inv->formattedUniqueCode() }}">
                            </div>
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Konfirmasi Lunas</button>
                        </form>
                    </details>

                    <details class="adm-action-pop">
                        <summary class="ed-btn ed-btn-subtle ed-btn-sm">Tolak</summary>
                        <form method="POST" action="{{ route($rejectRoute, $inv) }}" class="adm-pop-form">
                            @csrf
                            <div class="ed-field">
                                <label>Alasan Penolakan</label>
                                <input type="text" name="finance_notes" required placeholder="Nominal / referensi belum ditemukan di mutasi">
                            </div>
                            <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm" style="width: 100%; margin-top: 8px; color: var(--ed-err); border-color: #E7B8B8;">Kirim Penolakan</button>
                        </form>
                    </details>
                @endif

                <form method="POST" action="{{ route($destroyRoute, $inv) }}" onsubmit="return confirm('Hapus tagihan {{ $inv->invoice_number }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm" title="Hapus tagihan">Hapus</button>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="ed-panel-body" style="color: var(--ed-muted); font-size: 13.5px;">
        {{ $emptyMessage }}
    </div>
@endforelse
