@php
    $isGallery = ($newsSubTab ?? 'gallery') === 'gallery';
@endphp

<div class="rv-toolbar" style="margin-bottom: 16px;">
    <nav class="rv-tabs" aria-label="Pilih bagian News & Gallery">
        <a href="{{ route('portal.admin', ['tab' => 'news', 'sub' => 'gallery']) }}" class="{{ $isGallery ? 'is-active' : '' }}">Galeri Foto ({{ count($galleryItems ?? []) }})</a>
        <a href="{{ route('portal.admin', ['tab' => 'news', 'sub' => 'articles']) }}" class="{{ ! $isGallery ? 'is-active' : '' }}">Daftar Berita ({{ count($articleItems ?? []) }})</a>
    </nav>

    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <a href="{{ route('portal.admin.pages.edit', $newsPage) }}" class="ed-btn ed-btn-subtle ed-btn-sm">Sinkron di Website Pages &rarr;</a>
    </div>
</div>

@if ($isGallery)
    <div id="admin-new-gallery" class="ed-panel" style="display: none; margin-bottom: 20px;">
        <div class="ed-panel-head">
            <h2 class="ed-panel-title">Tambah Foto Galeri</h2>
            <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-new-gallery">Tutup</button>
        </div>
        <div class="ed-panel-body">
            <form method="POST" action="{{ route('portal.admin.news.gallery.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="ed-form-grid">
                    <div class="ed-field"><label>Judul Foto</label><input name="title" required placeholder="Contoh: Plenary Keynote Session"></div>
                    <div class="ed-field"><label>Tanggal / Label (Opsional)</label><input name="date" placeholder="Contoh: 19 August 2027"></div>
                    <div class="ed-field ed-field-full"><label>Unggah Foto (JPG/PNG/WEBP/SVG maks. 2 MB)</label><input type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/svg+xml" required style="font-size: 13px;"></div>
                    <div class="ed-field ed-field-full"><label>Caption di Bawah Foto</label><textarea name="caption" rows="2" required placeholder="Keterangan singkat kegiatan pada foto..."></textarea></div>
                </div>
                <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Foto</button>
                </div>
            </form>
        </div>
    </div>

    <section class="ed-panel">
        @forelse ($galleryItems as $idx => $g)
            <article class="adm-row">
                <div class="adm-row-main">
                    <div class="adm-row-title" style="display: flex; align-items: center; gap: 14px;">
                        <img src="{{ asset($g['image'] ?? 'images/gallery/plenary-hall.svg') }}" alt="{{ $g['title'] ?? '' }}" style="width: 84px; height: 54px; object-fit: cover; border-radius: 6px; border: 1px solid var(--ed-rule); flex-shrink: 0;">
                        <div>
                            <span style="display: block;">{{ $g['title'] ?? 'Foto Galeri' }}</span>
                            @if (! empty($g['date']))
                                <span style="font-size: 12px; color: var(--ed-muted);">{{ $g['date'] }}</span>
                            @endif
                        </div>
                    </div>
                    @if (! empty($g['caption']))
                        <p class="adm-row-note">{{ $g['caption'] }}</p>
                    @endif
                </div>
                <div class="adm-row-side">
                    <div class="adm-actions">
                        <details class="adm-action-pop">
                            <summary class="ed-btn ed-btn-ghost ed-btn-sm">Edit</summary>
                            <form method="POST" action="{{ route('portal.admin.news.gallery.update', $idx) }}" class="adm-pop-form" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')
                                <div class="ed-field"><label>Judul Foto</label><input name="title" value="{{ $g['title'] ?? '' }}" required></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Tanggal / Label</label><input name="date" value="{{ $g['date'] ?? '' }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Ganti Foto (Opsional)</label><input type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/svg+xml" style="font-size: 12px;"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Caption</label><textarea name="caption" rows="2" required>{{ $g['caption'] ?? '' }}</textarea></div>
                                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan</button>
                            </form>
                        </details>

                        <form method="POST" action="{{ route('portal.admin.news.gallery.destroy', $idx) }}" onsubmit="return confirm('Hapus foto ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="ed-panel-body" style="color: var(--ed-muted); font-size: 13.5px;">
                Belum ada foto galeri. Klik <strong>+ Tambah Foto</strong> di kanan atas.
            </div>
        @endforelse
    </section>
@else
    <div id="admin-new-article" class="ed-panel" style="display: none; margin-bottom: 20px;">
        <div class="ed-panel-head">
            <h2 class="ed-panel-title">Tambah Artikel Berita</h2>
            <button type="button" class="ed-btn ed-btn-subtle ed-btn-sm" data-toggle-box="admin-new-article">Tutup</button>
        </div>
        <div class="ed-panel-body">
            <form method="POST" action="{{ route('portal.admin.news.articles.store') }}">
                @csrf
                <div class="ed-form-grid">
                    <div class="ed-field"><label>Tanggal</label><input type="date" name="date" value="{{ now()->toDateString() }}" required></div>
                    <div class="ed-field"><label>Kategori / Tag</label><input name="tag" required placeholder="Contoh: Call for Papers / Update"></div>
                    <div class="ed-field ed-field-full"><label>Judul Berita</label><input name="title" required placeholder="Judul pengumuman atau berita..."></div>
                    <div class="ed-field ed-field-full"><label>Ringkasan Singkat</label><textarea name="summary" rows="2" required></textarea></div>
                    <div class="ed-field ed-field-full"><label>Isi Lengkap Berita</label><textarea name="body" rows="4" required></textarea></div>
                    <div class="ed-field"><label>Teks Tautan (Opsional)</label><input name="cta" placeholder="Contoh: Read the call for papers"></div>
                    <div class="ed-field"><label>Link Tautan (Opsional)</label><input name="href" placeholder="Contoh: /join/presenter/call-for-papers"></div>
                </div>
                <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Berita</button>
                </div>
            </form>
        </div>
    </div>

    <section class="ed-panel">
        @forelse ($articleItems as $idx => $art)
            <article class="adm-row">
                <div class="adm-row-main">
                    <div class="adm-row-top">
                        <span class="ed-code">{{ $art['tag'] ?? 'News' }}</span>
                        <span style="font-size: 12px; color: var(--ed-muted);">{{ $art['date'] ?? '' }}</span>
                    </div>
                    <div class="adm-row-title" style="margin-top: 4px;">{{ $art['title'] ?? '' }}</div>
                    @if (! empty($art['summary']))
                        <p class="adm-row-note">{{ $art['summary'] }}</p>
                    @endif
                </div>
                <div class="adm-row-side">
                    <div class="adm-actions">
                        <details class="adm-action-pop">
                            <summary class="ed-btn ed-btn-ghost ed-btn-sm">Edit</summary>
                            <form method="POST" action="{{ route('portal.admin.news.articles.update', $idx) }}" class="adm-pop-form">
                                @csrf
                                @method('PATCH')
                                <div class="ed-field"><label>Tanggal</label><input type="date" name="date" value="{{ $art['date'] ?? '' }}" required></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Kategori / Tag</label><input name="tag" value="{{ $art['tag'] ?? '' }}" required></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Judul Berita</label><input name="title" value="{{ $art['title'] ?? '' }}" required></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Ringkasan</label><textarea name="summary" rows="2" required>{{ $art['summary'] ?? '' }}</textarea></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Isi Lengkap</label><textarea name="body" rows="3" required>{{ $art['body'] ?? '' }}</textarea></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>Teks Tautan (Opsional)</label><input name="cta" value="{{ $art['cta'] ?? '' }}"></div>
                                <div class="ed-field" style="margin-top: 8px;"><label>URL Tautan (Opsional)</label><input name="href" value="{{ $art['href'] ?? '' }}"></div>
                                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm" style="width: 100%; margin-top: 8px;">Simpan</button>
                            </form>
                        </details>

                        <form method="POST" action="{{ route('portal.admin.news.articles.destroy', $idx) }}" onsubmit="return confirm('Hapus berita ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="ed-panel-body" style="color: var(--ed-muted); font-size: 13.5px;">
                Belum ada berita. Klik <strong>+ Tambah Berita</strong> di kanan atas.
            </div>
        @endforelse
    </section>
@endif
