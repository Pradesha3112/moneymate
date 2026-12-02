<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>
<h1 class="page-title"><?= e(ucfirst($module)) ?> Form Builder</h1>
<p class="page-sub">Drag rows to reorder. Toggle fields on/off. Core fields cannot be deleted.</p>

<div class="two-col">
    <div class="card">
        <h2 class="card-title">Field Order & Visibility</h2>
        <ul id="sortableList" style="list-style:none; padding:0; margin:0;">
            <?php foreach ($fields as $f): ?>
                <li class="draggable-item" data-id="<?= (int)$f['id'] ?>" 
                    style="background:var(--surface-2); padding:12px; margin-bottom:8px; border-radius:8px; display:flex; align-items:center; gap:12px; cursor:move;">
                    <span style="font-size:18px; color:var(--text-muted);">☰</span>
                    <div style="flex:1;">
                        <strong><?= e($f['field_label']) ?></strong>
                        <span class="muted small" style="margin-left:8px;">[<?= e($f['field_type']) ?>]</span>
                        <?php if ($f['is_core']): ?><span class="pill pill-private" style="margin-left:8px;">Core</span><?php endif; ?>
                    </div>
                    <form method="post" action="<?= url('/admin/ui/form/toggle') ?>" style="display:inline;">
                        <?= Auth::csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                        <button class="mini-btn <?= $f['is_active'] ? '' : 'danger' ?>">
                            <?= $f['is_active'] ? 'Disable' : 'Enable' ?>
                        </button>
                    </form>
                    <?php if (!$f['is_core']): ?>
                        <form method="post" action="<?= url('/admin/ui/form/delete') ?>" style="display:inline;" onsubmit="return confirm('Delete this field permanently?');">
                            <?= Auth::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                            <button class="mini-btn danger">Delete</button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <button class="btn btn-primary" id="saveOrderBtn" style="margin-top:12px;">Save Order</button>
    </div>

    <div class="card">
        <h2 class="card-title">Add Custom Field</h2>
        <form method="post" action="<?= url('/admin/ui/form/add') ?>">
            <?= Auth::csrfField() ?>
            <input type="hidden" name="module" value="<?= e($module) ?>">
            
            <label class="field"><span>Field Label</span>
                <input type="text" name="label" required maxlength="100" placeholder="e.g. Payment Method">
            </label>
            
            <label class="field"><span>Field Type</span>
                <select name="type" id="fieldType" onchange="document.getElementById('selectOptionsWrapper').style.display = this.value === 'select' ? 'block' : 'none';">
                    <option value="text">Text (Single line)</option>
                    <option value="number">Number</option>
                    <option value="date">Date / Calendar</option>
                    <option value="textarea">Textarea (Multi-line)</option>
                    <option value="image">Gallery / Image Upload</option>
                    <option value="select">Dropdown (Select)</option>
                </select>
            </label>

            <div id="selectOptionsWrapper" style="display:none;">
                <label class="field"><span>Dropdown Options (Comma separated)</span>
                    <input type="text" name="select_options" placeholder="Option 1, Option 2, Option 3">
                </label>
            </div>

            <label class="field" style="flex-direction:row; align-items:center; gap:12px;">
                <input type="checkbox" name="is_required" checked>
                <span>Required Field</span>
            </label>

            <button class="btn btn-primary" type="submit">Add Field</button>
        </form>
    </div>
</div>

<script>
// Native Drag and Drop
document.addEventListener('DOMContentLoaded', () => {
    const list = document.getElementById('sortableList');
    let dragged;

    list.querySelectorAll('.draggable-item').forEach(item => {
        item.addEventListener('dragstart', () => { dragged = item; item.style.opacity = '0.5'; });
        item.addEventListener('dragend', () => { item.style.opacity = '1'; });
        item.addEventListener('dragover', (e) => { e.preventDefault(); });
        item.addEventListener('dragenter', (e) => {
            if (item !== dragged) {
                const rect = item.getBoundingClientRect();
                const next = (e.clientY - rect.top) / (rect.bottom - rect.top) > 0.5;
                list.insertBefore(dragged, next ? item.nextSibling : item);
            }
        });
    });

    document.getElementById('saveOrderBtn').addEventListener('click', () => {
        const order = [...list.querySelectorAll('.draggable-item')].map(el => el.dataset.id);
        fetch(window.__MM__.url + '/admin/ui/form/order', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ order: order, _csrf: window.__MM__.csrf })
        }).then(r => r.json()).then(d => {
            if (d.ok) alert('Order saved!'); else alert('Failed');
        });
    });
});
</script>
<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>