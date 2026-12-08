@extends('layouts.portal')

@section('title', 'Meja Penilaian Reviewer · ' . \App\Models\SiteSetting::getValue('site_short_name', 'ICSoLT 2027'))
@section('role_workspace', 'Ruang Reviewer')
@section('page_title', $viewMode === 'schedule' ? 'Jadwal Ruangan Paralel' : 'Meja Penilaian Naskah')
@section('page_subtitle', $viewMode === 'schedule' ? 'Daftar alokasi ruangan dan slot waktu presentasi speaker.' : (! empty($reviewerTrack) ? 'Khusus Jalur Riset Anda: ' . $reviewerTrack : 'Evaluasi naskah abstrak dan kirim rekomendasi editorial ke Super Admin.'))

@section('sidebar_nav')
    <p class="ed-nav-group">Penilaian Naskah</p>
    <a class="ed-nav-item {{ $viewMode !== 'schedule' && $filter === 'all' ? 'is-active' : '' }}" href="{{ route('portal.reviewer') }}" title="Semua Naskah ({{ $summary['total'] }})">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
            <span class="ed-nav-label">Semua Naskah</span>
        </span>
        <span class="ed-nav-count">{{ $summary['total'] }}</span>
    </a>
    <a class="ed-nav-item {{ $viewMode !== 'schedule' && $filter === 'pending' ? 'is-active' : '' }}" href="{{ route('portal.reviewer', ['filter' => 'pending']) }}" title="Menunggu Dinilai ({{ $summary['pending'] }})">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            <span class="ed-nav-label">Menunggu Dinilai</span>
        </span>
        @if ($summary['pending'] > 0)
            <span class="ed-nav-count">{{ $summary['pending'] }}</span>
        @endif
    </a>
    <a class="ed-nav-item {{ $viewMode !== 'schedule' && $filter === 'completed' ? 'is-active' : '' }}" href="{{ route('portal.reviewer', ['filter' => 'completed']) }}" title="Selesai Dinilai ({{ $summary['completed'] }})">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            <span class="ed-nav-label">Selesai Dinilai</span>
        </span>
        <span class="ed-nav-count">{{ $summary['completed'] }}</span>
    </a>

    <p class="ed-nav-group">Presentasi</p>
    <a class="ed-nav-item {{ $viewMode === 'schedule' ? 'is-active' : '' }}" href="{{ route('portal.reviewer', ['view' => 'schedule']) }}" title="Jadwal Ruangan ({{ $totalScheduledSlots }})">
        <span class="ed-nav-item-main">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
            <span class="ed-nav-label">Jadwal Ruangan</span>
        </span>
        <span class="ed-nav-count">{{ $totalScheduledSlots }}</span>
    </a>
@endsection

@section('topbar_actions')
    @if ($viewMode === 'schedule')
        <a href="{{ route('portal.reviewer') }}" class="ed-btn ed-btn-ghost ed-btn-sm">← Meja Penilaian</a>
    @else
        <a href="{{ route('portal.reviewer', ['view' => 'schedule']) }}" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Jadwal Ruangan</a>
    @endif
@endsection

@section('content')
    @php
        $statusTone = fn (string $status): string => match ($status) {
            \App\Models\AbstractSubmission::STATUS_ACCEPTED => 'is-ok',
            \App\Models\AbstractSubmission::STATUS_REVIEWED => 'is-info',
            \App\Models\AbstractSubmission::STATUS_UNDER_REVIEW,
            \App\Models\AbstractSubmission::STATUS_SUBMITTED,
            \App\Models\AbstractSubmission::STATUS_REVISION_REQUIRED => 'is-warn',
            \App\Models\AbstractSubmission::STATUS_REJECTED => 'is-err',
            default => '',
        };
    @endphp

    @if ($viewMode === 'schedule')
        {{-- Swiss-style Parallel Room Timetable --}}
        <div class="tt-grid">
            @foreach ($roomsWithSchedules as $room)
                <section class="tt-room">
                    <div class="tt-room-head">
                        <div>
                            <h2>{{ $room->name }}</h2>
                            <p>
                                {{ $room->track }}@if ($room->location) &middot; {{ $room->location }}@endif
                                @if ($room->session_chair)
                                    <br><strong style="color: var(--ed-ink-2);">Session Chair:</strong> {{ $room->session_chair }}
                                @endif
                            </p>
                        </div>
                        <span class="tt-room-count">{{ $room->schedules->count() }} slot</span>
                    </div>

                    @forelse ($room->schedules as $slot)
                        @php
                            $isMyReview = $slot->submission && (int) $slot->submission->reviewer_id === (int) $user->id;
                        @endphp
                        <div class="tt-row {{ $isMyReview ? 'is-mine' : '' }}">
                            <div>
                                <span class="tt-time">{{ $slot->formattedTimeRange() }}</span>
                                <span class="tt-date">{{ $slot->formattedDate() }}</span>
                            </div>
                            <div>
                                <div class="tt-speaker">
                                    <span>{{ $slot->submission?->author_name }}</span>
                                    <span class="ed-code">{{ $slot->submission?->code }}</span>
                                    @if ($isMyReview)
                                        <span class="tt-mine-tag">&middot; Review Anda</span>
                                    @endif
                                </div>
                                <p class="tt-title">{{ \Illuminate\Support\Str::limit($slot->submission?->title ?? '', 90) }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="ed-panel-body" style="font-size: 13px; color: var(--ed-muted);">
                            Belum ada speaker terjadwal di ruangan ini.
                        </div>
                    @endforelse
                </section>
            @endforeach
        </div>
    @else
        {{-- Minimalist Control Toolbar --}}
        <div class="rv-toolbar">
            <div class="rv-metrics">
                <span>Selesai <strong>{{ $summary['completed'] }}/{{ $summary['total'] }}</strong></span>
                <span>Menunggu <strong>{{ $summary['pending'] }}</strong></span>
                @if ($summary['average_score'] !== null)
                    <span>Rata-rata skor <strong>{{ number_format($summary['average_score'], 1) }}</strong> / 5.0</span>
                @endif
            </div>

            <div class="rv-controls">
                <nav class="rv-tabs" aria-label="Filter status naskah">
                    <a href="{{ route('portal.reviewer', array_filter(['track' => $trackFilter, 'q' => $search ?? ''])) }}" class="{{ $filter === 'all' ? 'is-active' : '' }}">Semua</a>
                    <a href="{{ route('portal.reviewer', array_filter(['filter' => 'pending', 'track' => $trackFilter, 'q' => $search ?? ''])) }}" class="{{ $filter === 'pending' ? 'is-active' : '' }}">Menunggu ({{ $summary['pending'] }})</a>
                    <a href="{{ route('portal.reviewer', array_filter(['filter' => 'completed', 'track' => $trackFilter, 'q' => $search ?? ''])) }}" class="{{ $filter === 'completed' ? 'is-active' : '' }}">Selesai ({{ $summary['completed'] }})</a>
                </nav>

                <form method="GET" action="{{ route('portal.reviewer') }}" class="adm-search-form">
                    @if ($filter !== 'all')
                        <input type="hidden" name="filter" value="{{ $filter }}">
                    @endif
                    @if ($tracks->count() > 1)
                        <select name="track" class="rv-select" aria-label="Filter jalur riset" onchange="this.form.submit()">
                            <option value="">Semua jalur riset</option>
                            @foreach ($tracks as $track)
                                <option value="{{ $track }}" {{ $trackFilter === $track ? 'selected' : '' }}>{{ $track }}</option>
                            @endforeach
                        </select>
                    @endif
                    <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Cari kode, judul, penulis..." class="adm-search-input">
                    <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Cari</button>
                    @if (($search ?? '') !== '')
                        <a href="{{ route('portal.reviewer', array_filter(['filter' => $filter !== 'all' ? $filter : null, 'track' => $trackFilter])) }}" class="ed-btn ed-btn-subtle ed-btn-sm">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        @if ($activePaper === null)
            <div class="ed-panel">
                <div class="ed-panel-body">
                    <h2 class="ed-panel-title" style="margin-bottom: 6px;">Belum ada naskah ditugaskan</h2>
                    <p style="margin: 0; color: var(--ed-muted); font-size: 13.5px;">Saat Admin/Super Admin menugaskan abstrak kepada akun Anda, daftar naskah dan rubrik penilaian akan muncul di sini.</p>
                </div>
            </div>
        @else
            <div class="rv-split">
                {{-- Left Queue --}}
                <aside class="rv-list-card" aria-label="Daftar naskah ditugaskan">
                    <div class="rv-list-head">
                        <span>Antrean Naskah</span>
                        <span class="ed-code">{{ $papers->count() }}</span>
                    </div>

                    <div class="rv-list-scroll">
                        @forelse ($papers as $paper)
                            @php
                                $paperReview = $paper->reviews->first();
                                $isSelected = $activePaper && $activePaper->id === $paper->id;
                                $pTone = $statusTone($paper->status);
                            @endphp
                            <a
                                href="{{ route('portal.reviewer', array_filter(['filter' => $filter !== 'all' ? $filter : null, 'track' => $trackFilter ?: null, 'paper' => $paper->id])) }}"
                                class="rv-item {{ $isSelected ? 'is-selected' : '' }}"
                            >
                                <div class="rv-item-top">
                                    <span class="ed-code">{{ $paper->code }}</span>
                                    <span class="ed-status {{ $pTone }}">
                                        <span class="ed-dot {{ $pTone }}" aria-hidden="true"></span>
                                        {{ $paper->statusLabel() }}
                                    </span>
                                </div>
                                <h2 class="rv-item-title">{{ $paper->title }}</h2>
                                <p class="rv-item-sub">
                                    <span>{{ $paper->affiliation }}</span>
                                    @if ($paperReview && $paperReview->isCompleted())
                                        <span class="ed-code">{{ number_format($paperReview->averageScore(), 1) }}/5</span>
                                    @endif
                                </p>
                            </a>
                        @empty
                            <div class="ed-panel-body" style="font-size: 13px; color: var(--ed-muted);">
                                Tidak ada naskah pada filter ini. <a href="{{ route('portal.reviewer') }}" style="color: var(--ed-brand); font-weight: 600;">Tampilkan semua</a>
                            </div>
                        @endforelse
                    </div>
                </aside>

                {{-- Right Reading & Evaluation Document --}}
                @php
                    $activeTone = $statusTone($activePaper->status);
                @endphp
                <article class="rv-doc" aria-label="Detail naskah dan rubrik penilaian">
                    <header class="rv-doc-head">
                        <div class="rv-doc-kicker">
                            <span class="ed-code">{{ $activePaper->code }}</span>
                            <span class="ed-status {{ $activeTone }}">
                                <span class="ed-dot {{ $activeTone }}" aria-hidden="true"></span>
                                {{ $activePaper->statusLabel() }}
                            </span>
                        </div>
                        <h2 class="rv-doc-title">{{ $activePaper->title }}</h2>

                        <dl class="rv-meta">
                            <div>
                                <dt>Penulis Utama</dt>
                                <dd>{{ $activePaper->author_name }}</dd>
                            </div>
                            <div>
                                <dt>Institusi</dt>
                                <dd>{{ $activePaper->affiliation }}</dd>
                            </div>
                            <div>
                                <dt>Jalur Riset</dt>
                                <dd>{{ $activePaper->track }}</dd>
                            </div>
                            <div>
                                <dt>Format</dt>
                                <dd>{{ $activePaper->formatLabel() }} &middot; {{ $activePaper->wordCount() }} kata</dd>
                            </div>
                            @if ($activePaper->co_authors)
                                <div>
                                    <dt>Rekan Penulis</dt>
                                    <dd>{{ $activePaper->co_authors }}</dd>
                                </div>
                            @endif
                            @if ($activePaper->presentationSchedule)
                                <div>
                                    <dt>Jadwal Presentasi</dt>
                                    <dd>
                                        <strong>{{ $activePaper->presentationSchedule->room?->name }}</strong>
                                        &middot; {{ $activePaper->presentationSchedule->formattedDate() }}
                                        ({{ $activePaper->presentationSchedule->formattedTimeRange() }})
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </header>

                    <div class="rv-doc-body">
                        <p class="rv-eyebrow">Abstrak</p>
                        <p class="rv-prose">{{ $activePaper->abstract_text }}</p>

                        @if ($activePaper->keywords)
                            <div class="rv-tags" aria-label="Kata kunci">
                                @foreach (array_filter(array_map('trim', explode(',', $activePaper->keywords))) as $kw)
                                    <span class="rv-tag">{{ $kw }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="rv-rubric">
                        <div class="rv-rubric-top">
                            <p class="rv-eyebrow" style="margin: 0;">Lembar Evaluasi Rubrik</p>
                            <span class="rv-avg" id="rv-live-avg">
                                Rata-rata {{ $activeReview?->averageScore() !== null ? number_format($activeReview->averageScore(), 1) . ' / 5.0' : '—' }}
                            </span>
                        </div>

                        <form method="POST" action="{{ route('portal.reviewer.review', $activePaper) }}" id="rv-rubric-form">
                            @csrf

                            @php
                                $criteria = [
                                    'originality_score' => 'Originalitas & Kebaruan Gagasan',
                                    'methodology_score' => 'Ketepatan Metodologi / Pendekatan',
                                    'relevance_score' => 'Relevansi dengan Jalur Riset ICSoLT',
                                    'clarity_score' => 'Kejelasan Struktur & Penulisan Akademik',
                                ];
                            @endphp

                            <div class="rv-matrix">
                                @foreach ($criteria as $field => $label)
                                    @php
                                        $currentVal = (int) old($field, $activeReview?->{$field} ?? 4);
                                    @endphp
                                    <div class="rv-matrix-row">
                                        <span class="rv-matrix-label">{{ $label }}</span>
                                        <div class="rv-scale" role="radiogroup" aria-label="{{ $label }}">
                                            @for ($score = 1; $score <= 5; $score++)
                                                <label>
                                                    <input type="radio" name="{{ $field }}" value="{{ $score }}" data-rubric-score {{ $currentVal === $score ? 'checked' : '' }} required>
                                                    <span>{{ $score }}</span>
                                                </label>
                                            @endfor
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @php
                                $currentRec = old('recommendation', $activeReview?->recommendation !== \App\Models\AbstractReview::REC_PENDING ? $activeReview?->recommendation : 'accept');
                                $recOptions = [
                                    ['value' => 'accept', 'label' => 'Terima (OK)', 'class' => 'is-ok'],
                                    ['value' => 'minor_revision', 'label' => 'Revisi Minor', 'class' => ''],
                                    ['value' => 'major_revision', 'label' => 'Revisi Mayor', 'class' => ''],
                                    ['value' => 'reject', 'label' => 'Tolak', 'class' => 'is-err'],
                                ];
                            @endphp

                            <div class="ed-field" style="margin-bottom: 16px;">
                                <label>Rekomendasi Editorial</label>
                                <div class="rv-rec-row">
                                    @foreach ($recOptions as $opt)
                                        <label class="rv-rec {{ $opt['class'] }}">
                                            <input type="radio" name="recommendation" value="{{ $opt['value'] }}" {{ $currentRec === $opt['value'] ? 'checked' : '' }} required>
                                            <span>{{ $opt['label'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="ed-form-grid">
                                <div class="ed-field ed-field-full">
                                    <label for="comments_for_author">Catatan & Masukan untuk Penulis</label>
                                    <textarea
                                        id="comments_for_author"
                                        name="comments_for_author"
                                        rows="4"
                                        required
                                        placeholder="Tuliskan kekuatan utama abstrak serta poin spesifik yang perlu diperbaiki atau diperdalam saat presentasi."
                                    >{{ old('comments_for_author', $activeReview?->comments_for_author) }}</textarea>
                                </div>

                                <div class="ed-field ed-field-full">
                                    <label for="confidential_notes">Catatan Rahasia untuk Super Admin / Komite (Opsional)</label>
                                    <textarea
                                        id="confidential_notes"
                                        name="confidential_notes"
                                        rows="2"
                                        placeholder="Hanya terbaca oleh Super Admin dan panitia ilmiah, tidak ditampilkan kepada peserta."
                                    >{{ old('confidential_notes', $activeReview?->confidential_notes) }}</textarea>
                                </div>
                            </div>

                            <div class="rv-foot">
                                <span class="ed-hint">
                                    @if ($activeReview && $activeReview->reviewed_at)
                                        Tersimpan {{ $activeReview->reviewed_at->format('d M Y, H:i') }} &middot; Diteruskan ke Super Admin untuk keputusan final.
                                    @else
                                        Skala 1 (kurang) hingga 5 (sangat baik). Penilaian diteruskan ke Super Admin untuk persetujuan final (OK).
                                    @endif
                                </span>
                                <button type="submit" class="ed-btn ed-btn-primary">
                                    {{ $activeReview && $activeReview->isCompleted() ? 'Perbarui Penilaian' : 'Kirim Penilaian ke Super Admin' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </article>
            </div>
        @endif
    @endif
@endsection

@push('portal_scripts')
<script>
    (function () {
        const form = document.getElementById('rv-rubric-form');
        const out = document.getElementById('rv-live-avg');
        if (!form || !out) return;

        const updateAverage = () => {
            const checked = form.querySelectorAll('input[data-rubric-score]:checked');
            if (checked.length === 0) return;
            let sum = 0;
            checked.forEach((input) => { sum += Number(input.value); });
            out.textContent = 'Rata-rata ' + (sum / checked.length).toFixed(1) + ' / 5.0';
        };

        form.addEventListener('change', (e) => {
            if (e.target.matches('input[data-rubric-score]')) {
                updateAverage();
            }
        });
        updateAverage();
    })();
</script>
@endpush
