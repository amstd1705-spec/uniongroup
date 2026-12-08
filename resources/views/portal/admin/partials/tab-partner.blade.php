<div id="admin-new-partner" class="ed-panel" style="display: none; margin-bottom: 20px;">
    <div class="ed-panel-head">
        <h2 class="ed-panel-title">Tambah Host, Co-Host, atau Academic Partner</h2>
        <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-new-partner">Tutup</button>
    </div>
    <div class="ed-panel-body">
        <form method="POST" action="{{ route('portal.admin.partners.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="ed-form-grid">
                <div class="ed-field">
                    <label>Kategori</label>
                    <select name="category" id="pt-cat" required>
                        @foreach ($partnerCategories as $cKey => $cLabel)
                            <option value="{{ $cKey }}">{{ $cLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="ed-field">
                    <label>Label Peran Tampil</label>
                    <input name="role_label" id="pt-role-label" value="Host Institution" placeholder="Host Institution / Co-Hosting Partner / Academic Partner">
                </div>
                <div class="ed-field">
                    <label>Nama Institusi / Universitas</label>
                    <input name="name" required placeholder="Contoh: Universitas Udayana, Bali">
                </div>
                <div class="ed-field">
                    <label>Lokasi / Negara</label>
                    <input name="location" placeholder="Contoh: Bali, Indonesia">
                </div>
                <div class="ed-field">
                    <label>Teks Tombol CTA (Opsional)</label>
                    <input name="cta_label" placeholder="Contoh: Contact Coordinator">
                </div>
                <div class="ed-field">
                    <label>Link Tombol CTA (Opsional)</label>
                    <input name="cta_href" placeholder="Contoh: #partner-form atau https://...">
                </div>
                <div class="ed-field">
                    <label>Urutan Tampil</label>
                    <input name="sort_order" type="number" min="0" value="1">
                </div>
                <div class="ed-field">
                    <label>Logo Institusi (JPG/PNG/WEBP/SVG maks. 2 MB)</label>
                    <input type="file" name="logo" accept="image/jpeg,image/png,image/webp,image/svg+xml" style="font-size: 13px;">
                </div>
                <div class="ed-field ed-field-full">
                    <label>Keterangan Singkat (Opsional)</label>
                    <textarea name="summary" rows="2"></textarea>
                </div>
                <div class="ed-field ed-field-full">
                    <label style="display: inline-flex; align-items: center; gap: 7px; cursor: pointer;">
                        <input type="checkbox" name="is_visible" value="1" checked style="width: auto;">
                        Langsung Show (Tampilkan di halaman publik /host-and-co-host)
                    </label>
                </div>
            </div>
            <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Partner</button>
            </div>
        </form>
        <script>
            (function () {
                const cat = document.getElementById('pt-cat');
                const role = document.getElementById('pt-role-label');
                if (!cat || !role) return;
                const map = {
                    host: 'Host Institution',
                    co_host: 'Co-Hosting Partner',
                    academic_partner: 'Academic Partner'
                };
                cat.addEventListener('change', () => {
                    role.value = map[cat.value] || 'Academic Partner';
                });
            })();
        </script>
    </div>
</div>

<div class="rv-toolbar">
    <nav class="rv-tabs" aria-label="Filter kategori partner">
        <a href="{{ route('portal.admin', array_filter(['tab' => 'partner', 'q' => $search ?? ''])) }}" class="{{ $categoryFilter === '' ? 'is-active' : '' }}">Semua ({{ $stats['partners_total'] ?? 0 }})</a>
        <a href="{{ route('portal.admin', array_filter(['tab' => 'partner', 'category' => 'host', 'q' => $search ?? ''])) }}" class="{{ $categoryFilter === 'host' ? 'is-active' : '' }}">Host ({{ $partnerCounts['host'] ?? 0 }})</a>
        <a href="{{ route('portal.admin', array_filter(['tab' => 'partner', 'category' => 'co_host', 'q' => $search ?? ''])) }}" class="{{ $categoryFilter === 'co_host' ? 'is-active' : '' }}">Co-Host ({{ $partnerCounts['co_host'] ?? 0 }})</a>
        <a href="{{ route('portal.admin', array_filter(['tab' => 'partner', 'category' => 'academic_partner', 'q' => $search ?? ''])) }}" class="{{ $categoryFilter === 'academic_partner' ? 'is-active' : '' }}">Academic Partner ({{ $partnerCounts['academic_partner'] ?? 0 }})</a>
    </nav>

    <form method="GET" action="{{ route('portal.admin') }}" class="adm-search-form">
        <input type="hidden" name="tab" value="partner">
        @if ($categoryFilter !== '')<input type="hidden" name="category" value="{{ $categoryFilter }}">@endif
        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama institusi, lokasi..." class="adm-search-input">
        <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Cari</button>
        @if (($search ?? '') !== '' || $categoryFilter !== '')
            <a href="{{ route('portal.admin', ['tab' => 'partner']) }}" class="ed-btn ed-btn-subtle ed-btn-sm">Reset</a>
        @endif
    </form>
</div>

<section class="ed-panel">
    @forelse ($partners as $pt)
        <article class="adm-row">
            <div class="adm-row-main">
                <div class="adm-row-top">
                    <span class="ed-code">{{ $pt->categoryLabel() }}</span>
                    <span class="ed-status {{ $pt->is_visible ? 'is-ok' : '' }}">
                        <span class="ed-dot {{ $pt->is_visible ? 'is-ok' : '' }}"></span>
                        {{ $pt->is_visible ? 'Show di Website' : 'Hide (Tersembunyi)' }}
                    </span>
                    <span style="font-size: 12px; color: var(--ed-muted);">Urutan #{{ $pt->sort_order }}</span>
                </div>
                <div class="adm-row-title" style="display: flex; align-items: center; gap: 12px; margin-top: 6px;">
                    <img src="{{ $pt->logoUrl() }}" alt="{{ $pt->name }}" style="width: 64px; height: 40px; object-fit: contain; border: 1px solid var(--ed-rule); border-radius: 6px; background: #fff; padding: 3px; flex-shrink: 0;">
                    <div>
                        <span style="display: block;">{{ $pt->name }}</span>
                        <span class="adm-row-sub-inline" style="font-size: 12.5px; color: var(--ed-muted);">{{ $pt->effectiveRoleLabel() }}{{ $pt->location ? ' · ' . $pt->location : '' }}</span>
                    </div>
                </div>
                @if ($pt->cta_label || $pt->summary)
                    <div class="adm-row-meta" style="margin-top: 6px;">
                        @if ($pt->cta_label)<span>Tombol: {{ $pt->cta_label }} ({{ $pt->cta_href }})</span>@endif
                        @if ($pt->summary)<span>{{ \Illuminate\Support\Str::limit($pt->summary, 110) }}</span>@endif
                    </div>
                @endif
            </div>

            <div class="adm-row-side">
                <div class="adm-actions">
                    @if (($pt->status ?? 'approved') === 'pending')
                        <form method="POST" action="{{ route('portal.admin.partners.approve', $pt) }}">
                            @csrf
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">✓ Approve</button>
                        </form>
                        <form method="POST" action="{{ route('portal.admin.partners.reject', $pt) }}">
                            @csrf
                            <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Tolak</button>
                        </form>
                    @elseif (($pt->status ?? 'approved') === 'rejected')
                        <form method="POST" action="{{ route('portal.admin.partners.approve', $pt) }}">
                            @csrf
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">✓ Approve</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('portal.admin.partners.visibility', $pt) }}">
                            @csrf
                            <button type="submit" class="ed-btn {{ $pt->is_visible ? 'ed-btn-primary' : 'ed-btn-ghost' }} ed-btn-sm">
                                {{ $pt->is_visible ? 'Show · Klik Hide' : 'Hide · Klik Show' }}
                            </button>
                        </form>
                    @endif

                    <details class="adm-action-pop">
                        <summary class="ed-btn ed-btn-ghost ed-btn-sm">Edit</summary>
                        <form method="POST" action="{{ route('portal.admin.partners.update', $pt) }}" class="adm-pop-form" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <div class="ed-field">
                                <label>Kategori</label>
                                <select name="category" required>
                                    @foreach ($partnerCategories as $cKey => $cLabel)
                                        <option value="{{ $cKey }}" {{ $pt->category === $cKey ? 'selected' : '' }}>{{ $cLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Label Peran</label><input name="role_label" value="{{ $pt->role_label }}"></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Nama Institusi</label><input name="name" value="{{ $pt->name }}" required></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Lokasi / Negara</label><input name="location" value="{{ $pt->location }}"></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Ganti Logo (Opsional)</label><input type="file" name="logo" accept="image/jpeg,image/png,image/webp,image/svg+xml" style="font-size: 12px;"></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Teks Tombol (Opsional)</label><input name="cta_label" value="{{ $pt->cta_label }}"></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Link Tombol (Opsional)</label><input name="cta_href" value="{{ $pt->cta_href }}"></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Urutan Tampil</label><input name="sort_order" type="number" min="0" value="{{ $pt->sort_order }}"></div>
                            <div class="ed-field" style="margin-top: 8px;"><label>Ringkasan</label><textarea name="summary" rows="2">{{ $pt->summary }}</textarea></div>
                            <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan</button>
                        </form>
                    </details>

                    <form method="POST" action="{{ route('portal.admin.partners.destroy', $pt) }}" onsubmit="return confirm('Hapus partner {{ $pt->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="ed-panel-body" style="color: var(--ed-muted); font-size: 13.5px;">
            Belum ada data Host, Co-Host, atau Academic Partner. Klik <strong>+ Tambah Partner</strong> di kanan atas atau setujui dari tab <strong>Pesan &amp; Permintaan</strong>.
        </div>
    @endforelse
</section>
