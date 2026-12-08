<div id="admin-new-user" class="ed-panel" style="display: none; margin-bottom: 20px;">
    <div class="ed-panel-head">
        <h2 class="ed-panel-title">Tambah Akun Portal Baru</h2>
        <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-new-user">Tutup</button>
    </div>
    <div class="ed-panel-body">
        <form method="POST" action="{{ route('portal.admin.users.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="ed-form-grid">
                <div class="ed-field"><label>Nama Lengkap</label><input name="name" required></div>
                <div class="ed-field"><label>Alamat Email</label><input name="email" type="email" required></div>
                <div class="ed-field">
                    <label>Peran (Role)</label>
                    <select name="role" required>
                        @foreach ($roles as $rKey => $rLabel)
                            <option value="{{ $rKey }}">{{ $rLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="ed-field"><label>Kata Sandi Awal</label><input name="password" type="password" minlength="6" required></div>
                <div class="ed-field ed-field-full"><label>Foto Profil (Opsional · JPG/PNG/WEBP maks. 2 MB)</label><input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" style="font-size: 13px;"></div>
            </div>
            <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Buat Akun</button>
            </div>
        </form>
    </div>
</div>

<div class="rv-toolbar">
    <nav class="rv-tabs" aria-label="Filter peran">
        <a href="{{ route('portal.admin', array_filter(['tab' => 'pengguna', 'q' => $search ?? ''])) }}" class="{{ $roleFilter === '' ? 'is-active' : '' }}">Semua ({{ $stats['users_total'] }})</a>
        @foreach ($roles as $rKey => $rLabel)
            <a href="{{ route('portal.admin', array_filter(['tab' => 'pengguna', 'role' => $rKey, 'q' => $search ?? ''])) }}" class="{{ $roleFilter === $rKey ? 'is-active' : '' }}">{{ $rLabel }}</a>
        @endforeach
    </nav>

    <form method="GET" action="{{ route('portal.admin') }}" class="adm-search-form">
        <input type="hidden" name="tab" value="pengguna">
        @if ($roleFilter !== '')<input type="hidden" name="role" value="{{ $roleFilter }}">@endif
        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama atau email..." class="adm-search-input">
        <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Cari</button>
        @if (($search ?? '') !== '')
            <a href="{{ route('portal.admin', array_filter(['tab' => 'pengguna', 'role' => $roleFilter])) }}" class="ed-btn ed-btn-subtle ed-btn-sm">Reset</a>
        @endif
    </form>
</div>

<section class="ed-panel">
    @forelse ($users as $u)
        @php
            $uAvatar = $u->avatarUrl();
            $uInit = collect(explode(' ', trim((string) $u->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
        @endphp
        <div class="adm-compact-row">
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="width: 36px; height: 36px; border-radius: 50%; overflow: hidden; background: var(--ed-brand, #16325C); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; flex-shrink: 0;">
                    @if ($uAvatar)
                        <img src="{{ $uAvatar }}" alt="{{ $u->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ $uInit ?: 'U' }}
                    @endif
                </span>
                <div>
                    <div class="adm-row-top">
                        <strong style="font-size: 14px;">{{ $u->name }}</strong>
                        <span class="ed-code">{{ $u->roleLabel() }}</span>
                    </div>
                    <small style="color: var(--ed-muted); font-size: 12.5px;">{{ $u->email }}</small>
                </div>
            </div>
            <div class="adm-actions">
                <details class="adm-action-pop">
                    <summary class="ed-btn ed-btn-ghost ed-btn-sm">Detail</summary>
                    <div class="adm-pop-form adm-detail-pop">
                        <dl class="adm-dl">
                            <dt>ID Akun</dt><dd>#{{ $u->id }}</dd>
                            <dt>Nama</dt><dd>{{ $u->name }}</dd>
                            <dt>Email</dt><dd>{{ $u->email }}</dd>
                            <dt>Peran</dt><dd>{{ $u->roleLabel() }}</dd>
                            <dt>Terdaftar</dt><dd>{{ $u->created_at?->format('d M Y, H:i') ?? '—' }}</dd>
                        </dl>
                    </div>
                </details>

                <details class="adm-action-pop">
                    <summary class="ed-btn ed-btn-ghost ed-btn-sm">Edit</summary>
                    <form method="POST" action="{{ route('portal.admin.users.update', $u) }}" class="adm-pop-form" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="ed-field">
                            <label>Foto Profil (JPG/PNG/WEBP)</label>
                            <input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" style="font-size: 12px;">
                            @if ($uAvatar)
                                <label style="display: inline-flex; align-items: center; gap: 5px; margin-top: 5px; font-size: 11.5px; color: #b42318; cursor: pointer;">
                                    <input type="checkbox" name="remove_photo" value="1" style="width: auto;"> Hapus foto saat ini
                                </label>
                            @endif
                        </div>
                        <div class="ed-field" style="margin-top: 8px;"><label>Nama</label><input name="name" value="{{ $u->name }}" required></div>
                        <div class="ed-field" style="margin-top: 8px;"><label>Email</label><input name="email" type="email" value="{{ $u->email }}" required></div>
                        <div class="ed-field" style="margin-top: 8px;">
                            <label>Role</label>
                            <select name="role" required>
                                @foreach ($roles as $rKey => $rLabel)
                                    <option value="{{ $rKey }}" {{ $u->role === $rKey ? 'selected' : '' }}>{{ $rLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="ed-field" style="margin-top: 8px;"><label>Password Baru (Kosongkan jika tetap)</label><input name="password" type="password" minlength="6"></div>
                        <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan</button>
                    </form>
                </details>
                @if ((int) $u->id !== (int) auth()->id())
                    <form method="POST" action="{{ route('portal.admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun {{ $u->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="ed-panel-body" style="color: var(--ed-muted); font-size: 13.5px;">
            Tidak ada pengguna yang cocok dengan pencarian <strong>"{{ $search }}"</strong>.
        </div>
    @endforelse
</section>
