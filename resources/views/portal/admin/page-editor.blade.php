@extends('layouts.portal')

@section('title', 'Edit Halaman: ' . $sitePage->title . ' · Super Admin')
@section('role_workspace', 'Super Admin')
@section('page_title', 'Edit Halaman: ' . $sitePage->title)
@section('page_subtitle', '/' . $sitePage->path . ' · ' . $sitePage->section_group)

@section('sidebar_nav')
    @include('portal.admin.partials.sidebar', ['activeTab' => 'halaman', 'stats' => $stats])
@endsection

@section('topbar_actions')
    <a href="{{ route('portal.admin', ['tab' => 'halaman']) }}" class="ed-btn ed-btn-subtle ed-btn-sm">← Daftar Halaman</a>
    <a href="{{ url($sitePage->path) }}" target="_blank" class="ed-btn ed-btn-ghost ed-btn-sm">Lihat Halaman ↗</a>
    @if ($sitePage->is_customized)
        <form method="POST" action="{{ route('portal.admin.pages.reset', $sitePage) }}" onsubmit="return confirm('Kembalikan halaman ini ke konten bawaan?');">
            @csrf
            <button type="submit" class="ed-btn ed-btn-subtle ed-btn-sm">Reset Bawaan</button>
        </form>
    @endif
@endsection

@section('content')
    <form method="POST" action="{{ route('portal.admin.pages.update', $sitePage) }}" id="cms-page-form" class="ps-narrow">
        @csrf
        @method('PATCH')
        <input type="hidden" name="blocks_json" id="cms-blocks-json">

        <section class="ed-panel" style="margin-bottom: 20px;">
            <div class="ed-panel-head">
                <h2 class="ed-panel-title">Header Halaman</h2>
            </div>
            <div class="ed-panel-body">
                <div class="ed-form-grid">
                    <div class="ed-field"><label>Judul Halaman</label><input name="title" value="{{ old('title', $sitePage->title) }}" required></div>
                    <div class="ed-field"><label>Label Atas (Eyebrow)</label><input name="eyebrow" value="{{ old('eyebrow', $sitePage->eyebrow) }}"></div>
                    <div class="ed-field ed-field-full"><label>Deskripsi Pengantar (Lead)</label><textarea name="lead" rows="2">{{ old('lead', $sitePage->lead) }}</textarea></div>
                    <div class="ed-field"><label>Teks Tombol CTA Hero (Opsional)</label><input name="cta_label" value="{{ old('cta_label', $sitePage->cta_label) }}"></div>
                    <div class="ed-field"><label>URL Tombol CTA Hero (Opsional)</label><input name="cta_href" value="{{ old('cta_href', $sitePage->cta_href) }}"></div>
                </div>
            </div>
        </section>

        <section class="ed-panel">
            <div class="ed-panel-head">
                <div>
                    <h2 class="ed-panel-title">Blok Konten Halaman</h2>
                    <p class="ed-panel-sub">Klik blok untuk membuka/tutup, ubah teks langsung, geser urutan, atau tambah blok baru.</p>
                </div>
                <div style="display: flex; gap: 6px; align-items: center;">
                    <select id="cms-add-type" class="rv-select" style="max-width: 190px;">
                        <option value="prose">+ Paragraf Teks</option>
                        <option value="notice">+ Kotak Catatan</option>
                        <option value="checklist">+ Daftar Poin</option>
                        <option value="cards">+ Kartu Grid</option>
                        <option value="people">+ Profil Pembicara/Komite</option>
                        <option value="table">+ Tabel</option>
                        <option value="steps">+ Langkah Bernomor</option>
                        <option value="facts">+ Daftar Info/Fakta</option>
                        <option value="faq">+ FAQ</option>
                        <option value="news">+ Artikel Berita</option>
                        <option value="links">+ Tautan Terkait</option>
                    </select>
                    <button type="button" id="cms-add-btn" class="ed-btn ed-btn-ghost ed-btn-sm">Tambah</button>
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
    const TYPE_LABELS = {
        prose: 'Paragraf Teks',
        notice: 'Kotak Catatan',
        checklist: 'Daftar Poin / Checklist',
        cards: 'Kartu Grid / Divisi',
        people: 'Profil Pembicara / Komite',
        table: 'Tabel Data',
        steps: 'Langkah Bernomor',
        timeline: 'Linimasa Tanggal',
        facts: 'Daftar Info / Fakta',
        faq: 'FAQ (Tanya Jawab)',
        news: 'Daftar Berita',
        excursion_planner: 'Destinasi Wisata Bali',
        links: 'Tautan Terkait',
        form: 'Formulir Interaktif'
    };

    const DEFAULTS = {
        prose: { heading: '', paragraphs_text: '', read_more_text: '' },
        notice: { tone: 'info', text: '' },
        checklist: { heading: '', intro: '', items_text: '' },
        cards: { heading: '', intro: '', cols: '2', items: [{ title: '', tag: '', text: '', href: '', cta: '', read_more_text: '', links: [], members: [] }] },
        people: { heading: '', intro: '', slider: false, items: [{ name: '', role: '', affiliation: '', talk: '', photo: 'images/portraits/member-1.svg', read_more: '' }] },
        table: { heading: '', sub: '', intro: '', head_text: 'Kolom 1 | Kolom 2', rows_text: 'Isi 1 | Isi 2', note: '' },
        steps: { heading: '', items: [{ title: '', text: '' }] },
        timeline: { heading: '', items: [{ date: '', title: '', text: '', highlight: false }] },
        facts: { heading: '', items: [{ label: '', value: '' }] },
        faq: { heading: '', items: [{ q: '', a: '' }] },
        news: { items: [{ date: '{{ now()->toDateString() }}', tag: 'Update', title: '', summary: '', body: '', href: '', cta: '' }] },
        excursion_planner: { heading: '', intro: '', items: [{ title: '', day: '', duration: '', text: '' }] },
        links: { heading: '', items: [{ label: '', href: '' }] },
        form: { enquiry_type: 'contact', id: '', heading: '', intro: '' }
    };

    let blocks = @json($formBlocks);
    const root = document.getElementById('cms-blocks-root');
    const hiddenInput = document.getElementById('cms-blocks-json');
    const form = document.getElementById('cms-page-form');

    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    const makeField = (label, inputHtml, full = true) =>
        `<div class="ed-field ${full ? 'ed-field-full' : ''}"><label>${label}</label>${inputHtml}</div>`;

    const bindInput = (el, obj, key, isBool = false) => {
        el.addEventListener(isBool ? 'change' : 'input', () => {
            obj[key] = isBool ? el.checked : el.value;
        });
    };

    const renderRepeater = (container, arr, templateObj, renderItemFn, addLabel) => {
        const list = document.createElement('div');
        list.style.cssText = 'display:flex;flex-direction:column;gap:10px;';

        const draw = () => {
            list.innerHTML = '';
            arr.forEach((item, idx) => {
                const card = document.createElement('div');
                card.style.cssText = 'border:1px solid var(--ed-rule);border-radius:6px;padding:12px;background:var(--ed-paper-tint);';
                const top = document.createElement('div');
                top.style.cssText = 'display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;font-size:12px;font-weight:600;color:var(--ed-muted);';
                top.innerHTML = `<span>Item #${idx + 1}</span>`;
                const rm = document.createElement('button');
                rm.type = 'button';
                rm.className = 'ed-btn ed-btn-subtle ed-btn-sm';
                rm.textContent = 'Hapus item';
                rm.onclick = () => { arr.splice(idx, 1); draw(); };
                top.appendChild(rm);
                card.appendChild(top);

                const grid = document.createElement('div');
                grid.className = 'ed-form-grid';
                renderItemFn(grid, item);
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

    const addText = (grid, label, obj, key, full = false, type = 'text') => {
        const wrap = document.createElement('div');
        wrap.className = 'ed-field' + (full ? ' ed-field-full' : '');
        wrap.innerHTML = `<label>${label}</label><input type="${type}" value="${esc(obj[key])}">`;
        bindInput(wrap.querySelector('input'), obj, key);
        grid.appendChild(wrap);
    };

    const addArea = (grid, label, obj, key, rows = 3, full = true) => {
        const wrap = document.createElement('div');
        wrap.className = 'ed-field' + (full ? ' ed-field-full' : '');
        wrap.innerHTML = `<label>${label}</label><textarea rows="${rows}">${esc(obj[key])}</textarea>`;
        bindInput(wrap.querySelector('textarea'), obj, key);
        grid.appendChild(wrap);
    };

    const addSelect = (grid, label, obj, key, opts, full = false) => {
        const wrap = document.createElement('div');
        wrap.className = 'ed-field' + (full ? ' ed-field-full' : '');
        wrap.innerHTML = `<label>${label}</label><select>${opts.map(([v, l]) => `<option value="${esc(v)}" ${String(obj[key]) === String(v) ? 'selected' : ''}>${esc(l)}</option>`).join('')}</select>`;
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

    const renderBlockBody = (body, block) => {
        const d = block.data;
        const grid = document.createElement('div');
        grid.className = 'ed-form-grid';
        body.appendChild(grid);

        switch (block.type) {
            case 'prose':
                addText(grid, 'Judul Bagian (Opsional)', d, 'heading', true);
                addArea(grid, 'Isi Paragraf (pisahkan paragraf dengan Enter 2x)', d, 'paragraphs_text', 6);
                addArea(grid, 'Teks Read More (Opsional)', d, 'read_more_text', 3);
                break;
            case 'notice':
                addSelect(grid, 'Gaya Kotak', d, 'tone', [['info', 'Catatan Biasa'], ['important', 'Penting / Peringatan']], true);
                addArea(grid, 'Isi Pemberitahuan', d, 'text', 3);
                break;
            case 'checklist':
                addText(grid, 'Judul Daftar (Opsional)', d, 'heading', true);
                addText(grid, 'Pengantar (Opsional)', d, 'intro', true);
                addArea(grid, 'Daftar Poin (1 poin per baris)', d, 'items_text', 6);
                break;
            case 'table':
                addText(grid, 'Judul Tabel', d, 'heading', false);
                addText(grid, 'Subjudul (Opsional)', d, 'sub', false);
                addArea(grid, 'Pengantar (Opsional)', d, 'intro', 2);
                addText(grid, 'Header Kolom (pisahkan dengan | )', d, 'head_text', true);
                addArea(grid, 'Baris Data (1 baris per line, pisahkan kolom dengan | )', d, 'rows_text', 6);
                addArea(grid, 'Catatan Bawah Tabel (Opsional)', d, 'note', 2);
                break;
            case 'people':
                addText(grid, 'Judul Bagian', d, 'heading', true);
                addArea(grid, 'Pengantar (Opsional)', d, 'intro', 2);
                addCheck(grid, 'Tampilkan sebagai Slider Geser', d, 'slider');
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.people.items[0], (g, item) => {
                    addText(g, 'Nama Lengkap & Gelar', item, 'name');
                    addText(g, 'Peran / Jabatan', item, 'role');
                    addText(g, 'Institusi & Negara', item, 'affiliation');
                    addText(g, 'Path Foto', item, 'photo');
                    addText(g, 'Judul Topik / Paparan (Opsional)', item, 'talk', true);
                    addArea(g, 'Keterangan Read More (Opsional)', item, 'read_more', 2);
                }, '+ Tambah Profil');
                break;
            case 'cards':
                addText(grid, 'Judul Bagian (Opsional)', d, 'heading', false);
                addSelect(grid, 'Kolom', d, 'cols', [['1', '1 Kolom'], ['2', '2 Kolom'], ['3', '3 Kolom'], ['4', '4 Kolom']], false);
                addArea(grid, 'Pengantar (Opsional)', d, 'intro', 2);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.cards.items[0], (g, item) => {
                    addText(g, 'Judul Kartu', item, 'title');
                    addText(g, 'Tag / Badge (Opsional)', item, 'tag');
                    addArea(g, 'Deskripsi Kartu', item, 'text', 3);
                    addText(g, 'Label CTA (Opsional)', item, 'cta');
                    addText(g, 'URL CTA (Opsional)', item, 'href');
                    addArea(g, 'Read More (Opsional, 1 poin/baris)', item, 'read_more_text', 2);
                }, '+ Tambah Kartu');
                break;
            case 'steps':
                addText(grid, 'Judul Bagian', d, 'heading', true);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.steps.items[0], (g, item) => {
                    addText(g, 'Judul Langkah', item, 'title', true);
                    addArea(g, 'Penjelasan', item, 'text', 2);
                }, '+ Tambah Langkah');
                break;
            case 'timeline':
                addText(grid, 'Judul Linimasa', d, 'heading', true);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.timeline.items[0], (g, item) => {
                    addText(g, 'Tanggal', item, 'date');
                    addText(g, 'Judul Agenda', item, 'title');
                    addArea(g, 'Deskripsi', item, 'text', 2);
                    addCheck(g, 'Sorot sebagai Tanggal Utama', item, 'highlight');
                }, '+ Tambah Tanggal');
                break;
            case 'facts':
                addText(grid, 'Judul Bagian', d, 'heading', true);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.facts.items[0], (g, item) => {
                    addText(g, 'Label', item, 'label');
                    addText(g, 'Nilai', item, 'value');
                }, '+ Tambah Baris Info');
                break;
            case 'faq':
                addText(grid, 'Judul FAQ', d, 'heading', true);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.faq.items[0], (g, item) => {
                    addText(g, 'Pertanyaan', item, 'q', true);
                    addArea(g, 'Jawaban', item, 'a', 2);
                }, '+ Tambah Pertanyaan');
                break;
            case 'news':
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.news.items[0], (g, item) => {
                    addText(g, 'Tanggal', item, 'date', false, 'date');
                    addText(g, 'Kategori / Tag', item, 'tag');
                    addText(g, 'Judul Berita', item, 'title', true);
                    addArea(g, 'Ringkasan', item, 'summary', 2);
                    addArea(g, 'Isi Lengkap', item, 'body', 4);
                    addText(g, 'Label Tautan (Opsional)', item, 'cta');
                    addText(g, 'URL Tautan (Opsional)', item, 'href');
                }, '+ Tambah Berita');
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
                }, '+ Tambah Destinasi');
                break;
            case 'links':
                addText(grid, 'Judul Bagian (Opsional)', d, 'heading', true);
                d.items = Array.isArray(d.items) ? d.items : [];
                renderRepeater(body, d.items, DEFAULTS.links.items[0], (g, item) => {
                    addText(g, 'Label Tautan', item, 'label');
                    addText(g, 'URL', item, 'href');
                }, '+ Tambah Tautan');
                break;
            case 'form':
                addSelect(grid, 'Jenis Formulir', d, 'enquiry_type', [
                    ['contact', 'Kontak Umum'], ['committee', 'Komite'], ['reviewer', 'Reviewer / Komite'],
                    ['speaker', 'Pembicara'], ['co-host', 'Co-Host'], ['sponsor', 'Sponsor'], ['partner', 'Partner'], ['host', 'Host & Co-Host']
                ]);
                addText(grid, 'Anchor ID (Opsional)', d, 'id');
                addText(grid, 'Judul Formulir', d, 'heading', true);
                addArea(grid, 'Pengantar Formulir', d, 'intro', 2);
                break;
        }
    };

    const renderAll = () => {
        root.innerHTML = '';
        blocks.forEach((block, idx) => {
            const det = document.createElement('details');
            det.className = 'cms-block';
            if (idx === 0) det.open = true;

            const sum = document.createElement('summary');
            sum.className = 'cms-block-head';
            const titleText = TYPE_LABELS[block.type] || block.type;
            const subHeading = block.data?.heading ? ` · ${block.data.heading}` : '';
            sum.innerHTML = `<span><strong>#${idx + 1} ${esc(titleText)}</strong><span style="color:var(--ed-muted);font-weight:400;">${esc(subHeading)}</span></span>`;

            const controls = document.createElement('span');
            controls.style.cssText = 'display:inline-flex;gap:4px;';
            const up = document.createElement('button');
            up.type = 'button'; up.className = 'ed-btn ed-btn-subtle ed-btn-sm'; up.textContent = '↑';
            up.onclick = (e) => { e.preventDefault(); if (idx > 0) { [blocks[idx - 1], blocks[idx]] = [blocks[idx], blocks[idx - 1]]; renderAll(); } };
            const dn = document.createElement('button');
            dn.type = 'button'; dn.className = 'ed-btn ed-btn-subtle ed-btn-sm'; dn.textContent = '↓';
            dn.onclick = (e) => { e.preventDefault(); if (idx < blocks.length - 1) { [blocks[idx + 1], blocks[idx]] = [blocks[idx], blocks[idx + 1]]; renderAll(); } };
            const del = document.createElement('button');
            del.type = 'button'; del.className = 'ed-btn ed-btn-subtle ed-btn-sm'; del.textContent = 'Hapus';
            del.onclick = (e) => { e.preventDefault(); if (confirm('Hapus blok ini?')) { blocks.splice(idx, 1); renderAll(); } };
            controls.append(up, dn, del);
            sum.appendChild(controls);

            const body = document.createElement('div');
            body.className = 'cms-block-body';
            renderBlockBody(body, block);

            det.append(sum, body);
            root.appendChild(det);
        });
    };

    document.getElementById('cms-add-btn').addEventListener('click', () => {
        const t = document.getElementById('cms-add-type').value;
        blocks.push({ type: t, data: JSON.parse(JSON.stringify(DEFAULTS[t] || {})) });
        renderAll();
    });

    form.addEventListener('submit', () => {
        hiddenInput.value = JSON.stringify(blocks);
    });

    renderAll();
})();
</script>
@endpush
