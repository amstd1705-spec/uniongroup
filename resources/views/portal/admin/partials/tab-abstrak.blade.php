@php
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

<div id="admin-new-abstract" class="ed-panel" style="display: none; margin-bottom: 20px;">
    <div class="ed-panel-head">
        <h2 class="ed-panel-title">Tambah Abstrak Secara Manual</h2>
        <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-new-abstract">Tutup</button>
    </div>
    <div class="ed-panel-body">
        <form method="POST" action="{{ route('portal.admin.abstracts.store') }}" id="admin-abstract-form">
            @csrf
            <input type="hidden" name="user_id" id="abs-user-id" value="">
            <div class="ed-form-grid">
                <div class="ed-field ed-field-full">
                    <label for="abs-user-picker">Pilih Otomatis dari Peserta Terdaftar (Opsional)</label>
                    <select id="abs-user-picker">
                        <option value="">— Input manual (peserta baru) —</option>
                        @foreach (collect($userDirectory ?? [])->where('role', \App\Models\User::ROLE_PESERTA) as $uItem)
                            <option
                                value="{{ $uItem['id'] }}"
                                data-name="{{ $uItem['name'] }}"
                                data-email="{{ $uItem['email'] }}"
                                data-phone="{{ $uItem['phone'] }}"
                                data-affiliation="{{ $uItem['affiliation'] }}"
                                data-track="{{ $uItem['track'] }}"
                            >{{ $uItem['name'] }}{{ $uItem['affiliation'] ? ' — ' . $uItem['affiliation'] : '' }} ({{ $uItem['email'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="ed-field"><label>Nama Speaker / Penulis Utama</label><input name="author_name" id="abs-author-name" required></div>
                <div class="ed-field"><label>Email Penulis</label><input name="author_email" id="abs-author-email" type="email" required></div>
                <div class="ed-field"><label>WhatsApp</label><input name="phone_whatsapp" id="abs-phone" required placeholder="+62 812-..."></div>
                <div class="ed-field"><label>Institusi / Afiliasi</label><input name="affiliation" id="abs-affiliation" required></div>
                <div class="ed-field">
                    <label>Jalur Riset (Track)</label>
                    <select name="track" id="abs-track" required>
                        @foreach ($tracks as $tVal => $tLabel)
                            <option value="{{ $tVal }}">{{ $tLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="ed-field">
                    <label>Format Presentasi</label>
                    <select name="presentation_format" required>
                        @foreach ($formats as $fKey => $fLabel)
                            <option value="{{ $fKey }}">{{ $fLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="ed-field"><label>Rekan Penulis (Opsional · pisahkan dengan koma)</label><input name="co_authors" placeholder="Contoh: Putu Mahendra, Sari Dewi"></div>
                <div class="ed-field">
                    <label>Tugaskan Reviewer (Opsional)</label>
                    <select name="reviewer_id">
                        <option value="">— Menunggu penugasan —</option>
                        @foreach ($reviewers as $rev)
                            <option value="{{ $rev->id }}">{{ $rev->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="ed-field ed-field-full"><label>Judul Presentasi</label><input name="title" required></div>
                <div class="ed-field ed-field-full"><label>Isi Abstrak</label><textarea name="abstract_text" rows="4" required></textarea></div>
                <div class="ed-field ed-field-full"><label>Kata Kunci (Opsional)</label><input name="keywords"></div>
            </div>
            <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Abstrak</button>
            </div>
        </form>
        <script>
            (function () {
                const picker = document.getElementById('abs-user-picker');
                if (!picker) return;
                picker.addEventListener('change', function () {
                    const opt = picker.options[picker.selectedIndex];
                    document.getElementById('abs-user-id').value = opt && opt.value ? opt.value : '';
                    if (!opt || !opt.value) return;
                    document.getElementById('abs-author-name').value = opt.dataset.name || '';
                    document.getElementById('abs-author-email').value = opt.dataset.email || '';
                    document.getElementById('abs-phone').value = opt.dataset.phone || '';
                    document.getElementById('abs-affiliation').value = opt.dataset.affiliation || '';
                    if (opt.dataset.track) {
                        document.getElementById('abs-track').value = opt.dataset.track;
                    }
                });
            })();
        </script>
    </div>
</div>

<div class="rv-toolbar">
    <nav class="rv-tabs" aria-label="Filter status abstrak">
        <a href="{{ route('portal.admin', ['tab' => 'abstrak']) }}" class="{{ $statusFilter === '' ? 'is-active' : '' }}">Semua ({{ $stats['abstracts_total'] }})</a>
        <a href="{{ route('portal.admin', ['tab' => 'abstrak', 'status' => 'submitted']) }}" class="{{ $statusFilter === 'submitted' ? 'is-active' : '' }}">Tunggu Admin ({{ $stats['awaiting_assign'] }})</a>
        <a href="{{ route('portal.admin', ['tab' => 'abstrak', 'status' => 'under_review']) }}" class="{{ $statusFilter === 'under_review' ? 'is-active' : '' }}">Direview</a>
        <a href="{{ route('portal.admin', ['tab' => 'abstrak', 'status' => 'reviewed']) }}" class="{{ $statusFilter === 'reviewed' ? 'is-active' : '' }}">Tunggu OK ({{ $stats['awaiting_approval'] }})</a>
        <a href="{{ route('portal.admin', ['tab' => 'abstrak', 'status' => 'accepted']) }}" class="{{ $statusFilter === 'accepted' ? 'is-active' : '' }}">Diterima ({{ $stats['accepted_total'] }})</a>
    </nav>

    <form method="GET" action="{{ route('portal.admin') }}" class="adm-search-form">
        <input type="hidden" name="tab" value="abstrak">
        @if ($statusFilter !== '')<input type="hidden" name="status" value="{{ $statusFilter }}">@endif
        <select name="track" class="rv-select" onchange="this.form.submit()">
            <option value="">Semua Track</option>
            @foreach ($tracks as $tVal => $tLabel)
                <option value="{{ $tVal }}" {{ $trackFilter === $tVal ? 'selected' : '' }}>{{ $tLabel }}</option>
            @endforeach
        </select>
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari kode, judul, speaker..." class="adm-search-input">
        <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Cari</button>
    </form>
</div>

<section class="ed-panel">
    @forelse ($submissions as $sub)
        @php
            $tone = $absTone($sub->status);
            $rev = $sub->latestReview;
            $sched = $sub->presentationSchedule;
            $matchedRoom = $sched?->room ?? $rooms->firstWhere('track', $sub->track) ?? $rooms->first();
        @endphp
        <article class="adm-row">
            <div class="adm-row-main">
                <div class="adm-row-top">
                    <span class="ed-code">{{ $sub->code }}</span>
                    <span class="ed-status {{ $tone }}">
                        <span class="ed-dot {{ $tone }}" aria-hidden="true"></span>
                        {{ $sub->statusLabel() }}
                    </span>
                    @if ($sched)
                        <span class="ed-code" style="color: var(--ed-brand); font-weight: 600;">
                            {{ $sched->room?->name }} &middot; {{ $sched->formattedDate() }} ({{ $sched->formattedTimeRange() }})
                        </span>
                    @endif
                    @if ($sub->status === \App\Models\AbstractSubmission::STATUS_ACCEPTED)
                        <span class="ed-status {{ $sub->is_published_public ? 'is-ok' : '' }}">
                            <span class="ed-dot {{ $sub->is_published_public ? 'is-ok' : '' }}"></span>
                            {{ $sub->is_published_public ? 'Show di Website' : 'Hide (Internal)' }}
                        </span>
                    @endif
                </div>
                <h3 class="ps-paper-title" style="font-size: 17.5px; margin: 4px 0 6px;">{{ $sub->title }}</h3>
                <div class="adm-row-meta">
                    <span><strong>{{ $sub->author_name }}</strong> ({{ $sub->affiliation }})</span>
                    <span>WA {{ $sub->phone_whatsapp }}</span>
                    <span>{{ $sub->track }}</span>
                    <span>Reviewer: <strong>{{ $sub->reviewer?->name ?? 'Belum ditugaskan' }}</strong></span>
                </div>

                @if ($rev && $rev->isCompleted())
                    <div class="adm-row-note" style="border-left-color: var(--ed-info);">
                        <strong>Review: {{ $rev->recommendationLabel() }} ({{ number_format((float) $rev->averageScore(), 1) }} / 5.0)</strong>
                        {{ $rev->comments_for_author }}
                        @if ($rev->confidential_notes)
                            <div style="margin-top: 3px; color: var(--ed-muted);"><em>Catatan rahasia:</em> {{ $rev->confidential_notes }}</div>
                        @endif
                    </div>
                @endif

                <details class="ps-paper-details">
                    <summary>Lihat teks abstrak</summary>
                    <p>{{ $sub->abstract_text }}</p>
                </details>
            </div>

            <div class="adm-row-side">
                <div class="adm-actions">
                    {{-- 1. Assign Reviewer --}}
                    @if (in_array($sub->status, [\App\Models\AbstractSubmission::STATUS_SUBMITTED, \App\Models\AbstractSubmission::STATUS_UNDER_REVIEW, \App\Models\AbstractSubmission::STATUS_REVISION_REQUIRED], true))
                        <details class="adm-action-pop">
                            <summary class="ed-btn ed-btn-ghost ed-btn-sm">Tugaskan Reviewer</summary>
                            <form method="POST" action="{{ route('portal.admin.abstracts.assign', $sub) }}" class="adm-pop-form">
                                @csrf
                                <div class="ed-field">
                                    <label>Pilih Reviewer</label>
                                    <select name="reviewer_id" required>
                                        @foreach ($reviewers as $rUser)
                                            <option value="{{ $rUser->id }}" {{ (int) $sub->reviewer_id === (int) $rUser->id ? 'selected' : '' }}>{{ $rUser->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Tugaskan</button>
                            </form>
                        </details>
                    @endif

                    {{-- 2. Super Admin Final Decision (OK / Revision / Reject) + Auto-Schedule --}}
                    @if (in_array($sub->status, [\App\Models\AbstractSubmission::STATUS_REVIEWED, \App\Models\AbstractSubmission::STATUS_UNDER_REVIEW, \App\Models\AbstractSubmission::STATUS_REVISION_REQUIRED], true))
                        <details class="adm-action-pop">
                            <summary class="ed-btn ed-btn-primary ed-btn-sm">✓ Persetujuan OK</summary>
                            <form method="POST" action="{{ route('portal.admin.abstracts.decide', $sub) }}" class="adm-pop-form">
                                @csrf
                                <div class="ed-field">
                                    <label>Keputusan Final Super Admin</label>
                                    <select name="decision" required>
                                        <option value="accepted">OK · Setujui &amp; Auto-Jadwalkan Ruangan</option>
                                        <option value="revision_required">Minta Revisi</option>
                                        <option value="rejected">Tolak Naskah</option>
                                    </select>
                                    <span class="ed-hint">Jika OK, speaker otomatis mendapat ruangan sesuai track &amp; slot 10 menit berikutnya.</span>
                                </div>
                                <div class="ed-field" style="margin-top: 8px;">
                                    <label style="display: inline-flex; align-items: center; gap: 7px; cursor: pointer;">
                                        <input type="checkbox" name="is_published_public" value="1" style="width: auto;" checked>
                                        Langsung Show di website publik
                                    </label>
                                </div>
                                <div class="ed-field" style="margin-top: 8px;">
                                    <label>Catatan Super Admin (Opsional)</label>
                                    <textarea name="super_admin_notes" rows="2">{{ $sub->super_admin_notes }}</textarea>
                                </div>
                                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan Keputusan</button>
                            </form>
                        </details>
                    @endif

                    {{-- 3. Show / Hide Toggle on Public Speakers & Program Pages --}}
                    @if ($sub->status === \App\Models\AbstractSubmission::STATUS_ACCEPTED)
                        <form method="POST" action="{{ route('portal.admin.abstracts.visibility', $sub) }}">
                            @csrf
                            <button type="submit" class="ed-btn {{ $sub->is_published_public ? 'ed-btn-primary' : 'ed-btn-ghost' }} ed-btn-sm" title="Tampilkan atau sembunyikan speaker ini di website publik">
                                {{ $sub->is_published_public ? 'Show (Publik) · Klik Hide' : 'Hide · Klik Show' }}
                            </button>
                        </form>
                    @endif

                    {{-- 4. Detail Speaker & Paper --}}
                    <details class="adm-action-pop">
                        <summary class="ed-btn ed-btn-ghost ed-btn-sm">Detail</summary>
                        <div class="adm-pop-form adm-detail-pop">
                            <dl class="adm-dl">
                                <dt>Kode</dt><dd>{{ $sub->code }}</dd>
                                <dt>Speaker</dt><dd>{{ $sub->author_name }}</dd>
                                <dt>Email</dt><dd>{{ $sub->author_email }}</dd>
                                <dt>WhatsApp</dt><dd>{{ $sub->phone_whatsapp ?: '—' }}</dd>
                                <dt>Institusi</dt><dd>{{ $sub->affiliation }}</dd>
                                @if ($sub->co_authors)<dt>Rekan Penulis</dt><dd>{{ $sub->co_authors }}</dd>@endif
                                <dt>Track</dt><dd>{{ $sub->track }}</dd>
                                <dt>Format</dt><dd>{{ $sub->formatLabel() }}</dd>
                                <dt>Status</dt><dd>{{ $sub->statusLabel() }} · {{ $sub->is_published_public ? 'Show' : 'Hide' }}</dd>
                                @if ($sched)<dt>Jadwal</dt><dd>{{ $sched->room?->name }} · {{ $sched->formattedDate() }} ({{ $sched->formattedTimeRange() }})</dd>@endif
                                <dt>Judul</dt><dd style="overflow-wrap: anywhere;">{{ $sub->title }}</dd>
                                <dt>Abstrak</dt><dd style="overflow-wrap: anywhere; max-height: 150px; overflow-y: auto;">{{ $sub->abstract_text }}</dd>
                            </dl>
                        </div>
                    </details>

                    {{-- 4b. Edit Speaker & Paper Metadata --}}
                    <details class="adm-action-pop">
                        <summary class="ed-btn ed-btn-ghost ed-btn-sm">Edit</summary>
                        <form method="POST" action="{{ route('portal.admin.abstracts.update', $sub) }}" class="adm-pop-form" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <div class="ed-field">
                                <label>Foto Profil Speaker (JPG/PNG/WEBP)</label>
                                <input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" style="font-size: 12px;">
                            </div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Nama Speaker</label><input name="author_name" value="{{ $sub->author_name }}" required></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Institusi / Afiliasi</label><input name="affiliation" value="{{ $sub->affiliation }}" required></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Rekan Penulis (pisahkan dengan koma)</label><input name="co_authors" value="{{ $sub->co_authors }}" placeholder="Contoh: Putu Mahendra, Sari Dewi"></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>WhatsApp</label><input name="phone_whatsapp" value="{{ $sub->phone_whatsapp }}" required></div>
                            <div class="ed-field" style="margin-top: 8px;">
                                <label>Track</label>
                                <select name="track" required>
                                    @foreach ($tracks as $tVal => $tLabel)
                                        <option value="{{ $tVal }}" {{ $sub->track === $tVal ? 'selected' : '' }}>{{ $tLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Judul Presentasi</label><textarea name="title" rows="2" required>{{ $sub->title }}</textarea></div>
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan Perubahan</button>
                        </form>
                    </details>

                    {{-- 5. Schedule into Room (if accepted) --}}
                    @if ($sub->status === \App\Models\AbstractSubmission::STATUS_ACCEPTED)
                        <details class="adm-action-pop">
                            <summary class="ed-btn ed-btn-ghost ed-btn-sm">{{ $sched ? 'Ubah Jadwal' : 'Jadwalkan Ruangan' }}</summary>
                            <form method="POST" action="{{ route('portal.admin.schedules.store') }}" class="adm-pop-form">
                                @csrf
                                <input type="hidden" name="abstract_submission_id" value="{{ $sub->id }}">
                                <div class="ed-field">
                                    <label>Ruangan</label>
                                    <select name="conference_room_id" required>
                                        @foreach ($rooms as $rm)
                                            <option value="{{ $rm->id }}" {{ $matchedRoom && $matchedRoom->id === $rm->id ? 'selected' : '' }}>{{ $rm->name }} ({{ \Illuminate\Support\Str::limit($rm->track, 32) }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="ed-field" style="margin-top: 8px;">
                                    <label>Tanggal</label>
                                    <input type="date" name="presentation_date" value="{{ $sched?->presentation_date?->toDateString() ?? \App\Models\SiteSetting::getValue('conference_start_date', '2027-08-19') }}" required>
                                </div>
                                <div class="ed-form-grid" style="margin-top: 8px; gap: 8px;">
                                    <div class="ed-field"><label>Mulai</label><input type="time" name="start_time" value="{{ $sched ? \Carbon\Carbon::parse($sched->start_time)->format('H:i') : '08:00' }}" required></div>
                                    <div class="ed-field"><label>Selesai</label><input type="time" name="end_time" value="{{ $sched ? \Carbon\Carbon::parse($sched->end_time)->format('H:i') : '08:10' }}" required></div>
                                </div>
                                <div class="ed-field" style="margin-top: 8px;">
                                    <label>Label Sesi</label>
                                    <input type="text" name="session_label" value="{{ $sched?->session_label ?? 'Sesi 1 · Pagi' }}">
                                </div>
                                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan Jadwal</button>
                            </form>
                        </details>
                    @endif

                    <form method="POST" action="{{ route('portal.admin.abstracts.destroy', $sub) }}" onsubmit="return confirm('Hapus abstrak {{ $sub->code }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="ed-panel-body" style="color: var(--ed-muted);">Tidak ada abstrak pada filter ini.</div>
    @endforelse
</section>
