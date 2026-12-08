{{-- Auto-Schedule Drawer --}}
<div id="admin-auto-schedule" class="ed-panel" style="display: none; margin-bottom: 20px;">
    <div class="ed-panel-head">
        <div>
            <h2 class="ed-panel-title">Auto-Jadwalkan Slot Speaker Paralel</h2>
            <p class="ed-panel-sub">Menyusun slot waktu berurutan (mis. 08.00–08.10, 08.11–08.21, dst.) untuk speaker berstatus Diterima (OK) pada track ruangan terpilih.</p>
        </div>
        <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-auto-schedule">Tutup</button>
    </div>
    <div class="ed-panel-body">
        <form method="POST" action="{{ route('portal.admin.schedules.auto') }}">
            @csrf
            <div class="ed-form-grid">
                <div class="ed-field ed-field-full">
                    <label>Pilih Ruangan & Track</label>
                    <select name="conference_room_id" required>
                        @foreach ($rooms as $rm)
                            <option value="{{ $rm->id }}">{{ $rm->name }} — {{ $rm->track }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="ed-field">
                    <label>Tanggal Presentasi</label>
                    <input type="date" name="presentation_date" value="{{ \App\Models\SiteSetting::getValue('conference_start_date', '2027-08-19') }}" required>
                </div>
                <div class="ed-field">
                    <label>Jam Mulai</label>
                    <input type="time" name="start_time" value="08:00" required>
                </div>
                <div class="ed-field">
                    <label>Durasi per Speaker (menit)</label>
                    <input type="number" name="slot_duration_minutes" value="10" min="5" max="60" required>
                </div>
                <div class="ed-field">
                    <label>Jeda Antar Speaker (menit)</label>
                    <input type="number" name="break_between_slots_minutes" value="1" min="0" max="30" required>
                </div>
                <div class="ed-field">
                    <label>Label Sesi</label>
                    <input type="text" name="session_label" value="Sesi 1 · Pagi">
                </div>
                <div class="ed-field" style="justify-content: flex-end;">
                    <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="only_verified_payment" value="1" style="width: auto;">
                        Hanya speaker yang pembayaran sudah Lunas
                    </label>
                </div>
            </div>
            <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Generate Slot Otomatis</button>
            </div>
        </form>
    </div>
</div>

{{-- Manual Schedule & Add Room Quick Controls --}}
<div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px;">
    <button type="button" class="ed-btn ed-btn-ghost ed-btn-sm" data-toggle-box="admin-new-room">+ Tambah Ruangan Baru</button>
    <button type="button" class="ed-btn ed-btn-ghost ed-btn-sm" data-toggle-box="admin-manual-schedule">+ Tambah Jadwal Manual ({{ $unscheduledAccepted->count() }} belum terjadwal)</button>
</div>

<div id="admin-new-room" class="ed-panel" style="display: none; margin-bottom: 20px;">
    <div class="ed-panel-head">
        <h2 class="ed-panel-title">Tambah Ruangan Presentasi Baru</h2>
        <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-new-room">Tutup</button>
    </div>
    <div class="ed-panel-body">
        <form method="POST" action="{{ route('portal.admin.rooms.store') }}">
            @csrf
            <div class="ed-form-grid">
                <div class="ed-field"><label>Kode Ruangan</label><input name="code" placeholder="ROOM-E" required></div>
                <div class="ed-field"><label>Nama Ruangan</label><input name="name" placeholder="Room E" required></div>
                <div class="ed-field ed-field-full">
                    <label>Track Paralel</label>
                    <select name="track" required>
                        @foreach ($tracks as $tVal => $tLabel)
                            <option value="{{ $tVal }}">{{ $tLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="ed-field ed-field-full"><label>Session Chair / Moderator</label><input name="session_chair" placeholder="Contoh: Dr. I Gde Palguna Reganata, M.Si."></div>
                <div class="ed-field"><label>Lokasi / Lantai</label><input name="location" placeholder="Lantai 2 · BNDCC Nusa Dua"></div>
                <div class="ed-field"><label>Kapasitas Kursi</label><input type="number" name="capacity" value="60" min="5" required></div>
                <div class="ed-field"><label>Durasi Slot (menit)</label><input type="number" name="slot_duration_minutes" value="10" min="5" max="60" required></div>
                <div class="ed-field"><label>Jeda Antar Slot (menit)</label><input type="number" name="break_between_slots_minutes" value="1" min="0" max="30" required></div>
            </div>
            <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Ruangan</button>
            </div>
        </form>
    </div>
</div>

<div id="admin-manual-schedule" class="ed-panel" style="display: none; margin-bottom: 20px;">
    <div class="ed-panel-head">
        <h2 class="ed-panel-title">Jadwalkan Speaker Secara Manual</h2>
        <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-manual-schedule">Tutup</button>
    </div>
    <div class="ed-panel-body">
        @if ($unscheduledAccepted->isEmpty())
            <p style="margin: 0; color: var(--ed-muted); font-size: 13px;">Semua abstrak berstatus Diterima (OK) sudah memiliki jadwal presentasi.</p>
        @else
            <form method="POST" action="{{ route('portal.admin.schedules.store') }}">
                @csrf
                <div class="ed-form-grid">
                    <div class="ed-field ed-field-full">
                        <label>Pilih Speaker & Abstrak (Diterima / OK)</label>
                        <select name="abstract_submission_id" required>
                            @foreach ($unscheduledAccepted as $ua)
                                <option value="{{ $ua->id }}">{{ $ua->author_name }} ({{ $ua->code }}) — {{ $ua->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ed-field">
                        <label>Ruangan</label>
                        <select name="conference_room_id" required>
                            @foreach ($rooms as $rm)
                                <option value="{{ $rm->id }}">{{ $rm->name }} — {{ $rm->track }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ed-field"><label>Tanggal</label><input type="date" name="presentation_date" value="{{ \App\Models\SiteSetting::getValue('conference_start_date', '2027-08-19') }}" required></div>
                    <div class="ed-field"><label>Jam Mulai</label><input type="time" name="start_time" value="08:00" required></div>
                    <div class="ed-field"><label>Jam Selesai</label><input type="time" name="end_time" value="08:10" required></div>
                    <div class="ed-field"><label>Label Sesi</label><input type="text" name="session_label" value="Sesi 1 · Pagi"></div>
                    <div class="ed-field"><label>Session Chair (Opsional override)</label><input type="text" name="session_chair" placeholder="Kosongkan untuk pakai Chair ruangan"></div>
                </div>
                <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Jadwal</button>
                </div>
            </form>
        @endif
    </div>
</div>

{{-- Search bar for Rooms, Session Chairs & Presentation Slots --}}
<div class="rv-toolbar" style="margin-bottom: 14px;">
    <div style="font-size: 13px; color: var(--ed-muted);">
        Menampilkan <strong>{{ $rooms->count() }} ruangan</strong> &middot; <strong>{{ $rooms->sum(fn ($r) => $r->schedules->count()) }} slot</strong>
        @if (($search ?? '') !== '')
            untuk pencarian <strong>"{{ $search }}"</strong>
        @endif
    </div>
    <form method="GET" action="{{ route('portal.admin') }}" class="adm-search-form">
        <input type="hidden" name="tab" value="jadwal">
        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Cari speaker, kode abstrak, ruangan, chair..." class="adm-search-input">
        <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Cari</button>
        @if (($search ?? '') !== '')
            <a href="{{ route('portal.admin', ['tab' => 'jadwal']) }}" class="ed-btn ed-btn-subtle ed-btn-sm">Reset</a>
        @endif
    </form>
</div>

{{-- Parallel Rooms Swiss Timetable with Inline Room / Session Chair Editing --}}
<div class="tt-grid">
    @forelse ($rooms as $room)
        <section class="tt-room">
            <div class="tt-room-head">
                <div>
                    <h2>{{ $room->name }} <span class="ed-code" style="font-size: 11px; margin-left: 4px;">{{ $room->code }}</span></h2>
                    <p>
                        {{ $room->track }}
                        @if ($room->location) &middot; {{ $room->location }} @endif
                        <br><strong style="color: var(--ed-ink-2);">Session Chair:</strong> {{ $room->session_chair ?: 'Belum ditentukan' }}
                    </p>
                </div>
                <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                    <span class="tt-room-count">{{ $room->schedules->count() }} slot</span>
                    <details class="adm-action-pop">
                        <summary class="ed-btn ed-btn-subtle ed-btn-sm">Edit</summary>
                        <form method="POST" action="{{ route('portal.admin.rooms.update', $room) }}" class="adm-pop-form">
                            @csrf
                            @method('PATCH')
                            <div class="ed-field"><label>Nama Ruangan</label><input name="name" value="{{ $room->name }}" required></div>
                            <div class="ed-field" style="margin-top: 8px;">
                                <label>Track</label>
                                <select name="track" required>
                                    @foreach ($tracks as $tVal => $tLabel)
                                        <option value="{{ $tVal }}" {{ $room->track === $tVal ? 'selected' : '' }}>{{ $tLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Session Chair</label><input name="session_chair" value="{{ $room->session_chair }}"></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Lokasi</label><input name="location" value="{{ $room->location }}"></div>
                            <div class="ed-form-grid" style="margin-top: 8px; gap: 8px;">
                                <div class="ed-field"><label>Durasi</label><input type="number" name="slot_duration_minutes" value="{{ $room->slot_duration_minutes }}" required></div>
                                <div class="ed-field"><label>Jeda</label><input type="number" name="break_between_slots_minutes" value="{{ $room->break_between_slots_minutes }}" required></div>
                            </div>
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan</button>
                        </form>
                    </details>
                </div>
            </div>

            @forelse ($room->schedules as $slot)
                <div class="tt-row">
                    <div>
                        <span class="tt-time">{{ $slot->formattedTimeRange() }}</span>
                        <span class="tt-date">{{ $slot->formattedDate() }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; gap: 10px; align-items: flex-start;">
                        <div>
                            <div class="tt-speaker">
                                <span>{{ $slot->submission?->author_name }}</span>
                                <span class="ed-code">{{ $slot->submission?->code }}</span>
                            </div>
                            <p class="tt-title">{{ \Illuminate\Support\Str::limit($slot->submission?->title ?? '', 84) }}</p>
                        </div>
                        <form method="POST" action="{{ route('portal.admin.schedules.destroy', $slot) }}" onsubmit="return confirm('Hapus slot {{ $slot->submission?->author_name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm" style="padding: 3px 8px; font-size: 11.5px;">×</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="ed-panel-body" style="font-size: 13px; color: var(--ed-muted);">
                    Belum ada speaker terjadwal di ruangan ini.
                </div>
            @endforelse
        </section>
    @empty
        <section class="ed-panel" style="grid-column: 1 / -1;">
            <div class="ed-panel-body" style="color: var(--ed-muted); font-size: 13.5px;">
                Tidak ada ruangan atau jadwal presentasi yang cocok dengan pencarian <strong>"{{ $search ?? '' }}"</strong>.
            </div>
        </section>
    @endforelse
</div>
