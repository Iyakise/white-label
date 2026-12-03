<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">New listing</h1>
        <p class="nx-page-sub">Add a new property to your portfolio</p>
    </div>
    <a href="<?= publicUrl('properties') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<form method="POST" action="<?= publicUrl('properties/create') ?>"
      enctype="multipart/form-data">
    <?= csrfField() ?>
    <div class="row g-3">
        <div class="col-lg-8">

            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Property details
                </div>
                <div class="mb-3">
                    <label class="form-label">Title <span style="color:#DC2626">*</span></label>
                    <input type="text" name="title" class="form-control" required autofocus
                           placeholder="e.g. 4 Bedroom Duplex, Lekki Phase 1">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"
                              placeholder="Property description, key selling points..."></textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <?php foreach (['house'=>'House','apartment'=>'Apartment','land'=>'Land',
                                           'commercial'=>'Commercial','villa'=>'Villa','other'=>'Other'] as $v=>$l): ?>
                            <option value="<?= $v ?>"><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Listing type</label>
                        <select name="listing_type" class="form-select">
                            <option value="sale">For sale</option>
                            <option value="rent">For rent</option>
                            <option value="both">Sale & rent</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="available">Available</option>
                            <option value="under_offer">Under offer</option>
                            <option value="sold">Sold</option>
                            <option value="rented">Rented</option>
                            <option value="off_market">Off market</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- IMAGE UPLOAD -->
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:0.5rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Property photos
                    <span style="font-size:0.75rem; color:#9CA3AF; font-weight:400; margin-left:6px">
                        Max 10 images · JPG, PNG, WebP · 5MB each
                    </span>
                </div>

                <!-- Drop zone -->
                <div id="drop-zone" style="
                    border:2px dashed #E5E7EB; border-radius:12px; padding:2rem;
                    text-align:center; cursor:pointer; transition:all 0.2s;
                    background:#FAFAFA; position:relative;"
                    ondragover="event.preventDefault(); this.style.borderColor='#4F46E5'; this.style.background='#F5F3FF'"
                    ondragleave="this.style.borderColor='#E5E7EB'; this.style.background='#FAFAFA'"
                    ondrop="handleDrop(event)"
                    onclick="document.getElementById('img-input').click()">
                    <i class="ti ti-photo-plus" style="font-size:2.5rem; color:#9CA3AF; display:block; margin-bottom:0.5rem"></i>
                    <div style="font-size:0.875rem; font-weight:500; color:#374151; margin-bottom:0.25rem">
                        Click to upload or drag & drop photos here
                    </div>
                    <div style="font-size:0.78rem; color:#9CA3AF">
                        Select up to 10 images at once
                    </div>
                    <input type="file" id="img-input" name="images[]"
                           multiple accept="image/*"
                           style="display:none"
                           onchange="previewImages(this.files)">
                </div>

                <!-- Preview grid -->
                <div id="preview-grid" style="display:none; margin-top:1rem">
                    <div style="font-size:0.8rem; color:#6B7280; margin-bottom:0.5rem">
                        <span id="img-count">0</span> image(s) selected
                        <span style="color:#9CA3AF">— first image will be the cover photo</span>
                    </div>
                    <div id="preview-images"
                         style="display:grid; grid-template-columns:repeat(auto-fill,minmax(100px,1fr));
                                gap:8px">
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Specs & pricing
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Price</label>
                        <div style="position:relative">
                            <span style="position:absolute; left:10px; top:50%;
                                         transform:translateY(-50%); color:#9CA3AF">$</span>
                            <input type="number" name="price" class="form-control"
                                   style="padding-left:1.75rem" step="0.01" min="0">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bedrooms</label>
                        <input type="number" name="bedrooms" class="form-control" min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bathrooms</label>
                        <input type="number" name="bathrooms" class="form-control" min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Area (m²)</label>
                        <input type="number" name="area_sqm" class="form-control" step="0.01" min="0">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Key features</label>
                        <input type="text" name="features" class="form-control"
                               placeholder="e.g. Swimming pool, BQ, Security, Generator">
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Location
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control"
                               placeholder="Street address">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Country</label>
                        <input type="text" name="country" class="form-control">
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <label class="form-label">Assigned agent</label>
                <select name="agent_id" class="form-select">
                    <option value="">— No agent —</option>
                    <?php foreach ($agents as $a): ?>
                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="nx-card mb-3">
                <div style="display:flex; align-items:center; justify-content:space-between">
                    <div>
                        <div style="font-size:0.875rem; font-weight:500; color:#111827">
                            Publish to public portal
                        </div>
                        <div style="font-size:0.78rem; color:#9CA3AF; margin-top:2px">
                            Make this listing visible to the public immediately
                        </div>
                    </div>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer">
                        <input type="hidden" name="published" value="0">
                        <input type="checkbox" name="published" value="1"
                               style="width:18px; height:18px; cursor:pointer; accent-color:#4F46E5">
                        <span style="font-size:0.85rem; color:#374151">Published</span>
                    </label>
                </div>
            </div>

            <div style="display:flex; gap:10px">
                <button type="submit" class="btn" style="
                    background:#4F46E5; color:#fff; border-radius:8px;
                    padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                    <i class="ti ti-check"></i> Add listing
                </button>
                <a href="<?= publicUrl('properties') ?>" class="btn" style="
                    background:#F3F4F6; color:#374151; border-radius:8px;
                    padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                    text-decoration:none">Cancel</a>
            </div>
        </div>
    </div>
</form>

<script>
const MAX_IMAGES = 10;
let selectedFiles = new DataTransfer();

function previewImages(files) {
    const remaining = MAX_IMAGES - selectedFiles.items.length;
    const toAdd     = Math.min(files.length, remaining);

    for (let i = 0; i < toAdd; i++) {
        if (selectedFiles.items.length >= MAX_IMAGES) break;
        selectedFiles.items.add(files[i]);
    }

    if (files.length > remaining) {
        alert('Maximum 10 images allowed. Only the first ' + remaining + ' were added.');
    }

    updateInput();
    renderPreviews();
}

function handleDrop(e) {
    e.preventDefault();
    document.getElementById('drop-zone').style.borderColor = '#E5E7EB';
    document.getElementById('drop-zone').style.background  = '#FAFAFA';
    previewImages(e.dataTransfer.files);
}

function renderPreviews() {
    const grid  = document.getElementById('preview-images');
    const wrap  = document.getElementById('preview-grid');
    const count = document.getElementById('img-count');
    grid.innerHTML = '';

    const files = selectedFiles.files;
    if (files.length === 0) { wrap.style.display = 'none'; return; }

    wrap.style.display = 'block';
    count.textContent  = files.length;

    Array.from(files).forEach((file, idx) => {
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.style.cssText = 'position:relative; border-radius:8px; overflow:hidden;';

            const img = document.createElement('img');
            img.src   = e.target.result;
            img.style.cssText = 'width:100%; height:90px; object-fit:cover; display:block; border-radius:8px;';

            const del = document.createElement('button');
            del.type      = 'button';
            del.innerHTML = '<i class="ti ti-x"></i>';
            del.dataset.idx = idx;
            del.style.cssText = `
                position:absolute; top:4px; right:4px; width:22px; height:22px;
                background:rgba(0,0,0,0.6); color:#fff; border:none; border-radius:50%;
                cursor:pointer; font-size:0.7rem; display:flex; align-items:center;
                justify-content:center; padding:0;
            `;
            del.onclick = () => removeImage(idx);

            if (idx === 0) {
                const badge = document.createElement('div');
                badge.textContent = 'Cover';
                badge.style.cssText = `
                    position:absolute; bottom:4px; left:4px; background:#4F46E5;
                    color:#fff; font-size:0.65rem; font-weight:600; padding:2px 6px;
                    border-radius:4px;
                `;
                div.appendChild(badge);
            }

            div.appendChild(img);
            div.appendChild(del);
            grid.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

function removeImage(idx) {
    const dt = new DataTransfer();
    Array.from(selectedFiles.files).forEach((f, i) => {
        if (i !== idx) dt.items.add(f);
    });
    selectedFiles = dt;
    updateInput();
    renderPreviews();
}

function updateInput() {
    const input = document.getElementById('img-input');
    input.files = selectedFiles.files;
}
</script>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';