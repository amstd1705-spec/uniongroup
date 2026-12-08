@extends('layouts.portal')

@section('title', 'Edit Halaman: ' . $sitePage->title . ' · Admin')
@section('role_workspace', 'Super Admin')
@section('page_title', 'Edit Halaman: ' . $sitePage->title)
@section('page_subtitle', '/' . $sitePage->path . ' · ' . $sitePage->section_group)

@section('sidebar_nav')
    @include('portal.admin.partials.sidebar', ['activeTab' => 'halaman', 'stats' => $stats])
@endsection

@section('topbar_actions')
@endsection

@section('content')
    <div class="ps-narrow" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 14px;">
        <a href="{{ route('portal.admin', ['tab' => 'halaman']) }}" class="ed-btn ed-btn-subtle ed-btn-sm">&larr; Semua Halaman</a>
        <div style="display: flex; align-items: center; gap: 8px;">
            <a href="{{ url($sitePage->path) }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Halaman ↗</a>
            @if ($sitePage->is_customized)
                <form method="POST" action="{{ route('portal.admin.pages.reset', $sitePage) }}" onsubmit="return confirm('Kembalikan halaman ini ke konten bawaan?');">
                    @csrf
                    <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Reset Bawaan</button>
                </form>
            @endif
        </div>
    </div>
    <form method="POST" action="{{ route('portal.admin.pages.update', $sitePage) }}" id="cms-page-form" class="ps-narrow">
        @csrf
        @method('PATCH')
        <input type="hidden" name="blocks_json" id="cms-blocks-json">

        <div class="ed-panel" style="margin-bottom: 16px; background: #F8FAFC;">
            <div class="ed-panel-body" style="padding: 12px 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                <span style="font-size: 13px; color: var(--ed-ink);">
                    Ubah judul, deskripsi &amp; isi halaman lalu klik <strong>Simpan Perubahan</strong>.
                </span>
                <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Perubahan</button>
            </div>
        </div>

        <section class="ed-panel" style="margin-bottom: 20px;">
            <div class="ed-panel-head">
                <div>
                    <h2 class="ed-panel-title">1. Judul &amp; Deskripsi Utama Halaman</h2>
                    <p class="ed-panel-sub">Tampil di bagian atas halaman (banner judul).</p>
                </div>
            </div>
            <div class="ed-panel-body">
                <div class="ed-form-grid">
                    <div class="ed-field">
                        <label>Judul Halaman</label>
                        <input name="title" value="{{ old('title', $sitePage->title) }}" required>
                    </div>
                    <div class="ed-field">
                        <label>Label Kecil di Atas Judul</label>
                        <input name="eyebrow" value="{{ old('eyebrow', $sitePage->eyebrow) }}" placeholder="Contoh: Conference Info">
                    </div>
                    <div class="ed-field ed-field-full">
                        <label>Deskripsi Pengantar Halaman</label>
                        <textarea name="lead" rows="3" placeholder="Tulis deskripsi singkat halaman...">{{ old('lead', $sitePage->lead) }}</textarea>
                    </div>
                    <div class="ed-field">
                        <label>Teks Tombol Atas (Opsional)</label>
                        <input name="cta_label" value="{{ old('cta_label', $sitePage->cta_label) }}" placeholder="Kosongkan jika tidak perlu tombol">
                    </div>
                    <div class="ed-field">
                        <label>Tujuan Link Tombol Atas (Opsional)</label>
                        <input name="cta_href" value="{{ old('cta_href', $sitePage->cta_href) }}" placeholder="Contoh: /abstract-submission">
                    </div>
                </div>
            </div>
        </section>

        <section class="ed-panel">
            <div class="ed-panel-head" style="flex-wrap: wrap; gap: 10px;">
                <div>
                    <h2 class="ed-panel-title">2. Isi &amp; Bagian Konten Halaman</h2>
                    <p class="ed-panel-sub">Edit teks, judul bagian, poin daftar, tabel, logo partner, maupun foto galeri.</p>
                </div>
                <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                    <button type="button" id="cms-expand-all" class="ed-btn ed-btn-subtle ed-btn-sm">Buka Semua</button>
                    <button type="button" id="cms-collapse-all" class="ed-btn ed-btn-subtle ed-btn-sm">Tutup Semua</button>
                    <select id="cms-add-type" class="rv-select" style="max-width: 195px;">
                        <option value="prose">+ Teks &amp; Paragraf</option>
                        <option value="checklist">+ Daftar Poin</option>
                        <option value="cards">+ Kartu Informasi</option>
                        <option value="partners">+ Daftar Partner &amp; Logo</option>
                        <option value="gallery">+ Galeri Foto &amp; Caption</option>
                        <option value="cta_banner">+ Kotak Ajakan (CTA)</option>
                        <option value="table">+ Tabel Data</option>
                        <option value="steps">+ Langkah Bernomor</option>
                        <option value="facts">+ Info Singkat</option>
                        <option value="faq">+ Tanya Jawab (FAQ)</option>
                        <option value="notice">+ Kotak Catatan</option>
                        <option value="news">+ Daftar Berita</option>
                        <option value="people">+ Profil Pembicara</option>
                        <option value="links">+ Tautan Terkait</option>
                    </select>
                    <button type="button" id="cms-add-btn" class="ed-btn ed-btn-ghost ed-btn-sm">+ Tambah Bagian</button>
                </div>
            </div>

            <div class="ed-panel-body" id="cms-blocks-root" style="display: flex; flex-direction: column; gap: 12px;"></div>

            <div style="padding: 16px 22px; border-top: 1px solid var(--ed-rule); display: flex; justify-content: flex-end; gap: 8px;">
                <a href="{{ route('portal.admin', ['tab' => 'halaman']) }}" class="ed-btn ed-btn-subtle ed-btn-sm">Batal</a>
                <button type="submit" class="ed-btn ed-btn-primary">Simpan Perubahan</button>
            </div>
        </section>
    </form>
@endsection

@push('portal_scripts')
<script>
(function () {
    const UPLOAD_URL = @json(route('portal.admin.pages.upload-media'));
    const CSRF_TOKEN = @json(csrf_token());
    const ASSET_BASE = @json(rtrim(asset(''), '/'));

    const TYPE_LABELS = {
        prose: 'Teks & Paragraf',
        notice: 'Kotak Catatan',
        checklist: 'Daftar Poin',
        cards: 'Kartu Informasi',
        partners: 'Daftar Partner & Logo',
        gallery: 'Galeri Foto & Caption',
        cta_banner: 'Kotak Ajakan (CTA)',
        people: 'Profil Pembicara / Tokoh',
        table: 'Tabel Data',
        steps: 'Langkah Bernomor',
        timeline: 'Linimasa Tanggal',
        facts: 'Info Singkat',
        faq: 'Tanya Jawab (FAQ)',
        news: 'Daftar Berita',
        excursion_planner: 'Destinasi Wisata Bali',
        links: 'Tautan Terkait',
        form: 'Formulir Pendaftaran'
    };

    const DEFAULTS = {
        prose: { heading: '', paragraphs_text: '', read_more_text: '' },
        notice: { tone: 'info', text: '' },
        checklist: { heading: '', intro: '', items_text: '' },
        cards: { heading: '', intro: '', cols: '2', items: [{ title: '', tag: '', text: '', href: '', cta: '', read_more_text: '', links: [], members: [] }] },
        partners: {
            heading: '',
            intro: '',
            groups: [{
                kicker: '',
                title: 'Academic Partners',
                layout: 'grid',
                description: '',
                items: [{ role: 'Academic Partner', name: '', location: '', logo: 'images/partners/academic-partner.svg', summary: '', cta_label: 'Contact Coordinator', cta_href: '#partner-form' }]
            }]
        },
        gallery: {
            heading: 'Photo Gallery',
            intro: '',
            items: [{ image: 'images/gallery/plenary-hall.svg', title: '', caption: '', date: '' }]
        },
        cta_banner: {
            kicker: '',
            heading: '',
            text: '',
            primary_label: '',
            primary_href: '',
            secondary_label: '',
            secondary_href: ''
        },
        people: { heading: '', intro: '', slider: false, items: [{ name: '', role: '', affiliation: '', talk: '', photo: 'images/portraits/member-1.svg', read_more: '' }] },
        table: { heading: '', sub: '', intro: '', head_text: 'Kolom 1 | Kolom 2', rows_text: 'Isi 1 | Isi 2', note: '' },
        steps: { heading: '', items: [{ title: '', text: '' }] },
        timeline: { heading: '', items: [{ date: '', title: '', text: '', highlight: false }] },
        facts: { heading: '', items: [{ label: '', value: '' }] },
        faq: { heading: '', items: [{ q: '', a: '' }] },
        news: { items: [{ date: '{{ now()->toDateString() }}', tag: 'Update', title: '', summary: '', body: '', href: '', cta: '' }] },
        excursion_planner: { heading: '', intro: '', items: [{ title: '', day: '', duration: '', text: '' }] },
        links: { heading: '', items: [{ label: '', href: '' }] },
        form: { enquiry_type: 'contact', id: '', heading: '', intro: '', default_partner_role: '' }
    };

    let blocks = @json($formBlocks);
    const root = document.getElementById('cms-blocks-root');
    const hiddenInput = document.getElementById('cms-blocks-json');
    const form = document.getElementById('cms-page-form');

    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    const assetUrl = (p) => {
        const s = String(p || '').trim();
        if (!s) return '';
        if (s.startsWith('http://') || s.startsWith('https://')) return s;
        return ASSET_BASE + '/' + s.replace(/^\/+/, '');
    };

    const bindInput = (el, obj, key, isBool = false) => {
        el.addEventListener(isBool ? 'change' : 'input', () => {
            obj[key] = isBool ? el.checked : el.value;
        });
    };

    const addText = (grid, label, obj, key, full = false, type = 'text', placeholder = '') => {
        const wrap = document.createElement('div');
        wrap.className = 'ed-field' + (full ? ' ed-field-full' : '');
        wrap.innerHTML = `<label>${label}</label><input type="${type}" value="${esc(obj[key])}" placeholder="${esc(placeholder)}">`;
        bindInput(wrap.querySelector('input'), obj, key);
        grid.appendChild(wrap);
    };

    const addArea = (grid, label, obj, key, rows = 3, full = true, placeholder = '') => {
        const wrap = document.createElement('div');
        wrap.className = 'ed-field' + (full ? ' ed-field-full' : '');
        wrap.innerHTML = `<label>${label}</label><textarea rows="${rows}" placeholder="${esc(placeholder)}">${esc(obj[key])}</textarea>`;
        bindInput(wrap.querySelector('textarea'), obj, key);
        grid.appendChild(wrap);
    };

    const addSelect = (grid, label, obj, key, opts, full = false) => {
        const wrap = document.createElement('div');
        wrap.className = 'ed-field' + (full ? ' ed-field-full' : '');
        wrap.innerHTML = `<label>${label}</label><select>${opts.map(([v, l]) => `<option value="${esc(v)}" ${String(obj[key] ?? '') === String(v) ? 'selected' : ''}>${esc(l)}</option>`).join('')}</select>`;
        bindInput(wrap.querySelector('select'), obj, key);
        grid.appendChild(wrap);
    };

    const addCheck = (grid, label, obj, key) => {
        const wrap = document.createElement('div');
        wrap.className = 'ed-field ed-field-full';
        wrap.innerHTML = `<label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;"><input type="checkbox" style="width:auto;" ${obj[key] ? 'checked' : ''}> ${label}</label>`;
        bindInput(wrap.querySelector('input'), obj, key, true);
        grid.appendChild(wrap);
    };

    const addMediaField = (grid, label, obj, key) => {
        const wrap = document.createElement('div');
        wrap.className = 'ed-field ed-field-full';
        const previewSrc = assetUrl(obj[key]);
        wrap.innerHTML = `
            <label>${label}</label>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <img class="cms-media-thumb" src="${esc(previewSrc)}" alt="" style="width:54px;height:40px;object-fit:contain;border:1px solid var(--ed-rule);border-radius:6px;background:#fff;padding:2px;${previewSrc ? '' : 'display:none;'}">
                <input type="text" class="cms-media-path" value="${esc(obj[key])}" placeholder="images/..." style="flex:1;min-width:180px;">
                <label class="ed-btn ed-btn-ghost ed-btn-sm" style="cursor:pointer;margin:0;">
                    <span class="cms-upload-text">Unggah Gambar / Logo</span>
                    <input type="file" accept="image/jpeg,image/png,image/webp,image/svg+xml" style="display:none;">
                </label>
            </div>
        `;
        const pathInput = wrap.querySelector('.cms-media-path');
        const thumb = wrap.querySelector('.cms-media-thumb');
        const fileInput = wrap.querySelector('input[type="file"]');
        const uploadTxt = wrap.querySelector('.cms-upload-text');

        pathInput.addEventListener('input', () => {
            obj[key] = pathInput.value;
            const u = assetUrl(pathInput.value);
            if (u) {
                thumb.src = u;
                thumb.style.display = 'block';
            } else {
                thumb.style.display = 'none';
            }
        });

        fileInput.addEventListener('change', async () => {
            const file = fileInput.files && fileInput.files[0];
            if (!file) return;
            uploadTxt.textContent = 'Mengunggah...';
            try {
                const fd = new FormData();
                fd.append('file', file);
                const res = await fetch(UPLOAD_URL, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
                    body: fd
                });
                const data = await res.json();
                if (res.ok && data.path) {
                    obj[key] = data.path;
                    pathInput.value = data.path;
                    thumb.src = data.url;
                    thumb.style.display = 'block';
                } else {
                    alert(data.message || 'Gagal mengunggah gambar.');
                }
            } catch (e) {
                alert('Gagal mengunggah gambar.');
            } finally {
                uploadTxt.textContent = 'Unggah Gambar / Logo';
                fileInput.value = '';
            }
        });

        grid.appendChild(wrap);
    };

    const renderRepeater = (container, arr, templateObj, renderItemFn, addLabel, itemLabelPrefix = 'Item') => {
        const list = document.createElement('div');
        list.style.cssText = 'display:flex;flex-direction:column;gap:10px;margin-top:10px;';

        const draw = () => {
            list.innerHTML = '';
            arr.forEach((item, idx) => {
                const card = document.createElement('div');
                card.style.cssText = 'border:1px solid var(--ed-rule);border-radius:6px;padding:12px;background:var(--ed-paper-tint);';
                const top = document.createElement('div');
                top.style.cssText = 'display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;font-size:12px;font-weight:600;color:var(--ed-muted);';
                top.innerHTML = `<span>${esc(itemLabelPrefix)} #${idx + 1}</span>`;
                const rm = document.createElement('button');
                rm.type = 'button';
                rm.className = 'ed-btn ed-btn-subtle ed-btn-sm';
                rm.textContent = 'Hapus';
                rm.onclick = () => { arr.splice(idx, 1); draw(); };
                top.appendChild(rm);
                card.appendChild(top);

                const grid = document.createElement('div');
                grid.className = 'ed-form-grid';
                renderItemFn(grid, item, card);
                card.appendChild(grid);
                list.appendChild(card);
            });
        };

        const addBtn = document.createElement('button');
        addBtn.type = 'button';
        addBtn.className = 'ed-btn ed-btn-ghost ed-btn-sm';
        addBtn.style.marginTop = '8px';
        addBtn.textContent = addLabel;
        addBtn.onclick = () => {
            arr.push(JSON.parse(JSON.stringify(templateObj)));
            draw();
        };

        container.appendChild(list);
        container.appendChild(addBtn);
        draw();
    };

    const renderBlockBody = (body, block) => {
        const d = block.data;
        const grid = document.createElement('div');
        grid.className = 'ed-form-grid';
        body.appendChild(grid);

        switch (block.type) {
            case 'prose':
                addText(grid, 'Judul Bagian (Opsional)', d, 'heading', true);
                addArea(grid, 'Isi Paragraf (pisahkan antar paragraf dengan Enter 2x)', d, 'paragraphs_text', 6);
                addArea(grid, 'Teks Read More (Opsional)', d, 'read_more_text', 3);
                break;
            case 'notice':
                addSelect(grid, 'Gaya Kotak', d, 'tone', [['info', 'Catatan Biasa'], ['important', 'Penting / Peringatan']], true);
                addArea(grid, 'Isi Pemberitahuan', d, 'text', 3);
                break;
            case 'checklist':
                addText(grid, 'Judul Daftar Poin', d, 'heading', true);
                addText(grid, 'Pengantar Singkat (Opsional)', d, 'intro', true);
                addArea(grid, 'Daftar Poin (tulis 1 poin per baris)', d, 'items_text', 6);
                break;
            case 'table':
                addText(grid, 'Judul Tabel', d, 'heading', false);
                addText(grid, 'Subjudul (Opsional)', d, 'sub', false);
                addArea(grid, 'Pengantar Tabel (Opsional)', d, 'intro', 2);
                addText(grid, 'Nama Kolom (pisahkan dengan tanda | )', d, 'head_text', true);
                addArea(grid, 'Isi Baris Tabel (1 baris per line, pisahkan kolom dengan | )', d, 'rows_text', 6);
                addArea(grid, 'Catatan Bawah Tabel (Opsional)', d, 'note', 2);
                break;
            case 'partners':
                addText(grid, 'Judul Bagian (Opsional)', d, 'heading', true);
                addArea(grid, 'Pengantar Singkat (Opsional)', d, 'intro', 2);
                d.groups = Array.isArray(d.groups) ? d.groups : [];
                renderRepeater(body, d.groups, DEFAULTS.partners.groups[0], (g, grp, grpCard) => {
                    addText(g, 'Judul Kelompok Partner', grp, 'title', false, 'text', 'Contoh: Our Partners / Academic Partners');
                    addSelect(g, 'Tampilan Kolom', grp, 'layout', [['featured', 'Tengah Besar (1–2 Logo Utama)'], ['grid', 'Grid Sejajar (3–4 Logo)']], false);
                    addText(g, 'Label Kecil Atas (Opsional)', grp, 'kicker', true);
                    addArea(g, 'Deskripsi Kelompok (Opsional)', grp, 'description', 2);
                    grp.items = Array.isArray(grp.items) ? grp.items : [];
                    renderRepeater(grpCard, grp.items, DEFAULTS.partners.groups[0].items[0], (ig, org) => {
                        addMediaField(ig, 'Logo Institusi', org, 'logo');
                        addText(ig, 'Peran (Contoh: Co-Hosting Partner / Academic Partner)', org, 'role');
                        addText(ig, 'Nama Universitas / Institusi', org, 'name');
                        addText(ig, 'Kota / Negara (Contoh: Bali, Indonesia)', org, 'location');
                        addText(ig, 'Teks Tombol (Opsional, mis: Contact Coordinator)', org, 'cta_label');
                        addText(ig, 'Link Tombol (Opsional, mis: #partner-form)', org, 'cta_href');
                        addArea(ig, 'Ringkasan Singkat (Opsional)', org, 'summary', 2);
                    }, '+ Tambah Institusi Partner', 'Partner');
                }, '+ Tambah Kelompok Partner', 'Kelompok');
                break;
            case 'gallery':
                addText(grid, 'Judul Galeri', d, 'heading', true);
                addArea(grid, 'Pengantar Galeri (Opsional)', d, 'intro', 2);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.gallery.items[0], (g, item) => {
                    addMediaField(g, 'Foto Galeri', item, 'image');
                    addText(g, 'Judul Foto', item, 'title');
                    addText(g, 'Tanggal / Label Kecil (Opsional)', item, 'date');
                    addArea(g, 'Caption / Keterangan di Bawah Foto', item, 'caption', 2);
                }, '+ Tambah Foto Galeri', 'Foto');
                break;
            case 'cta_banner':
                addText(grid, 'Label Kecil Atas (Opsional)', d, 'kicker');
                addText(grid, 'Judul Kotak Ajakan', d, 'heading');
                addArea(grid, 'Deskripsi Singkat', d, 'text', 2);
                addText(grid, 'Teks Tombol Utama', d, 'primary_label');
                addText(grid, 'Link Tombol Utama', d, 'primary_href');
                addText(grid, 'Teks Tombol Kedua (Opsional)', d, 'secondary_label');
                addText(grid, 'Link Tombol Kedua (Opsional)', d, 'secondary_href');
                break;
            case 'people':
                addText(grid, 'Judul Bagian', d, 'heading', true);
                addArea(grid, 'Pengantar (Opsional)', d, 'intro', 2);
                addCheck(grid, 'Tampilkan sebagai Slider Geser', d, 'slider');
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.people.items[0], (g, item) => {
                    addMediaField(g, 'Foto Profil', item, 'photo');
                    addText(g, 'Nama Lengkap & Gelar', item, 'name');
                    addText(g, 'Peran / Jabatan', item, 'role');
                    addText(g, 'Institusi & Negara', item, 'affiliation', true);
                    addText(g, 'Judul Topik / Paparan (Opsional)', item, 'talk', true);
                    addArea(g, 'Biografi Singkat (Opsional)', item, 'read_more', 2);
                }, '+ Tambah Profil', 'Profil');
                break;
            case 'cards':
                addText(grid, 'Judul Bagian (Opsional)', d, 'heading', false);
                addSelect(grid, 'Jumlah Kolom', d, 'cols', [['1', '1 Kolom'], ['2', '2 Kolom'], ['3', '3 Kolom'], ['4', '4 Kolom']], false);
                addArea(grid, 'Pengantar (Opsional)', d, 'intro', 2);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.cards.items[0], (g, item) => {
                    addText(g, 'Judul Kartu', item, 'title');
                    addText(g, 'Label Kecil (Opsional)', item, 'tag');
                    addArea(g, 'Deskripsi Kartu', item, 'text', 3);
                    addText(g, 'Teks Tombol (Opsional)', item, 'cta');
                    addText(g, 'Link Tombol (Opsional)', item, 'href');
                    addArea(g, 'Isi Read More (Opsional, 1 poin/baris)', item, 'read_more_text', 2);
                }, '+ Tambah Kartu', 'Kartu');
                break;
            case 'steps':
                addText(grid, 'Judul Bagian', d, 'heading', true);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.steps.items[0], (g, item) => {
                    addText(g, 'Judul Langkah', item, 'title', true);
                    addArea(g, 'Penjelasan', item, 'text', 2);
                }, '+ Tambah Langkah', 'Langkah');
                break;
            case 'timeline':
                addText(grid, 'Judul Linimasa', d, 'heading', true);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.timeline.items[0], (g, item) => {
                    addText(g, 'Tanggal', item, 'date');
                    addText(g, 'Judul Agenda', item, 'title');
                    addArea(g, 'Deskripsi', item, 'text', 2);
                    addCheck(g, 'Sorot sebagai Tanggal Utama', item, 'highlight');
                }, '+ Tambah Tanggal', 'Agenda');
                break;
            case 'facts':
                addText(grid, 'Judul Bagian', d, 'heading', true);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.facts.items[0], (g, item) => {
                    addText(g, 'Label', item, 'label');
                    addText(g, 'Nilai / Keterangan', item, 'value');
                }, '+ Tambah Baris Info', 'Info');
                break;
            case 'faq':
                addText(grid, 'Judul Tanya Jawab (FAQ)', d, 'heading', true);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.faq.items[0], (g, item) => {
                    addText(g, 'Pertanyaan', item, 'q', true);
                    addArea(g, 'Jawaban', item, 'a', 2);
                }, '+ Tambah Pertanyaan', 'FAQ');
                break;
            case 'news':
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.news.items[0], (g, item) => {
                    addText(g, 'Tanggal', item, 'date', false, 'date');
                    addText(g, 'Kategori / Tag', item, 'tag');
                    addText(g, 'Judul Berita', item, 'title', true);
                    addArea(g, 'Ringkasan', item, 'summary', 2);
                    addArea(g, 'Isi Lengkap Berita', item, 'body', 4);
                    addText(g, 'Teks Tautan (Opsional)', item, 'cta');
                    addText(g, 'URL Tautan (Opsional)', item, 'href');
                }, '+ Tambah Berita', 'Berita');
                break;
            case 'excursion_planner':
                addText(grid, 'Judul Bagian', d, 'heading', true);
                addArea(grid, 'Pengantar', d, 'intro', 2);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.excursion_planner.items[0], (g, item) => {
                    addText(g, 'Nama Destinasi', item, 'title', true);
                    addText(g, 'Hari', item, 'day');
                    addText(g, 'Durasi', item, 'duration');
                    addArea(g, 'Deskripsi', item, 'text', 2);
                }, '+ Tambah Destinasi', 'Destinasi');
                break;
            case 'links':
                addText(grid, 'Judul Bagian (Opsional)', d, 'heading', true);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.links.items[0], (g, item) => {
                    addText(g, 'Teks Tautan', item, 'label');
                    addText(g, 'Link Tujuan', item, 'href');
                }, '+ Tambah Tautan', 'Tautan');
                break;
            case 'form':
                addSelect(grid, 'Jenis Formulir', d, 'enquiry_type', [
                    ['contact', 'Kontak Umum'],
                    ['committee', 'Pendaftaran Committee'],
                    ['reviewer', 'Pendaftaran Reviewer'],
                    ['host', 'Partner (Host / Co-Host / Academic Partner)'],
                    ['co-host', 'Partner (Default Co-Host)'],
                    ['partner', 'Partner (Umum)'],
                    ['sponsor', 'Pendaftaran Sponsor']
                ]);
                addText(grid, 'Judul Formulir', d, 'heading');
                addArea(grid, 'Deskripsi di Atas Formulir', d, 'intro', 2);
                break;
        }
    };

    const renderAll = (forceExpand = null) => {
        root.innerHTML = '';
        const defaultOpenAll = blocks.length <= 5;
        blocks.forEach((block, idx) => {
            const det = document.createElement('details');
            det.className = 'cms-block';
            det.open = forceExpand !== null ? forceExpand : (defaultOpenAll || idx === 0);

            const sum = document.createElement('summary');
            sum.className = 'cms-block-head';
            const titleText = TYPE_LABELS[block.type] || block.type;
            const subHeading = block.data?.heading ? ` · ${block.data.heading}` : '';
            sum.innerHTML = `<span><strong>Bagian ${idx + 1}: ${esc(titleText)}</strong><span style="color:var(--ed-muted);font-weight:400;">${esc(subHeading)}</span></span>`;

            const controls = document.createElement('span');
            controls.style.cssText = 'display:inline-flex;gap:4px;';
            const up = document.createElement('button');
            up.type = 'button'; up.className = 'ed-btn ed-btn-subtle ed-btn-sm'; up.textContent = 'Naik ↑';
            up.onclick = (e) => { e.preventDefault(); if (idx > 0) { [blocks[idx - 1], blocks[idx]] = [blocks[idx], blocks[idx - 1]]; renderAll(true); } };
            const dn = document.createElement('button');
            dn.type = 'button'; dn.className = 'ed-btn ed-btn-subtle ed-btn-sm'; dn.textContent = 'Turun ↓';
            dn.onclick = (e) => { e.preventDefault(); if (idx < blocks.length - 1) { [blocks[idx + 1], blocks[idx]] = [blocks[idx], blocks[idx + 1]]; renderAll(true); } };
            const del = document.createElement('button');
            del.type = 'button'; del.className = 'ed-btn ed-btn-subtle ed-btn-sm'; del.textContent = 'Hapus';
            del.onclick = (e) => { e.preventDefault(); if (confirm('Hapus bagian ini?')) { blocks.splice(idx, 1); renderAll(); } };
            controls.append(up, dn, del);
            sum.appendChild(controls);

            const body = document.createElement('div');
            body.className = 'cms-block-body';
            renderBlockBody(body, block);

            det.append(sum, body);
            root.appendChild(det);
        });
    };

    document.getElementById('cms-expand-all')?.addEventListener('click', () => {
        root.querySelectorAll('details.cms-block').forEach((d) => { d.open = true; });
    });
    document.getElementById('cms-collapse-all')?.addEventListener('click', () => {
        root.querySelectorAll('details.cms-block').forEach((d) => { d.open = false; });
    });

    document.getElementById('cms-add-btn').addEventListener('click', () => {
        const t = document.getElementById('cms-add-type').value;
        blocks.push({ type: t, data: JSON.parse(JSON.stringify(DEFAULTS[t] || {})) });
        renderAll(true);
    });

    form.addEventListener('submit', () => {
        hiddenInput.value = JSON.stringify(blocks);
    });

    renderAll();
})();
</script>
@endpush
