<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">New project</h1>
        <p class="nx-page-sub">Fill in the details below to create a new project</p>
    </div>
    <a href="<?= publicUrl('projects') ?>" style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back to projects
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <form method="POST" action="<?= publicUrl('projects/create') ?>" enctype="multipart/form-data">
            <?= csrfField() ?>

            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem; padding-bottom:0.75rem;
                             border-bottom:1px solid #F3F4F6">Project details</div>

                <div class="mb-3">
                    <label class="form-label">Project name <span style="color:#DC2626">*</span></label>
                    <input type="text" name="name" class="form-control"
                           placeholder="e.g. Westside Residential Block A" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"
                              placeholder="Brief overview of the project..."></textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Client</label>
                        <select name="client_id" class="form-select">
                            <option value="">— No client —</option>
                            <?php foreach ($clients as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Site</label>
                        <select name="site_id" class="form-select">
                            <option value="">— No site —</option>
                            <?php foreach ($sites as $s): ?>
                            <option value="<?= $s['id'] ?>">
                                <?= htmlspecialchars($s['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem; padding-bottom:0.75rem;
                             border-bottom:1px solid #F3F4F6">Schedule & budget</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Start date</label>
                        <input type="date" name="start_date" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End date</label>
                        <input type="date" name="end_date" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Budget</label>
                        <div style="position:relative">
                            <span style="position:absolute; left:10px; top:50%;
                                         transform:translateY(-50%); color:#9CA3AF">$</span>
                            <input type="number" name="budget" class="form-control"
                                   style="padding-left:1.75rem" placeholder="0.00"
                                   step="0.01" min="0">
                        </div>
                    </div>
                </div>
            </div>

            <!-- new cards for portfolio -->
            <!-- Portfolio settings -->
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                            padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Project photos & portfolio
                </div>

                <!-- Image upload -->
                <div style="border:2px dashed #E5E7EB; border-radius:10px; padding:1.5rem;
                            text-align:center; cursor:pointer; margin-bottom:1rem"
                    onclick="document.getElementById('proj-imgs').click()">
                    <i class="ti ti-photo-plus" style="font-size:2rem; color:#9CA3AF; display:block; margin-bottom:0.4rem"></i>
                    <div style="font-size:0.85rem; color:#6B7280">
                        Click to add project photos (max 10)
                    </div>
                    <input type="file" id="proj-imgs" name="images[]"
                        multiple accept="image/*" style="display:none"
                        onchange="previewProjImgs(this.files)">
                </div>
                <div id="proj-preview" style="display:none; margin-bottom:1rem">
                    <div id="proj-preview-grid"
                        style="display:grid; grid-template-columns:repeat(auto-fill,minmax(80px,1fr)); gap:6px">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Project value (for portfolio display)</label>
                    <div style="position:relative">
                        <span style="position:absolute; left:10px; top:50%;
                                    transform:translateY(-50%); color:#9CA3AF">$</span>
                        <input type="number" name="project_value" class="form-control"
                            style="padding-left:1.75rem" step="0.01" min="0"
                            placeholder="Optional — shown on public portfolio">
                    </div>
                </div>

                <div style="display:flex; gap:1.5rem">
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer">
                        <input type="hidden" name="published" value="0">
                        <input type="checkbox" name="published" value="1"
                            style="width:16px; height:16px; accent-color:#4F46E5">
                        <span style="font-size:0.85rem; color:#374151">
                            <strong>Publish</strong> to public portfolio
                        </span>
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer">
                        <input type="hidden" name="featured" value="0">
                        <input type="checkbox" name="featured" value="1"
                            style="width:16px; height:16px; accent-color:#D97706">
                        <span style="font-size:0.85rem; color:#374151">
                            <strong>Feature</strong> on homepage
                        </span>
                    </label>
                </div>
            </div>
            <!-- new card end -->

            <div style="display:flex; gap:10px">
                <button type="submit" class="btn" style="
                    background:#4F46E5; color:#fff; border-radius:8px;
                    padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                    <i class="ti ti-check"></i> Create project
                </button>
                <a href="<?= publicUrl('projects') ?>" class="btn" style="
                    background:#F3F4F6; color:#374151; border-radius:8px;
                    padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                    text-decoration:none">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem; padding-bottom:0.75rem;
                         border-bottom:1px solid #F3F4F6">Status & priority</div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" form="projectForm">
                    <option value="planning" selected>Planning</option>
                    <option value="active">Active</option>
                    <option value="on_hold">On hold</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="mb-0">
                <label class="form-label">Priority</label>
                <select name="priority" class="form-select" form="projectForm">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                </select>
            </div>
        </div>
    </div>
</div>

<script>
// Link sidebar selects to main form
document.querySelectorAll('[form="projectForm"]').forEach(el => {
    el.removeAttribute('form');
    document.querySelector('form').appendChild(el);
});
</script>

<script>
let projFiles = new DataTransfer();
function previewProjImgs(files) {
    for (let i = 0; i < Math.min(files.length, 10 - projFiles.items.length); i++) {
        projFiles.items.add(files[i]);
    }
    document.getElementById('proj-imgs').files = projFiles.files;
    renderProjPreviews();
}
function renderProjPreviews() {
    const grid = document.getElementById('proj-preview-grid');
    const wrap = document.getElementById('proj-preview');
    grid.innerHTML = '';
    if (projFiles.files.length === 0) { wrap.style.display = 'none'; return; }
    wrap.style.display = 'block';
    Array.from(projFiles.files).forEach((file, idx) => {
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.style.position = 'relative';
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.cssText = 'width:100%;height:70px;object-fit:cover;border-radius:6px;display:block';
            const del = document.createElement('button');
            del.type = 'button';
            del.innerHTML = '×';
            del.style.cssText = 'position:absolute;top:2px;right:2px;width:18px;height:18px;background:rgba(0,0,0,0.6);color:#fff;border:none;border-radius:50%;cursor:pointer;font-size:0.8rem;padding:0;line-height:1';
            del.onclick = () => {
                const dt = new DataTransfer();
                Array.from(projFiles.files).forEach((f, i) => { if (i !== idx) dt.items.add(f); });
                projFiles = dt;
                document.getElementById('proj-imgs').files = projFiles.files;
                renderProjPreviews();
            };
            div.appendChild(img);
            div.appendChild(del);
            grid.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}
</script>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';