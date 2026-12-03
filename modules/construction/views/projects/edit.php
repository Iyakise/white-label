<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit project</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($project['name']) ?></p>
    </div>
    <a href="<?= publicUrl('projects/'.$project['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back to project
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <form id="main-project-form" method="POST" action="<?= publicUrl('projects/'.$project['id'].'/edit') ?>" enctype="multipart/form-data">
            <?= csrfField() ?>

            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Project details
                </div>
                <div class="mb-3">
                    <label class="form-label">Project name <span style="color:#DC2626">*</span></label>
                    <input type="text" name="name" class="form-control"
                           value="<?= htmlspecialchars($project['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?=
                        htmlspecialchars($project['description'] ?? '')
                    ?></textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Client</label>
                        <select name="client_id" class="form-select">
                            <option value="">— No client —</option>
                            <?php foreach ($clients as $c): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= $c['id'] == $project['client_id'] ? 'selected' : '' ?>>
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
                            <option value="<?= $s['id'] ?>"
                                <?= $s['id'] == $project['site_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Schedule & budget
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Start date</label>
                        <input type="date" name="start_date" class="form-control"
                               value="<?= $project['start_date'] ?? '' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End date</label>
                        <input type="date" name="end_date" class="form-control"
                               value="<?= $project['end_date'] ?? '' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Budget</label>
                        <div style="position:relative">
                            <span style="position:absolute; left:10px; top:50%;
                                         transform:translateY(-50%); color:#9CA3AF">$</span>
                            <input type="number" name="budget" class="form-control"
                                   style="padding-left:1.75rem" step="0.01" min="0"
                                   value="<?= $project['budget'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Amount spent</label>
                        <div style="position:relative">
                            <span style="position:absolute; left:10px; top:50%;
                                         transform:translateY(-50%); color:#9CA3AF">$</span>
                            <input type="number" name="spent" class="form-control"
                                   style="padding-left:1.75rem" step="0.01" min="0"
                                   value="<?= $project['spent'] ?? 0 ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- new change added card -->
            <!-- Portfolio settings -->
<?php $existingProjImgs = $project['images'] ? json_decode($project['images'], true) : []; ?>
<div class="nx-card mb-3">
    <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                 padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
        Project photos & portfolio
        <span style="font-size:0.75rem; color:#9CA3AF; font-weight:400; margin-left:6px">
            <?= count($existingProjImgs) ?>/10
        </span>
    </div>

    <!-- Existing images -->
    <?php if (!empty($existingProjImgs)): ?>
    <div style="margin-bottom:1rem">
        <div style="font-size:0.78rem; color:#6B7280; margin-bottom:6px">
            Current photos — check to delete
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(90px,1fr)); gap:8px">
            <?php foreach ($existingProjImgs as $i => $img): ?>
            <div style="position:relative; border-radius:8px; overflow:hidden">
                <img src="<?= publicUrl('uploads/projects/'.htmlspecialchars($img)) ?>"
                     style="width:100%; height:80px; object-fit:cover; display:block; border-radius:8px"
                     alt="Photo <?= $i+1 ?>">
                <?php if ($i === 0): ?>
                <div style="position:absolute; bottom:3px; left:3px; background:#4F46E5;
                             color:#fff; font-size:0.6rem; font-weight:600;
                             padding:1px 5px; border-radius:3px">Cover</div>
                <?php endif; ?>
                <label style="position:absolute; top:3px; right:3px; background:rgba(220,38,38,0.85);
                               border-radius:50%; width:20px; height:20px; display:flex;
                               align-items:center; justify-content:center; cursor:pointer">
                    <input type="checkbox" name="delete_images[]"
                           value="<?= htmlspecialchars($img) ?>"
                           style="display:none"
                           onchange="this.closest('div[style*=position]').style.opacity=this.checked?'0.4':'1'">
                    <i class="ti ti-trash" style="color:#fff; font-size:0.7rem"></i>
                </label>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Add new images -->
    <?php if (count($existingProjImgs) < 10): ?>
    <div style="border:2px dashed #E5E7EB; border-radius:10px; padding:1rem;
                 text-align:center; cursor:pointer; margin-bottom:1rem"
         onclick="document.getElementById('new-proj-imgs').click()">
        <i class="ti ti-photo-plus" style="font-size:1.5rem; color:#9CA3AF; display:block; margin-bottom:0.3rem"></i>
        <div style="font-size:0.82rem; color:#6B7280">Add more photos</div>
        <input type="file" id="new-proj-imgs" name="images[]"
               multiple accept="image/*" style="display:none"
               onchange="previewNewProjImgs(this.files)">
    </div>
    <div id="new-proj-preview" style="display:none; margin-bottom:0.75rem">
        <div id="new-proj-grid"
             style="display:grid; grid-template-columns:repeat(auto-fill,minmax(70px,1fr)); gap:6px">
        </div>
    </div>
    <?php endif; ?>

    <div class="mb-3">
        <label class="form-label">Project value</label>
        <div style="position:relative">
            <span style="position:absolute; left:10px; top:50%;
                         transform:translateY(-50%); color:#9CA3AF">$</span>
            <input type="number" name="project_value" class="form-control"
                   style="padding-left:1.75rem" step="0.01" min="0"
                   value="<?= $project['project_value'] ?? '' ?>">
        </div>
    </div>

    <div style="display:flex; gap:1.5rem">
        <label style="display:flex; align-items:center; gap:8px; cursor:pointer">
            <input type="hidden" name="published" value="0">
            <input type="checkbox" name="published" value="1"
                   <?= $project['published'] ? 'checked' : '' ?>
                   style="width:16px; height:16px; accent-color:#4F46E5">
            <span style="font-size:0.85rem; color:#374151">
                <strong>Publish</strong> to public portfolio
            </span>
        </label>
        <label style="display:flex; align-items:center; gap:8px; cursor:pointer">
            <input type="hidden" name="featured" value="0">
            <input type="checkbox" name="featured" value="1"
                   <?= $project['featured'] ? 'checked' : '' ?>
                   style="width:16px; height:16px; accent-color:#D97706">
            <span style="font-size:0.85rem; color:#374151">
                <strong>Feature</strong> on homepage
            </span>
        </label>
    </div>
</div>

<script>
let newProjFiles = new DataTransfer();
function previewNewProjImgs(files) {
    const max = <?= max(0, 10 - count($existingProjImgs)) ?>;
    for (let i = 0; i < Math.min(files.length, max - newProjFiles.items.length); i++) {
        newProjFiles.items.add(files[i]);
    }
    document.getElementById('new-proj-imgs').files = newProjFiles.files;
    const grid = document.getElementById('new-proj-grid');
    const wrap = document.getElementById('new-proj-preview');
    grid.innerHTML = '';
    if (!newProjFiles.files.length) { wrap.style.display = 'none'; return; }
    wrap.style.display = 'block';
    Array.from(newProjFiles.files).forEach((file, idx) => {
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.style.position = 'relative';
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.cssText = 'width:100%;height:65px;object-fit:cover;border-radius:6px;display:block';
            const del = document.createElement('button');
            del.type = 'button'; del.innerHTML = '×';
            del.style.cssText = 'position:absolute;top:2px;right:2px;width:16px;height:16px;background:rgba(0,0,0,0.6);color:#fff;border:none;border-radius:50%;cursor:pointer;font-size:0.75rem;padding:0;line-height:1';
            del.onclick = () => {
                const dt = new DataTransfer();
                Array.from(newProjFiles.files).forEach((f,i) => { if(i!==idx) dt.items.add(f); });
                newProjFiles = dt;
                document.getElementById('new-proj-imgs').files = newProjFiles.files;
                previewNewProjImgs(new FileList());
            };
            div.appendChild(img); div.appendChild(del); grid.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}
</script>
            <!-- card end here -->

            <div style="display:flex; gap:10px; align-items:center">
                <button type="submit" class="btn" style="
                    background:#4F46E5; color:#fff; border-radius:8px;
                    padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                    <i class="ti ti-check"></i> Save changes
                </button>
                <a href="<?= publicUrl('projects/'.$project['id']) ?>"
                   class="btn" style="background:#F3F4F6; color:#374151;
                                       border-radius:8px; padding:0.55rem 1.2rem;
                                       font-size:0.9rem; border:none; text-decoration:none">
                    Cancel
                </a>
                <?php if (isAdmin()): ?>
                <form method="POST"
                      action="<?= publicUrl('projects/'.$project['id'].'/delete') ?>"
                      style="margin-left:auto"
                      onsubmit="return confirm('Delete this project? This cannot be undone.')">
                    <?= csrfField() ?>
                    <button type="submit" class="btn" style="
                        background:#FEF2F2; color:#DC2626; border-radius:8px;
                        padding:0.55rem 1rem; font-size:0.875rem; border:none">
                        <i class="ti ti-trash"></i> Delete
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
    <div class="nx-card">
        <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                     padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
            Status & priority
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" form="main-project-form">
                <?php foreach (['planning','active','on_hold','completed','cancelled'] as $st): ?>
                <option value="<?= $st ?>"
                    <?= $project['status'] === $st ? 'selected' : '' ?>>
                    <?= ucfirst(str_replace('_',' ',$st)) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-0">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-select" form="main-project-form">
                <?php foreach (['low','medium','high','critical'] as $pr): ?>
                <option value="<?= $pr ?>"
                    <?= $project['priority'] === $pr ? 'selected' : '' ?>>
                    <?= ucfirst($pr) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>

    
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';