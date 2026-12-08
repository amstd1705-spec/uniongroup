@php
    $isJournals = ($pubSubTab ?? 'journals') === 'journals';
@endphp

<div class="rv-toolbar" style="margin-bottom: 16px;">
    <nav class="rv-tabs" aria-label="Pilih katalog publikasi">
        <a href="{{ route('portal.admin', ['tab' => 'publikasi', 'sub' => 'journals']) }}" class="{{ $isJournals ? 'is-active' : '' }}">Journals ({{ $stats['journals_total'] ?? 0 }})</a>
        <a href="{{ route('portal.admin', ['tab' => 'publikasi', 'sub' => 'proceedings']) }}" class="{{ ! $isJournals ? 'is-active' : '' }}">Proceeding ({{ $stats['proceedings_total'] ?? 0 }})</a>
    </nav>

    <form method="GET" action="{{ route('portal.admin') }}" class="adm-search-form">
        <input type="hidden" name="tab" value="publikasi">
        <input type="hidden" name="sub" value="{{ $isJournals ? 'journals' : 'proceedings' }}">
        @if ($isJournals)
            <select name="category" onchange="this.form.submit()" class="rv-select" style="max-width: 170px;">
                <option value="">All Tracks</option>
                @foreach ($journalCategories as $cKey => $cLabel)
                    <option value="{{ $cKey }}" {{ ($categoryFilter ?? '') === $cKey ? 'selected' : '' }}>{{ $cLabel }}</option>
                @endforeach
            </select>
        @endif
        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="{{ $isJournals ? 'Cari journal, ISSN, publisher...' : 'Cari proceeding, ISBN...' }}" class="adm-search-input">
        <button type="submit" class="ed-btn ed-btn-ghost ed-btn-sm">Cari</button>
        @if (($search ?? '') !== '' || ($categoryFilter ?? '') !== '')
            <a href="{{ route('portal.admin', ['tab' => 'publikasi', 'sub' => $isJournals ? 'journals' : 'proceedings']) }}" class="ed-btn ed-btn-subtle ed-btn-sm">Reset</a>
        @endif
    </form>
</div>

@if ($isJournals)
    <div id="admin-new-journal" class="ed-panel" style="display: none; margin-bottom: 20px;">
        <div class="ed-panel-head">
            <h2 class="ed-panel-title">Tambah Daftar Journal</h2>
            <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-new-journal">Tutup</button>
        </div>
        <div class="ed-panel-body">
            <form method="POST" action="{{ route('portal.admin.journals.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="ed-form-grid">
                    <div class="ed-field">
                        <label>Category (Track)</label>
                        <select name="category" required>
                            @foreach ($journalCategories as $cKey => $cLabel)
                                <option value="{{ $cKey }}">{{ $cLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ed-field"><label>Journal Abbreviation</label><input name="abbreviation" required placeholder="Contoh: JRET"></div>
                    <div class="ed-field"><label>e-ISSN</label><input name="e_issn" placeholder="Contoh: 2443-0668"></div>
                    <div class="ed-field"><label>p-ISSN</label><input name="p_issn" placeholder="Contoh: 2406-9019"></div>
                    <div class="ed-field ed-field-full"><label>Journal Full Name</label><input name="full_name" required placeholder="Contoh: Journal of Research in Ecotourism and Tourism"></div>
                    <div class="ed-field"><label>Publisher</label><input name="publisher" placeholder="Contoh: Warmadewa University Press"></div>
                    <div class="ed-field"><label>Upload Cover (JPG/PNG/WEBP/SVG)</label><input type="file" name="cover" accept="image/jpeg,image/png,image/webp,image/svg+xml" style="font-size: 13px;"></div>
                    <div class="ed-field ed-field-full"><label>Short Description about the Journal</label><textarea name="short_description" rows="3" placeholder="Deskripsi singkat ruang lingkup jurnal..."></textarea></div>
                    <div class="ed-field"><label>URL Journal</label><input name="url_journal" type="url" placeholder="https://ejournal.warmadewa.ac.id/index.php/jret"></div>
                    <div class="ed-field"><label>URL Current Journal</label><input name="url_current" type="url" placeholder="https://ejournal.warmadewa.ac.id/index.php/jret/issue/current"></div>
                    <div class="ed-field"><label>URL Indexing</label><input name="url_indexing" type="url" placeholder="https://..."></div>
                    <div class="ed-field"><label>Urutan Tampil</label><input name="sort_order" type="number" min="0" value="1"></div>
                    <div class="ed-field ed-field-full">
                        <label style="display: inline-flex; align-items: center; gap: 7px; cursor: pointer;">
                            <input type="checkbox" name="is_visible" value="1" checked style="width: auto;">
                            Langsung Show di halaman publik /journal
                        </label>
                    </div>
                </div>
                <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Journal</button>
                </div>
            </form>
        </div>
    </div>

    <section class="ed-panel">
        @forelse ($journals as $j)
            <article class="adm-row">
                <div class="adm-row-main">
                    <div class="adm-row-top">
                        <span class="ed-code">{{ $j->abbreviation }}</span>
                        <span class="ed-code">{{ $j->categoryLabel() }}</span>
                        <span class="ed-status {{ ($j->status ?? 'approved') === 'rejected' ? 'is-err' : ($j->is_visible ? 'is-ok' : 'is-warn') }}">
                            <span class="ed-dot {{ ($j->status ?? 'approved') === 'rejected' ? 'is-err' : ($j->is_visible ? 'is-ok' : 'is-warn') }}"></span>
                            {{ ($j->status ?? 'approved') === 'rejected' ? 'Ditolak' : ($j->is_visible ? 'Show di /journal' : 'Menunggu Review') }}
                        </span>
                    </div>
                    <div class="adm-row-title" style="display: flex; align-items: center; gap: 12px; margin-top: 6px;">
                        <img src="{{ $j->coverUrl() }}" alt="{{ $j->full_name }}" style="width: 44px; height: 58px; object-fit: cover; border-radius: 4px; border: 1px solid var(--ed-rule); flex-shrink: 0;">
                        <div>
                            <span style="display: block;">{{ $j->full_name }}</span>
                            <span class="adm-row-sub-inline" style="font-size: 12.5px; color: var(--ed-muted);">
                                {{ $j->publisher ?: '—' }}
                                @if ($j->e_issn) &middot; e-ISSN: {{ $j->e_issn }} @endif
                                @if ($j->p_issn) &middot; p-ISSN: {{ $j->p_issn }} @endif
                            </span>
                        </div>
                    </div>
                    @if ($j->short_description)
                        <p class="adm-row-note">{{ \Illuminate\Support\Str::limit($j->short_description, 170) }}</p>
                    @endif
                    <div class="adm-row-meta" style="margin-top: 4px;">
                        @if ($j->url_journal)<a href="{{ $j->url_journal }}" target="_blank" rel="noopener noreferrer" style="color: var(--ed-brand); text-decoration: underline;">URL Journal ↗</a>@endif
                        @if ($j->url_current)<a href="{{ $j->url_current }}" target="_blank" rel="noopener noreferrer" style="color: var(--ed-brand); text-decoration: underline;">Current Issue ↗</a>@endif
                        @if ($j->url_indexing)<a href="{{ $j->url_indexing }}" target="_blank" rel="noopener noreferrer" style="color: var(--ed-brand); text-decoration: underline;">Indexing ↗</a>@endif
                    </div>
                </div>

                <div class="adm-row-side">
                    <div class="adm-actions">
                        @if (($j->status ?? 'approved') === 'pending')
                            <form method="POST" action="{{ route('portal.admin.journals.approve', $j) }}">
                                @csrf
                                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">✓ Approve</button>
                            </form>
                            <form method="POST" action="{{ route('portal.admin.journals.reject', $j) }}">
                                @csrf
                                <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Tolak</button>
                            </form>
                        @elseif (($j->status ?? 'approved') === 'rejected')
                            <form method="POST" action="{{ route('portal.admin.journals.approve', $j) }}">
                                @csrf
                                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">✓ Approve</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('portal.admin.journals.visibility', $j) }}">
                                @csrf
                                <button type="submit" class="ed-btn {{ $j->is_visible ? 'ed-btn-primary' : 'ed-btn-ghost' }} ed-btn-sm">
                                    {{ $j->is_visible ? 'Show · Klik Hide' : 'Hide · Klik Show' }}
                                </button>
                            </form>
                        @endif

                        <details class="adm-action-pop">
                            <summary class="ed-btn ed-btn-ghost ed-btn-sm">Edit</summary>
                            <form method="POST" action="{{ route('portal.admin.journals.update', $j) }}" class="adm-pop-form" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')
                                <div class="ed-field">
                                    <label>Category (Track)</label>
                                    <select name="category" required>
                                        @foreach ($journalCategories as $cKey => $cLabel)
                                            <option value="{{ $cKey }}" {{ $j->category === $cKey ? 'selected' : '' }}>{{ $cLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Journal Abbreviation</label><input name="abbreviation" value="{{ $j->abbreviation }}" required></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Journal Full Name</label><input name="full_name" value="{{ $j->full_name }}" required></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>e-ISSN</label><input name="e_issn" value="{{ $j->e_issn }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>p-ISSN</label><input name="p_issn" value="{{ $j->p_issn }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Publisher</label><input name="publisher" value="{{ $j->publisher }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Ganti Cover (Opsional)</label><input type="file" name="cover" accept="image/jpeg,image/png,image/webp,image/svg+xml" style="font-size: 12px;"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Short Description</label><textarea name="short_description" rows="2">{{ $j->short_description }}</textarea></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>URL Journal</label><input name="url_journal" type="url" value="{{ $j->url_journal }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>URL Current Journal</label><input name="url_current" type="url" value="{{ $j->url_current }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>URL Indexing</label><input name="url_indexing" type="url" value="{{ $j->url_indexing }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Urutan Tampil</label><input name="sort_order" type="number" min="0" value="{{ $j->sort_order }}"></div>
                                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan</button>
                            </form>
                        </details>

                        <form method="POST" action="{{ route('portal.admin.journals.destroy', $j) }}" onsubmit="return confirm('Hapus journal {{ $j->full_name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="ed-panel-body" style="color: var(--ed-muted); font-size: 13.5px;">
                Belum ada daftar journal. Klik <strong>+ Tambah Journal</strong> di kanan atas.
            </div>
        @endforelse
    </section>
@else
    <div id="admin-new-proceeding" class="ed-panel" style="display: none; margin-bottom: 20px;">
        <div class="ed-panel-head">
            <h2 class="ed-panel-title">Tambah Daftar Proceeding</h2>
            <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-new-proceeding">Tutup</button>
        </div>
        <div class="ed-panel-body">
            <form method="POST" action="{{ route('portal.admin.proceedings.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="ed-form-grid">
                    <div class="ed-field"><label>e-ISBN</label><input name="e_isbn" placeholder="Contoh: 978-623-0000-01-4"></div>
                    <div class="ed-field"><label>p-ISBN</label><input name="p_isbn" placeholder="Contoh: 978-623-0000-02-1"></div>
                    <div class="ed-field"><label>Proceeding Abbreviation</label><input name="abbreviation" required placeholder="Contoh: ICSoLT-PROC 2027"></div>
                    <div class="ed-field"><label>Publisher</label><input name="publisher" placeholder="Contoh: ICSoLT Academic Press"></div>
                    <div class="ed-field ed-field-full"><label>Proceeding Full Name</label><input name="full_name" required placeholder="Contoh: Proceedings of the International Conference on Social Sciences, Language, and Tourism"></div>
                    <div class="ed-field ed-field-full"><label>Conference Name</label><input name="conference_name" placeholder="Contoh: ICSoLT 2027 · Bali, Indonesia · 19–21 August 2027"></div>
                    <div class="ed-field ed-field-full"><label>Short Description about the Proceedings</label><textarea name="short_description" rows="3" placeholder="Ringkasan volume prosiding..."></textarea></div>
                    <div class="ed-field"><label>Upload Cover (JPG/PNG/WEBP/SVG)</label><input type="file" name="cover" accept="image/jpeg,image/png,image/webp,image/svg+xml" style="font-size: 13px;"></div>
                    <div class="ed-field"><label>Urutan Tampil</label><input name="sort_order" type="number" min="0" value="1"></div>
                    <div class="ed-field"><label>URL Proceedings</label><input name="url_proceedings" type="url" placeholder="https://www.mdpi.com/2504-3900/45/1"></div>
                    <div class="ed-field"><label>URL Indexing</label><input name="url_indexing" type="url" placeholder="https://..."></div>
                    <div class="ed-field ed-field-full">
                        <label style="display: inline-flex; align-items: center; gap: 7px; cursor: pointer;">
                            <input type="checkbox" name="is_visible" value="1" checked style="width: auto;">
                            Langsung Show di halaman publik /proceedings
                        </label>
                    </div>
                </div>
                <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Proceeding</button>
                </div>
            </form>
        </div>
    </div>

    <section class="ed-panel">
        @forelse ($proceedings as $pr)
            <article class="adm-row">
                <div class="adm-row-main">
                    <div class="adm-row-top">
                        <span class="ed-code">{{ $pr->abbreviation }}</span>
                        <span class="ed-status {{ ($pr->status ?? 'approved') === 'rejected' ? 'is-err' : ($pr->is_visible ? 'is-ok' : 'is-warn') }}">
                            <span class="ed-dot {{ ($pr->status ?? 'approved') === 'rejected' ? 'is-err' : ($pr->is_visible ? 'is-ok' : 'is-warn') }}"></span>
                            {{ ($pr->status ?? 'approved') === 'rejected' ? 'Ditolak' : ($pr->is_visible ? 'Show di /proceedings' : 'Menunggu Review') }}
                        </span>
                    </div>
                    <div class="adm-row-title" style="display: flex; align-items: center; gap: 12px; margin-top: 6px;">
                        <img src="{{ $pr->coverUrl() }}" alt="{{ $pr->full_name }}" style="width: 44px; height: 58px; object-fit: cover; border-radius: 4px; border: 1px solid var(--ed-rule); flex-shrink: 0;">
                        <div>
                            <span style="display: block;">{{ $pr->full_name }}</span>
                            <span class="adm-row-sub-inline" style="font-size: 12.5px; color: var(--ed-muted);">
                                {{ $pr->conference_name ?: $pr->publisher }}
                                @if ($pr->e_isbn) &middot; e-ISBN: {{ $pr->e_isbn }} @endif
                                @if ($pr->p_isbn) &middot; p-ISBN: {{ $pr->p_isbn }} @endif
                            </span>
                        </div>
                    </div>
                    @if ($pr->short_description)
                        <p class="adm-row-note">{{ \Illuminate\Support\Str::limit($pr->short_description, 170) }}</p>
                    @endif
                    <div class="adm-row-meta" style="margin-top: 4px;">
                        @if ($pr->publisher)<span>Publisher: {{ $pr->publisher }}</span>@endif
                        @if ($pr->url_proceedings)<a href="{{ $pr->url_proceedings }}" target="_blank" rel="noopener noreferrer" style="color: var(--ed-brand); text-decoration: underline;">URL Proceedings ↗</a>@endif
                        @if ($pr->url_indexing)<a href="{{ $pr->url_indexing }}" target="_blank" rel="noopener noreferrer" style="color: var(--ed-brand); text-decoration: underline;">Indexing ↗</a>@endif
                    </div>
                </div>

                <div class="adm-row-side">
                    <div class="adm-actions">
                        @if (($pr->status ?? 'approved') === 'pending')
                            <form method="POST" action="{{ route('portal.admin.proceedings.approve', $pr) }}">
                                @csrf
                                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">✓ Approve</button>
                            </form>
                            <form method="POST" action="{{ route('portal.admin.proceedings.reject', $pr) }}">
                                @csrf
                                <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Tolak</button>
                            </form>
                        @elseif (($pr->status ?? 'approved') === 'rejected')
                            <form method="POST" action="{{ route('portal.admin.proceedings.approve', $pr) }}">
                                @csrf
                                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">✓ Approve</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('portal.admin.proceedings.visibility', $pr) }}">
                                @csrf
                                <button type="submit" class="ed-btn {{ $pr->is_visible ? 'ed-btn-primary' : 'ed-btn-ghost' }} ed-btn-sm">
                                    {{ $pr->is_visible ? 'Show · Klik Hide' : 'Hide · Klik Show' }}
                                </button>
                            </form>
                        @endif

                        <details class="adm-action-pop">
                            <summary class="ed-btn ed-btn-ghost ed-btn-sm">Edit</summary>
                            <form method="POST" action="{{ route('portal.admin.proceedings.update', $pr) }}" class="adm-pop-form" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')
                                <div class="ed-field"><label>e-ISBN</label><input name="e_isbn" value="{{ $pr->e_isbn }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>p-ISBN</label><input name="p_isbn" value="{{ $pr->p_isbn }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Proceeding Abbreviation</label><input name="abbreviation" value="{{ $pr->abbreviation }}" required></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Proceeding Full Name</label><input name="full_name" value="{{ $pr->full_name }}" required></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Conference Name</label><input name="conference_name" value="{{ $pr->conference_name }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Publisher</label><input name="publisher" value="{{ $pr->publisher }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Ganti Cover (Opsional)</label><input type="file" name="cover" accept="image/jpeg,image/png,image/webp,image/svg+xml" style="font-size: 12px;"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Short Description</label><textarea name="short_description" rows="2">{{ $pr->short_description }}</textarea></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>URL Proceedings</label><input name="url_proceedings" type="url" value="{{ $pr->url_proceedings }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>URL Indexing</label><input name="url_indexing" type="url" value="{{ $pr->url_indexing }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Urutan Tampil</label><input name="sort_order" type="number" min="0" value="{{ $pr->sort_order }}"></div>
                                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan</button>
                            </form>
                        </details>

                        <form method="POST" action="{{ route('portal.admin.proceedings.destroy', $pr) }}" onsubmit="return confirm('Hapus proceeding {{ $pr->full_name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="ed-panel-body" style="color: var(--ed-muted); font-size: 13.5px;">
                Belum ada daftar proceeding. Klik <strong>+ Tambah Proceeding</strong> di kanan atas.
            </div>
        @endforelse
    </section>
@endif
