@php
    $isReviewerMode = ($panelMode ?? 'komite') === 'reviewer';
    $currentTab = $isReviewerMode ? 'reviewer' : 'komite';
    $totalCount = $isReviewerMode ? ($stats['reviewer_total'] ?? 0) : ($stats['committee_total'] ?? 0);
    $pendingCount = $isReviewerMode ? ($stats['reviewer_pending'] ?? 0) : ($stats['committee_pending'] ?? 0);
@endphp

<div id="admin-new-committee" class="ed-panel" style="display: none; margin-bottom: 20px;">
    <div class="ed-panel-head">
        <h2 class="ed-panel-title">{{ $isReviewerMode ? 'Tambah Reviewer / Session Chair' : 'Tambah Anggota Komite (Data Saja)' }}</h2>
        <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-new-committee">Tutup</button>
    </div>
    <div class="ed-panel-body">
        <form method="POST" action="{{ route('portal.admin.committee.store') }}" id="admin-committee-form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="user_id" id="cm-user-id" value="">
            <div class="ed-form-grid">
                <div class="ed-field ed-field-full">
                    <label for="cm-user-picker">Pilih Otomatis dari Peserta / Pengguna Terdaftar (Opsional)</label>
                    <select id="cm-user-picker">
                        <option value="">— Input manual (orang baru) —</option>
                        @php
                            $pesertaDir = collect($userDirectory ?? [])->where('role', \App\Models\User::ROLE_PESERTA);
                            $otherDir = collect($userDirectory ?? [])->where('role', '!=', \App\Models\User::ROLE_PESERTA);
                        @endphp
                        @if ($pesertaDir->isNotEmpty())
                            <optgroup label="Peserta Terdaftar ({{ $pesertaDir->count() }})">
                                @foreach ($pesertaDir as $uItem)
                                    <option
                                        value="{{ $uItem['id'] }}"
                                        data-name="{{ $uItem['name'] }}"
                                        data-email="{{ $uItem['email'] }}"
                                        data-phone="{{ $uItem['phone'] }}"
                                        data-affiliation="{{ $uItem['affiliation'] }}"
                                        data-track="{{ $uItem['track'] }}"
                                        data-avatar="{{ $uItem['avatar_url'] ?? '' }}"
                                    >{{ $uItem['name'] }}{{ $uItem['affiliation'] ? ' — ' . $uItem['affiliation'] : '' }} ({{ $uItem['email'] }}){{ $uItem['status_tag'] ? ' · ' . $uItem['status_tag'] : '' }}</option>
                                @endforeach
                            </optgroup>
                        @endif
                        @if ($otherDir->isNotEmpty())
                            <optgroup label="Reviewer &amp; Pengurus ({{ $otherDir->count() }})">
                                @foreach ($otherDir as $uItem)
                                    <option
                                        value="{{ $uItem['id'] }}"
                                        data-name="{{ $uItem['name'] }}"
                                        data-email="{{ $uItem['email'] }}"
                                        data-phone="{{ $uItem['phone'] }}"
                                        data-affiliation="{{ $uItem['affiliation'] }}"
                                        data-track="{{ $uItem['track'] }}"
                                        data-avatar="{{ $uItem['avatar_url'] ?? '' }}"
                                    >{{ $uItem['name'] }} [{{ $uItem['role_label'] }}] ({{ $uItem['email'] }})</option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                    <p id="cm-picker-hint" style="margin: 5px 0 0; font-size: 12px; color: var(--ed-muted);">
                        Pilih nama di atas untuk mengisi data otomatis, atau biarkan kosong untuk input manual.
                    </p>
                </div>
                <div class="ed-field"><label>Gelar Akademik (Opsional)</label><input name="academic_title" id="cm-title" placeholder="Contoh: Prof. Dr. / Dr. / Assoc. Prof." maxlength="80"></div>
                <div class="ed-field"><label>Nama Lengkap</label><input name="name" id="cm-name" required placeholder="Contoh: I Nengah Laba"></div>
                <div class="ed-field"><label>Email</label><input name="email" id="cm-email" type="email" required></div>
                <div class="ed-field"><label>WhatsApp / Telepon</label><input name="phone" id="cm-phone" placeholder="+62 812-..."></div>
                <div class="ed-field"><label>Institusi / Afiliasi</label><input name="affiliation" id="cm-affiliation" required></div>
                <div class="ed-field"><label>Link Profil (ORCID / Scholar)</label><input name="profile_link" id="cm-profile-link" type="url" placeholder="https://orcid.org/0000-0000-0000-0000"></div>
                <div class="ed-field">
                    <label>{{ $isReviewerMode ? 'Peran Reviewer' : 'Peran Komite' }}</label>
                    <select name="division" id="cm-division" required>
                        @foreach ($committeeDivisions as $dKey => $dLabel)
                            <option value="{{ $dKey }}">{{ $dLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="ed-field">
                    <label>Jabatan / Peran Tampil</label>
                    <input name="role_title" id="cm-role-title" required value="{{ $isReviewerMode ? 'Reviewer' : 'Conference Chair' }}">
                </div>
                @if ($isReviewerMode)
                    <div class="ed-field ed-field-full">
                        <label>Jalur Riset (Primary Research Track)</label>
                        <select name="track" id="cm-track" required>
                            <option value="">— Pilih Track —</option>
                            @foreach ($tracks as $tVal => $tLabel)
                                <option value="{{ $tVal }}">{{ $tLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="ed-field ed-field-full">
                    <label>Foto Profil (Opsional · JPG/PNG/WEBP maks. 2 MB)</label>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div id="cm-photo-preview" style="width: 48px; height: 48px; border-radius: 50%; overflow: hidden; background: var(--ed-surface-2, #eee); border: 1px solid var(--ed-rule); display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 12px; color: var(--ed-muted);">Foto</div>
                        <input type="file" name="photo" id="cm-photo-input" accept="image/jpeg,image/png,image/webp" style="font-size: 13px;">
                    </div>
                </div>
                <div class="ed-field ed-field-full"><label>Biografi / Bidang Keahlian (Opsional)</label><textarea name="bio" rows="2"></textarea></div>
                <div class="ed-field">
                    <label style="display: inline-flex; align-items: center; gap: 7px; cursor: pointer;">
                        <input type="checkbox" name="is_visible" value="1" checked style="width: auto;">
                        Langsung Show di halaman /conference/committee
                    </label>
                </div>
                @if ($isReviewerMode)
                    <div class="ed-field">
                        <label style="display: inline-flex; align-items: center; gap: 7px; cursor: pointer;">
                            <input type="checkbox" name="create_reviewer_account" id="cm-create-acc" value="1" checked style="width: auto;">
                            Buatkan akun login Reviewer otomatis
                        </label>
                    </div>
                @else
                    <div class="ed-field" style="display: flex; align-items: center;">
                        <span style="font-size: 12px; color: var(--ed-muted);">Komite hanya disimpan sebagai data &amp; tampilan publik (tanpa akun login).</span>
                    </div>
                @endif
            </div>
            <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">{{ $isReviewerMode ? 'Simpan Reviewer' : 'Simpan Anggota Komite' }}</button>
            </div>
        </form>
        <script>
            (function () {
                const picker = document.getElementById('cm-user-picker');
                const userIdInput = document.getElementById('cm-user-id');
                const nameInput = document.getElementById('cm-name');
                const emailInput = document.getElementById('cm-email');
                const phoneInput = document.getElementById('cm-phone');
                const affInput = document.getElementById('cm-affiliation');
                const trackSelect = document.getElementById('cm-track');
                const hint = document.getElementById('cm-picker-hint');
                const photoPreview = document.getElementById('cm-photo-preview');
                const photoInput = document.getElementById('cm-photo-input');
                const divSelect = document.getElementById('cm-division');
                const roleTitleInput = document.getElementById('cm-role-title');

                if (divSelect && roleTitleInput) {
                    divSelect.addEventListener('change', function () {
                        roleTitleInput.value = divSelect.value || 'Organising Committee';
                    });
                }

                if (photoInput && photoPreview) {
                    photoInput.addEventListener('change', function () {
                        const file = photoInput.files && photoInput.files[0];
                        if (!file) return;
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            photoPreview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="width:100%;height:100%;object-fit:cover;">';
                        };
                        reader.readAsDataURL(file);
                    });
                }

                if (picker) {
                    picker.addEventListener('change', function () {
                        const opt = picker.options[picker.selectedIndex];
                        if (!opt || !opt.value) {
                            userIdInput.value = '';
                            hint.textContent = 'Pilih nama di atas untuk mengisi data otomatis, atau biarkan kosong untuk input manual.';
                            hint.style.color = 'var(--ed-muted)';
                            return;
                        }
                        userIdInput.value = opt.value;
                        nameInput.value = opt.dataset.name || '';
                        emailInput.value = opt.dataset.email || '';
                        phoneInput.value = opt.dataset.phone || '';
                        affInput.value = opt.dataset.affiliation || '';
                        if (trackSelect && opt.dataset.track) {
                            trackSelect.value = opt.dataset.track;
                        }
                        if (opt.dataset.avatar && photoPreview && (!photoInput || !photoInput.files.length)) {
                            photoPreview.innerHTML = '<img src="' + opt.dataset.avatar + '" alt="Avatar" style="width:100%;height:100%;object-fit:cover;">';
                        }
                        hint.textContent = 'Data terisi otomatis dari akun ' + (opt.dataset.name || opt.dataset.email) + '. Silakan cek sebelum menyimpan.';
                        hint.style.color = '#157347';
                    });
                }
            })();
        </script>
    </div>
</div>

<div class="rv-toolbar">
    <nav class="rv-tabs" aria-label="Filter status">
        <a href="{{ route('portal.admin', array_filter(['tab' => $currentTab, 'q' => $search ?? ''])) }}" class="{{ $statusFilter === '' ? 'is-active' : '' }}">Semua ({{ $totalCount }})</a>
        <a href="{{ route('portal.admin', array_filter(['tab' => $currentTab, 'status' => 'pending', 'q' => $search ?? ''])) }}" class="{{ $statusFilter === 'pending' ? 'is-active' : '' }}">Menunggu ({{ $pendingCount }})</a>
        <a href="{{ route('portal.admin', array_filter(['tab' => $currentTab, 'status' => 'approved', 'q' => $search ?? ''])) }}" class="{{ $statusFilter === 'approved' ? 'is-active' : '' }}">Disetujui</a>
        <a href="{{ route('portal.admin', array_filter(['tab' => $currentTab, 'status' => 'rejected', 'q' => $search ?? ''])) }}" class="{{ $statusFilter === 'rejected' ? 'is-active' : '' }}">Ditolak</a>
    </nav>

    <form method="GET" action="{{ route('portal.admin') }}" class="adm-search-form">
        <input type="hidden" name="tab" value="{{ $currentTab }}">
        @if ($statusFilter !== '')<input type="hidden" name="status" value="{{ $statusFilter }}">@endif
        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama, email, institusi, divisi..." class="adm-search-input">
        <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Cari</button>
        @if (($search ?? '') !== '')
            <a href="{{ route('portal.admin', array_filter(['tab' => $currentTab, 'status' => $statusFilter])) }}" class="ed-btn ed-btn-subtle ed-btn-sm">Reset</a>
        @endif
    </form>
</div>

<section class="ed-panel">
    @forelse ($committeeMembers as $cm)
        @php
            $cmTone = match ($cm->status) {
                \App\Models\CommitteeMember::STATUS_APPROVED => 'is-ok',
                \App\Models\CommitteeMember::STATUS_PENDING => 'is-warn',
                \App\Models\CommitteeMember::STATUS_REJECTED => 'is-err',
                default => '',
            };
        @endphp
        <article class="adm-row">
            <div class="adm-row-main">
                <div class="adm-row-top">
                    <span class="ed-status {{ $cmTone }}"><span class="ed-dot {{ $cmTone }}"></span>{{ $cm->statusLabel() }}</span>
                    @if ($cm->status === \App\Models\CommitteeMember::STATUS_APPROVED)
                        <span class="ed-status {{ $cm->is_visible ? 'is-ok' : '' }}">
                            <span class="ed-dot {{ $cm->is_visible ? 'is-ok' : '' }}"></span>
                            {{ $cm->is_visible ? 'Show di /conference/committee' : 'Hide (Tersembunyi)' }}
                        </span>
                    @endif
                    @if ($cm->user)
                        <span class="ed-code">Akun: {{ $cm->user->roleLabel() }}</span>
                    @elseif ($cm->isReviewerRole())
                        <span class="ed-code">Calon Reviewer (Dapat Akun)</span>
                    @else
                        <span class="ed-code">Komite (Data Saja)</span>
                    @endif
                </div>
                <div class="adm-row-title" style="display: flex; align-items: center; gap: 10px;">
                    <img src="{{ asset($cm->resolvedPhoto()) }}" alt="{{ $cm->displayName() }}" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 1px solid var(--ed-rule); flex-shrink: 0;">
                    <span>{{ $cm->displayName() }} <span class="adm-row-sub-inline">&middot; {{ $cm->role_title }}</span></span>
                </div>
                <div class="adm-row-meta">
                    <span>{{ $cm->affiliation }}</span>
                    <span>{{ $cm->email }}</span>
                    @if ($cm->phone)<span>WA {{ $cm->phone }}</span>@endif
                    <span>{{ $cm->division }}</span>
                    @if ($cm->track)<span>{{ $cm->track }}</span>@endif
                    @if ($cm->profile_link)<a href="{{ $cm->profile_link }}" target="_blank" rel="noopener noreferrer" style="color: var(--ed-brand); text-decoration: underline;">Profil / ORCID ↗</a>@endif
                </div>
                @if ($cm->bio)
                    <p class="adm-row-note">{{ $cm->bio }}</p>
                @endif
            </div>

            <div class="adm-row-side">
                <div class="adm-actions">
                    @if ($cm->status !== \App\Models\CommitteeMember::STATUS_APPROVED)
                        <form method="POST" action="{{ route('portal.admin.committee.approve', $cm) }}">
                            @csrf
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">
                                {{ $isReviewerMode ? '✓ Approve & Jadi Reviewer' : '✓ Approve Komite' }}
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('portal.admin.committee.visibility', $cm) }}">
                            @csrf
                            <button type="submit" class="ed-btn {{ $cm->is_visible ? 'ed-btn-primary' : 'ed-btn-ghost' }} ed-btn-sm">
                                {{ $cm->is_visible ? 'Show · Klik Hide' : 'Hide · Klik Show' }}
                            </button>
                        </form>
                    @endif

                    <details class="adm-action-pop">
                        <summary class="ed-btn ed-btn-ghost ed-btn-sm">Detail</summary>
                        <div class="adm-pop-form adm-detail-pop">
                            <div style="display: flex; align-items: center; gap: 10px; padding-bottom: 10px; margin-bottom: 10px; border-bottom: 1px solid var(--ed-rule);">
                                <img src="{{ asset($cm->resolvedPhoto()) }}" alt="{{ $cm->name }}" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; border: 1px solid var(--ed-rule); flex-shrink: 0;">
                                <div style="min-width: 0;">
                                    <strong style="display: block; font-size: 13.5px;">{{ $cm->displayName() }}</strong>
                                    <span style="font-size: 12px; color: var(--ed-muted);">{{ $cm->role_title }}</span>
                                </div>
                            </div>
                            <dl class="adm-dl">
                                @if ($cm->academic_title)<dt>Gelar</dt><dd>{{ $cm->academic_title }}</dd>@endif
                                <dt>Peran</dt><dd>{{ $cm->division }}</dd>
                                <dt>Institusi</dt><dd>{{ $cm->affiliation }}</dd>
                                <dt>Email</dt><dd>{{ $cm->email }}</dd>
                                @if ($cm->phone)<dt>WhatsApp</dt><dd>{{ $cm->phone }}</dd>@endif
                                @if ($cm->profile_link)<dt>Link Profil</dt><dd><a href="{{ $cm->profile_link }}" target="_blank" rel="noopener noreferrer" style="color: var(--ed-brand); text-decoration: underline; word-break: break-all;">{{ $cm->profile_link }}</a></dd>@endif
                                @if ($cm->track)<dt>Track</dt><dd>{{ $cm->track }}</dd>@endif
                                <dt>Status</dt><dd>{{ $cm->statusLabel() }} · {{ $cm->is_visible ? 'Show' : 'Hide' }}</dd>
                                <dt>Akun Login</dt><dd>{{ $cm->user ? $cm->user->roleLabel() . ' (' . $cm->user->email . ')' : 'Data saja (tanpa akun)' }}</dd>
                                @if ($cm->bio)<dt>Biografi / Catatan</dt><dd style="overflow-wrap: anywhere;">{{ $cm->bio }}</dd>@endif
                            </dl>
                        </div>
                    </details>

                    <details class="adm-action-pop">
                        <summary class="ed-btn ed-btn-ghost ed-btn-sm">Edit</summary>
                        <form method="POST" action="{{ route('portal.admin.committee.update', $cm) }}" class="adm-pop-form" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <div class="ed-field">
                                <label>Ubah Foto Profil (JPG/PNG/WEBP)</label>
                                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" style="font-size: 12px;">
                            </div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Gelar Akademik</label><input name="academic_title" value="{{ $cm->academic_title }}" placeholder="Prof. Dr. / Dr."></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Nama Lengkap</label><input name="name" value="{{ $cm->name }}" required></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Email</label><input name="email" type="email" value="{{ $cm->email }}" required></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>WhatsApp</label><input name="phone" value="{{ $cm->phone }}"></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Institusi</label><input name="affiliation" value="{{ $cm->affiliation }}" required></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Link Profil (ORCID / Scholar)</label><input name="profile_link" type="url" value="{{ $cm->profile_link }}" placeholder="https://orcid.org/..."></div>
                            <div class="ed-field" style="margin-top: 8px;">
                                <label>{{ $isReviewerMode ? 'Peran Reviewer' : 'Peran Komite' }}</label>
                                <select name="division" required>
                                    @foreach ($committeeDivisions as $dKey => $dLabel)
                                        <option value="{{ $dKey }}" {{ $cm->division === $dKey ? 'selected' : '' }}>{{ $dLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if ($isReviewerMode)
                                <div class="ed-field" style="margin-top: 8px;">
                                    <label>Track</label>
                                    <select name="track">
                                        <option value="">— Semua Track —</option>
                                        @foreach ($tracks as $tVal => $tLabel)
                                            <option value="{{ $tVal }}" {{ $cm->track === $tVal ? 'selected' : '' }}>{{ $tLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div class="ed-field" style="margin-top: 8px;"><label>Jabatan Tampil</label><input name="role_title" value="{{ $cm->role_title }}" required></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Biografi</label><textarea name="bio" rows="2">{{ $cm->bio }}</textarea></div>
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan</button>
                        </form>
                    </details>

                    @if ($cm->status === \App\Models\CommitteeMember::STATUS_PENDING)
                        <form method="POST" action="{{ route('portal.admin.committee.reject', $cm) }}">
                            @csrf
                            <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Tolak</button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('portal.admin.committee.destroy', $cm) }}" onsubmit="return confirm('Hapus data {{ $cm->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="ed-panel-body" style="color: var(--ed-muted); font-size: 13.5px;">
            @if ($isReviewerMode)
                Belum ada pendaftar Reviewer. Setiap pengisian form di halaman publik <strong>/join/reviewer</strong> akan otomatis masuk ke sini.
            @else
                Belum ada pendaftar Komite. Setiap pengisian form di halaman publik <strong>/join/committee</strong> akan otomatis masuk ke sini (data saja, tanpa akun login).
            @endif
        </div>
    @endforelse
</section>
