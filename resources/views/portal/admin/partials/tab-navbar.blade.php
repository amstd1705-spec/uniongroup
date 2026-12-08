<div class="ps-narrow">
    <form method="POST" action="{{ route('portal.admin.navbar.save') }}" id="admin-navbar-form">
        @csrf
        <input type="hidden" name="navbar_json" id="admin-navbar-json">

        <div class="ed-panel" style="margin-bottom: 16px; background: #F8FAFC;">
            <div class="ed-panel-body" style="padding: 14px 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                <span style="font-size: 13px; color: var(--ed-ink);">
                    Edit nama, tautan, urutan, atau klik <strong>Nonaktifkan</strong> untuk menyembunyikan menu.
                </span>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <button type="button" id="nb-add-root" class="ed-btn ed-btn-ghost ed-btn-sm">+ Tambah Menu Utama</button>
                    <button type="submit" class="ed-btn ed-btn-primary ed-btn-sm">Simpan Menu Navbar</button>
                </div>
            </div>
        </div>

        <datalist id="icsolt-page-paths">
            @foreach ($availablePaths ?? [] as $pVal => $pLabel)
                <option value="{{ $pVal }}">{{ $pLabel }}</option>
            @endforeach
        </datalist>

        <div id="nb-tree-root" style="display: flex; flex-direction: column; gap: 12px;"></div>

        <div style="margin-top: 18px; display: flex; justify-content: flex-end; gap: 8px;">
            <button type="submit" class="ed-btn ed-btn-primary">Simpan Menu Navbar</button>
        </div>
    </form>
</div>

<script>
(function () {
    let tree = @json($navbarTree ?? []);
    const root = document.getElementById('nb-tree-root');
    const hidden = document.getElementById('admin-navbar-json');
    const form = document.getElementById('admin-navbar-form');

    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    const countDescendants = (children) => {
        if (!Array.isArray(children)) return 0;
        return children.reduce((acc, ch) => acc + 1 + countDescendants(ch.children), 0);
    };

    const renderNodeList = (list, container, level) => {
        list.forEach((node, idx) => {
            if (typeof node.enabled === 'undefined') node.enabled = true;
            const isEnabled = !!node.enabled;
            const hasChildren = Array.isArray(node.children) && node.children.length > 0;

            const card = document.createElement('div');
            card.style.cssText = level === 0
                ? `background:#fff;border:1px solid var(--ed-rule);border-radius:10px;padding:14px 16px;${isEnabled ? '' : 'opacity:.62;background:#F8FAFC;'}`
                : `background:${level === 1 ? '#F9FBFE' : '#FFFFFF'};border:1px solid var(--ed-rule);border-radius:8px;padding:10px 12px;${isEnabled ? '' : 'opacity:.62;'}`;

            const row = document.createElement('div');
            row.className = 'nb-node-row';

            const labelWrap = document.createElement('div');
            labelWrap.className = 'ed-field';
            labelWrap.innerHTML = `<label style="font-size:11.5px;">${level === 0 ? 'Nama Menu Utama' : 'Nama Submenu'}</label><input type="text" value="${esc(node.label)}" placeholder="Nama menu..." required>`;
            labelWrap.querySelector('input').addEventListener('input', (e) => { node.label = e.target.value; });

            const pathWrap = document.createElement('div');
            pathWrap.className = 'ed-field';
            pathWrap.innerHTML = `<label style="font-size:11.5px;">URL / Halaman ${hasChildren ? '(Opsional, punya submenu)' : ''}</label><input type="text" list="icsolt-page-paths" value="${esc(node.path || '')}" placeholder="Contoh: conference/about-bali atau https://...">`;
            pathWrap.querySelector('input').addEventListener('input', (e) => {
                const v = e.target.value.trim();
                if (v === '') delete node.path;
                else node.path = v;
            });

            const actions = document.createElement('div');
            actions.style.cssText = 'display:flex;align-items:center;gap:5px;flex-wrap:wrap;justify-content:flex-end;';

            const toggleBtn = document.createElement('button');
            toggleBtn.type = 'button';
            toggleBtn.className = isEnabled ? 'ed-btn ed-btn-primary ed-btn-sm' : 'ed-btn ed-btn-ghost ed-btn-sm';
            toggleBtn.textContent = isEnabled ? 'Aktif · Disable' : 'Nonaktif · Aktifkan';
            toggleBtn.onclick = () => { node.enabled = !node.enabled; renderAll(); };

            const upBtn = document.createElement('button');
            upBtn.type = 'button'; upBtn.className = 'ed-btn ed-btn-subtle ed-btn-sm'; upBtn.textContent = '↑'; upBtn.title = 'Geser naik';
            upBtn.onclick = () => { if (idx > 0) { [list[idx - 1], list[idx]] = [list[idx], list[idx - 1]]; renderAll(); } };

            const dnBtn = document.createElement('button');
            dnBtn.type = 'button'; dnBtn.className = 'ed-btn ed-btn-subtle ed-btn-sm'; dnBtn.textContent = '↓'; dnBtn.title = 'Geser turun';
            dnBtn.onclick = () => { if (idx < list.length - 1) { [list[idx + 1], list[idx]] = [list[idx], list[idx + 1]]; renderAll(); } };

            actions.append(toggleBtn, upBtn, dnBtn);

            if (level < 2) {
                const addSubBtn = document.createElement('button');
                addSubBtn.type = 'button';
                addSubBtn.className = 'ed-btn ed-btn-ghost ed-btn-sm';
                addSubBtn.textContent = '+ Sub';
                addSubBtn.title = 'Tambah submenu di bawah item ini';
                addSubBtn.onclick = () => {
                    node.children = Array.isArray(node.children) ? node.children : [];
                    node.children.push({ label: 'Submenu Baru', path: '', enabled: true });
                    renderAll();
                };
                actions.appendChild(addSubBtn);
            }

            const delBtn = document.createElement('button');
            delBtn.type = 'button'; delBtn.className = 'ed-btn ed-btn-subtle ed-btn-sm'; delBtn.textContent = 'Hapus';
            delBtn.onclick = () => {
                if (confirm(`Hapus menu "${node.label}"?`)) {
                    list.splice(idx, 1);
                    renderAll();
                }
            };
            actions.appendChild(delBtn);

            row.append(labelWrap, pathWrap, actions);
            card.appendChild(row);

            if (hasChildren) {
                const det = document.createElement('details');
                det.style.cssText = 'margin-top:10px;padding-top:10px;border-top:1px dashed var(--ed-rule);';
                det.open = level === 1;
                const sum = document.createElement('summary');
                sum.style.cssText = 'cursor:pointer;font-size:12.5px;font-weight:600;color:var(--ed-brand);user-select:none;';
                const totalSub = countDescendants(node.children);
                const activeSub = node.children.filter((c) => c.enabled !== false).length;
                sum.textContent = `Submenu (${activeSub}/${node.children.length} aktif · total ${totalSub} item)`;
                det.appendChild(sum);

                const subWrap = document.createElement('div');
                subWrap.style.cssText = 'display:flex;flex-direction:column;gap:8px;margin-top:10px;padding-left:14px;border-left:2px solid #D8E1EE;';
                renderNodeList(node.children, subWrap, level + 1);
                det.appendChild(subWrap);
                card.appendChild(det);
            }

            container.appendChild(card);
        });
    };

    const renderAll = () => {
        root.innerHTML = '';
        renderNodeList(tree, root, 0);
    };

    document.getElementById('nb-add-root')?.addEventListener('click', () => {
        tree.push({ label: 'Menu Baru', path: '', enabled: true });
        renderAll();
    });

    form.addEventListener('submit', () => {
        hidden.value = JSON.stringify(tree);
    });

    renderAll();
})();
</script>
