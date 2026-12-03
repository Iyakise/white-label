<?php ob_start();
$existingImages = $property['images'] ? json_decode($property['images'], true) : [];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit listing</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($property['title']) ?></p>
    </div>
    <a href="<?= publicUrl('properties/'.$property['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<form id="prop-form" method="POST"
      action="<?= publicUrl('properties/'.$property['id'].'/edit') ?>"
      enctype="multipart/form-data">
    <?= csrfField() ?>
    <div class="row g-3">
        <div class="col-lg-8">

            <div class="nx-card mb-3">
                <div class="mb-3">
                    <label class="form-label">Title <span style="color:#DC2626">*</span></label>
                    <input type="text" name="title" class="form-control" required
                           value="<?= htmlspecialchars($property['title']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?=
                        htmlspecialchars($property['description'] ?? '')
                    ?></textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <?php foreach (['house'=>'House','apartment'=>'Apartment','land'=>'Land',
                                           'commercial'=>'Commercial','villa'=>'Villa','other'=>'Other'] as $v=>$l): ?>
                            <option value="<?= $v ?>" <?= $property['type']===$v?'selected':'' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Listing type</label>
                        <select name="listing_type" class="form-select">
                            <?php foreach (['sale'=>'For sale','rent'=>'For rent','both'=>'Sale & rent'] as $v=>$l): ?>
                            <option value="<?= $v ?>" <?= $property['listing_type']===$v?'selected':'' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <?php foreach (['available','under_offer','sold','rented','off_market'] as $s): ?>
                            <option value="<?= $s ?>" <?= $property['status']===$s?'selected':'' ?>>
                                <?= ucfirst(str_replace('_',' ',$s)) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- IMAGE MANAGER -->
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Property photos
                    <span style="font-size:0.75rem; color:#9CA3AF; font-weight:400; margin-left:6px">
                        <?= count($existingImages) ?>/10 images
                    </span>
                </div>

                <!-- Existing images -->
                <?php if (!empty($existingImages)): ?>
                <div style="margin-bottom:1rem">
                    <div style="font-size:0.8rem; color:#6B7280; margin-bottom:0.5rem">
                        Current photos — check to delete
                    </div>
                    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(100px,1fr)); gap:8px">
                        <?php foreach ($existingImages as $i => $img): ?>
                        <div style="position:relative; border-radius:8px; overflow:hidden">
                            <img src="<?= publicUrl('uploads/properties/'.htmlspecialchars($img)) ?>"
                                 style="width:100%; height:90px; object-fit:cover; display:block; border-radius:8px"
                                 alt="Photo <?= $i+1 ?>">
                            <?php if ($i === 0): ?>
                            <div style="position:absolute; bottom:4px; left:4px; background:#4F46E5;
                                         color:#fff; font-size:0.65rem; font-weight:600;
                                         padding:2px 6px; border-radius:4px">Cover</div>
                            <?php endif; ?>
                            <label style="position:absolute; top:4px; right:4px;
                                           background:rgba(220,38,38,0.85); border-radius:50%;
                                           width:22px; height:22px; display:flex; align-items:center;
                                           justify-content:center; cursor:pointer" title="Delete this photo">
                                <input type="checkbox" name="delete_images[]"
                                       value="<?= htmlspecialchars($img) ?>"
                                       style="display:none"
                                       onchange="toggleDelete(this)">
                                <i class="ti ti-trash" style="color:#fff; font-size:0.75rem"></i>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="font-size:0.75rem; color:#9CA3AF; margin-top:6px">
                        <i class="ti ti-info-circle"></i>
                        Click the red trash icon on any photo to mark it for deletion.
                        Changes are saved when you click Save.
                    </div>
                </div>
                <?php endif; ?>

                <!-- Add new images -->
                <?php if (count($existingImages) < 10): ?>
                <div style="border-top:1px solid #F3F4F6; padding-top:1rem">
                    <div style="font-size:0.8rem; color:#6B7280; margin-bottom:0.5rem">
                        Add more photos (<?= 10 - count($existingImages) ?> slots remaining)
                    </div>
                    <div id="drop-zone-edit" style="
                        border:2px dashed #E5E7EB; border-radius:10px; padding:1.25rem;
                        text-align:center; cursor:pointer; background:#FAFAFA;"
                        onclick="document.getElementById('new-imgs').click()"
                        ondragover="event.preventDefault()"
                        ondrop="handleDropEdit(event)">
                        <i class="ti ti-photo-plus" style="font-size:1.8rem; color:#9CA3AF; display:block; margin-bottom:0.3rem"></i>
                        <div style="font-size:0.82rem; color:#6B7280">
                            Click or drag to add more photos
                        </div>
                        <input type="file" id="new-imgs" name="images[]"
                               multiple accept="image/*" style="display:none"
                               onchange="previewNewImages(this.files)">
                    </div>
                    <div id="new-preview" style="margin-top:0.75rem; display:none">
                        <div style="font-size:0.75rem; color:#4F46E5; font-weight:500" id="new-count"></div>
                        <div id="new-preview-grid"
                             style="display:grid; grid-template-columns:repeat(auto-fill,minmax(80px,1fr));
                                    gap:6px; margin-top:6px"></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="nx-card mb-3">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Price</label>
                        <div style="position:relative">
                            <span style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#9CA3AF">$</span>
                            <input type="number" name="price" class="form-control"
                                   style="padding-left:1.75rem" step="0.01" min="0"
                                   value="<?= $property['price'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bedrooms</label>
                        <input type="number" name="bedrooms" class="form-control" min="0"
                               value="<?= $property['bedrooms'] ?? '' ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bathrooms</label>
                        <input type="number" name="bathrooms" class="form-control" min="0"
                               value="<?= $property['bathrooms'] ?? '' ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Area (m²)</label>
                        <input type="number" name="area_sqm" class="form-control" step="0.01" min="0"
                               value="<?= $property['area_sqm'] ?? '' ?>">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Features</label>
                        <input type="text" name="features" class="form-control"
                               value="<?= htmlspecialchars($property['features'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control"
                               value="<?= htmlspecialchars($property['address'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control"
                               value="<?= htmlspecialchars($property['city'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Country</label>
                        <input type="text" name="country" class="form-control"
                               value="<?= htmlspecialchars($property['country'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <label class="form-label">Assigned agent</label>
                <select name="agent_id" class="form-select">
                    <option value="">— No agent —</option>
                    <?php foreach ($agents as $a): ?>
                    <option value="<?= $a['id'] ?>"
                        <?= $a['id'] == $property['agent_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($a['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="nx-card mb-3">
                <div style="display:flex; align-items:center; justify-content:space-between">
                    <div>
                        <div style="font-size:0.875rem; font-weight:500; color:#111827">
                            Show on public portal
                        </div>
                        <div style="font-size:0.78rem; color:#9CA3AF; margin-top:2px">
                            Visitors can see this listing without logging in
                        </div>
                    </div>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer">
                        <input type="hidden" name="published" value="0">
                        <input type="checkbox" name="published" value="1"
                               <?= $property['published'] ? 'checked' : '' ?>
                               style="width:18px; height:18px; cursor:pointer; accent-color:#4F46E5">
                        <span style="font-size:0.85rem; color:#374151">Published</span>
                    </label>
                </div>
            </div>

            <div style="display:flex; gap:10px; align-items:center">
                <button type="submit" class="btn" style="
                    background:#4F46E5; color:#fff; border-radius:8px;
                    padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                    <i class="ti ti-check"></i> Save changes
                </button>
                <a href="<?= publicUrl('properties/'.$property['id']) ?>" class="btn" style="
                    background:#F3F4F6; color:#374151; border-radius:8px;
                    padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                    text-decoration:none">Cancel</a>
                <?php if (isAdmin()): ?>
                <form method="POST"
                      action="<?= publicUrl('properties/'.$property['id'].'/delete') ?>"
                      style="margin-left:auto"
                      onsubmit="return confirm('Delete this listing and all its photos?')">
                    <?= csrfField() ?>
                    <button type="submit" class="btn" style="
                        background:#FEF2F2; color:#DC2626; border-radius:8px;
                        padding:0.55rem 1rem; font-size:0.875rem; border:none">
                        <i class="ti ti-trash"></i> Delete
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</form>

<script>
function toggleDelete(checkbox) {
    const imgDiv = checkbox.closest('div[style*="position:relative"]');
    imgDiv.style.opacity    = checkbox.checked ? '0.4' : '1';
    imgDiv.style.outline    = checkbox.checked ? '3px solid #DC2626' : 'none';
    imgDiv.style.borderRadius = '8px';
}

const MAX_NEW = <?= max(0, 10 - count($existingImages)) ?>;
let newFiles = new DataTransfer();

function previewNewImages(files) {
    const remaining = MAX_NEW - newFiles.items.length;
    const toAdd     = Math.min(files.length, remaining);

    for (let i = 0; i < toAdd; i++) {
        if (newFiles.items.length >= MAX_NEW) break;
        newFiles.items.add(files[i]);
    }

    updateNewInput();
    renderNewPreviews();
}

function handleDropEdit(e) {
    e.preventDefault();
    previewNewImages(e.dataTransfer.files);
}

function renderNewPreviews() {
    const grid  = document.getElementById('new-preview-grid');
    const wrap  = document.getElementById('new-preview');
    const count = document.getElementById('new-count');
    grid.innerHTML = '';

    if (newFiles.files.length === 0) { wrap.style.display = 'none'; return; }

    wrap.style.display = 'block';
    count.textContent  = newFiles.files.length + ' new photo(s) ready to upload';

    Array.from(newFiles.files).forEach((file, idx) => {
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.style.position = 'relative';

            const img = document.createElement('img');
            img.src   = e.target.result;
            img.style.cssText = 'width:100%; height:70px; object-fit:cover; border-radius:6px; display:block';

            const del = document.createElement('button');
            del.type      = 'button';
            del.innerHTML = '×';
            del.style.cssText = `
                position:absolute; top:2px; right:2px; width:18px; height:18px;
                background:rgba(0,0,0,0.6); color:#fff; border:none; border-radius:50%;
                cursor:pointer; font-size:0.75rem; line-height:1; padding:0;
            `;
            del.onclick = () => {
                const dt = new DataTransfer();
                Array.from(newFiles.files).forEach((f, i) => {
                    if (i !== idx) dt.items.add(f);
                });
                newFiles = dt;
                updateNewInput();
                renderNewPreviews();
            };

            div.appendChild(img);
            div.appendChild(del);
            grid.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

function updateNewInput() {
    const input = document.getElementById('new-imgs');
    input.files = newFiles.files;
}
</script>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';