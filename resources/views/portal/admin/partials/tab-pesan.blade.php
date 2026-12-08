<div class="rv-toolbar" style="flex-wrap: wrap; gap: 10px;">
    <nav class="rv-tabs" aria-label="Filter status pesan">
        <a href="{{ route('portal.admin', array_filter(['tab' => 'pesan', 'type' => $typeFilter, 'q' => $search ?? ''])) }}" class="{{ $statusFilter === '' ? 'is-active' : '' }}">Semua ({{ $stats['enquiries_total'] }})</a>
        <a href="{{ route('portal.admin', array_filter(['tab' => 'pesan', 'type' => $typeFilter, 'status' => 'new', 'q' => $search ?? ''])) }}" class="{{ $statusFilter === 'new' ? 'is-active' : '' }}">Baru ({{ $stats['enquiries_new'] }})</a>
        <a href="{{ route('portal.admin', array_filter(['tab' => 'pesan', 'type' => $typeFilter, 'status' => 'in_progress', 'q' => $search ?? ''])) }}" class="{{ $statusFilter === 'in_progress' ? 'is-active' : '' }}">Diproses</a>
        <a href="{{ route('portal.admin', array_filter(['tab' => 'pesan', 'type' => $typeFilter, 'status' => 'resolved', 'q' => $search ?? ''])) }}" class="{{ $statusFilter === 'resolved' ? 'is-active' : '' }}">Selesai</a>
    </nav>

    <form method="GET" action="{{ route('portal.admin') }}" class="adm-search-form">
        <input type="hidden" name="tab" value="pesan">
        @if ($statusFilter !== '')<input type="hidden" name="status" value="{{ $statusFilter }}">@endif
        <select name="type" onchange="this.form.submit()" class="rv-select" style="max-width: 200px;">
            <option value="">Semua Kategori Form</option>
            @foreach ($enquiryTypes as $tKey => $tLabel)
                <option value="{{ $tKey }}" {{ $typeFilter === $tKey ? 'selected' : '' }}>{{ $tLabel }}</option>
            @endforeach
        </select>
        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Cari pengirim, email, subjek..." class="adm-search-input">
        <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Cari</button>
        @if (($search ?? '') !== '' || $typeFilter !== '')
            <a href="{{ route('portal.admin', array_filter(['tab' => 'pesan', 'status' => $statusFilter])) }}" class="ed-btn ed-btn-subtle ed-btn-sm">Reset</a>
        @endif
    </form>
</div>

<section class="ed-panel">
    @forelse ($enquiries as $enq)
        @php
            $enqTone = match ($enq->status) {
                \App\Models\PublicEnquiry::STATUS_RESOLVED => 'is-ok',
                \App\Models\PublicEnquiry::STATUS_IN_PROGRESS => 'is-info',
                default => 'is-warn',
            };
            $destinations = is_array($enq->metadata['destinations'] ?? null) ? $enq->metadata['destinations'] : [];
            $partnerRole = $enq->metadata['partner_role'] ?? null;
            $viewerMode = $enq->metadata['viewer_mode'] ?? null;
            $logoUrl = $enq->logoUrl();
        @endphp
        <article class="adm-row">
            <div class="adm-row-main">
                <div class="adm-row-top">
                    <span class="ed-code">{{ $enq->typeLabel() }}</span>
                    <span class="ed-status {{ $enqTone }}"><span class="ed-dot {{ $enqTone }}"></span>{{ $enq->statusLabel() }}</span>
                    <span style="font-size: 12px; color: var(--ed-muted);">{{ $enq->created_at?->format('d M Y, H:i') }}</span>
                </div>
                <div class="adm-row-title">
                    {{ $enq->name ?: ($enq->email ?: 'Pengunjung') }}
                    @if ($enq->subject)
                        <span class="adm-row-sub-inline">&middot; {{ $enq->subject }}</span>
                    @endif
                </div>
                <div class="adm-row-meta">
                    @if ($enq->email)<span>{{ $enq->email }}</span>@endif
                    @if ($enq->phone)<span>WA {{ $enq->phone }}</span>@endif
                    @if ($enq->organisation)<span>{{ $enq->organisation }}</span>@endif
                    @if ($partnerRole)<span>Kategori: {{ $partnerRole }}</span>@endif
                    @if ($viewerMode)<span>Format: {{ $viewerMode }}</span>@endif
                </div>
                @if ($logoUrl)
                    <div style="margin-top: 8px; display: inline-flex; align-items: center; gap: 10px; padding: 6px 10px; border: 1px solid var(--ed-rule); border-radius: 6px; background: #fff;">
                        <img src="{{ $logoUrl }}" alt="Logo {{ $enq->organisation }}" style="height: 36px; max-width: 110px; object-fit: contain;">
                        <a href="{{ $logoUrl }}" target="_blank" rel="noopener noreferrer" style="font-size: 12px; font-weight: 600; color: var(--ed-brand); text-decoration: underline;">Lihat Logo / Foto ↗</a>
                    </div>
                @endif
                @if (! empty($destinations))
                    <p class="adm-row-note"><strong>Destinasi pilihan:</strong> {{ implode(', ', $destinations) }}</p>
                @endif
                @if ($enq->message)
                    <p class="adm-row-note">{{ $enq->message }}</p>
                @endif
                @if ($enq->admin_notes)
                    <p class="adm-row-note" style="color: var(--ed-brand, #16325C);"><strong>Catatan Admin:</strong> {{ $enq->admin_notes }}</p>
                @endif
            </div>

            <div class="adm-row-side">
                <div class="adm-actions">
                    @if (in_array($enq->enquiry_type, ['partner', 'host', 'co-host'], true) && $enq->status !== \App\Models\PublicEnquiry::STATUS_RESOLVED)
                        <form method="POST" action="{{ route('portal.admin.enquiries.publish-partner', $enq) }}">
                            @csrf
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">✓ Approve &amp; Publish</button>
                        </form>
                        <form method="POST" action="{{ route('portal.admin.enquiries.reject-partner', $enq) }}">
                            @csrf
                            <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Tolak</button>
                        </form>
                    @endif
                    <details class="adm-action-pop">
                        <summary class="ed-btn ed-btn-ghost ed-btn-sm">Detail</summary>
                        <div class="adm-pop-form adm-detail-pop">
                            <dl class="adm-dl">
                                <dt>Kategori</dt><dd>{{ $enq->typeLabel() }}</dd>
                                <dt>Pengirim</dt><dd>{{ $enq->name ?: '—' }}</dd>
                                <dt>Email</dt><dd>{{ $enq->email ?: '—' }}</dd>
                                @if ($enq->phone)<dt>WhatsApp</dt><dd>{{ $enq->phone }}</dd>@endif
                                @if ($enq->organisation)<dt>Institusi</dt><dd>{{ $enq->organisation }}</dd>@endif
                                @if ($enq->subject)<dt>Subjek</dt><dd>{{ $enq->subject }}</dd>@endif
                                @if ($partnerRole)<dt>Kategori Partner</dt><dd>{{ $partnerRole }}</dd>@endif
                                @if ($viewerMode)<dt>Format Kehadiran</dt><dd>{{ $viewerMode }}</dd>@endif
                                @if ($logoUrl)<dt>Logo / Foto</dt><dd><a href="{{ $logoUrl }}" target="_blank" rel="noopener noreferrer" style="color: var(--ed-brand); text-decoration: underline;">Buka lampiran ↗</a></dd>@endif
                                @if (! empty($destinations))<dt>Destinasi</dt><dd>{{ implode(', ', $destinations) }}</dd>@endif
                                @if ($enq->message)<dt>Isi Pesan</dt><dd style="overflow-wrap: anywhere; max-height: 160px; overflow-y: auto;">{{ $enq->message }}</dd>@endif
                                <dt>Status</dt><dd>{{ $enq->statusLabel() }} · {{ $enq->created_at?->format('d M Y, H:i') }}</dd>
                                @if ($enq->admin_notes)<dt>Catatan Admin</dt><dd style="overflow-wrap: anywhere;">{{ $enq->admin_notes }}</dd>@endif
                            </dl>
                        </div>
                    </details>

                    <details class="adm-action-pop">
                        <summary class="ed-btn ed-btn-primary ed-btn-sm">Tindak Lanjut</summary>
                        <form method="POST" action="{{ route('portal.admin.enquiries.update', $enq) }}" class="adm-pop-form">
                            @csrf
                            @method('PATCH')
                            <div class="ed-field">
                                <label>Status</label>
                                <select name="status" required>
                                    @foreach ($enquiryStatuses as $sKey => $sLabel)
                                        <option value="{{ $sKey }}" {{ $enq->status === $sKey ? 'selected' : '' }}>{{ $sLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ed-field" style="margin-top: 8px;">
                                <label>Catatan Tindak Lanjut</label>
                                <textarea name="admin_notes" rows="2" placeholder="Sudah dihubungi via WA / email...">{{ $enq->admin_notes }}</textarea>
                            </div>
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan</button>
                        </form>
                    </details>

                    <form method="POST" action="{{ route('portal.admin.enquiries.destroy', $enq) }}" onsubmit="return confirm('Hapus pesan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="ed-panel-body" style="color: var(--ed-muted); font-size: 13.5px;">
            Belum ada pesan atau permintaan publik masuk. Seluruh formulir di website (Kontak, Usulan Pembicara, Co-Host, Sponsor, Partner, Rencana Wisata, dan Newsletter) otomatis tersimpan ke sini.
        </div>
    @endforelse
</section>
