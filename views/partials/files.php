<?php
/**
 * Reusable file upload panel
 * Required vars: $module (string), $refId (int), $files (array), $backUrl (string)
 */
?>
<div class="nx-card">
    <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem;
                 padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6;
                 display:flex; align-items:center; justify-content:space-between">
        <span><i class="ti ti-paperclip" style="color:#4F46E5"></i> Attachments
            <span style="font-size:0.78rem; color:#9CA3AF; font-weight:400; margin-left:4px">
                (<?= count($files) ?>)
            </span>
        </span>
    </div>

    <!-- Upload form -->
    <form method="POST" action="<?= publicUrl('files/upload') ?>"
          enctype="multipart/form-data" style="margin-bottom:1rem">
        <?= csrfField() ?>
        <input type="hidden" name="module"  value="<?= htmlspecialchars($module) ?>">
        <input type="hidden" name="ref_id"  value="<?= $refId ?>">
        <input type="hidden" name="back"    value="<?= htmlspecialchars($backUrl) ?>">

        <div style="border:2px dashed #E5E7EB; border-radius:10px; padding:1.2rem;
                     text-align:center; cursor:pointer; transition:border-color 0.2s;
                     position:relative"
             id="drop-zone"
             ondragover="event.preventDefault(); this.style.borderColor='#4F46E5'"
             ondragleave="this.style.borderColor='#E5E7EB'"
             ondrop="handleDrop(event)">
            <i class="ti ti-cloud-upload" style="font-size:1.8rem; color:#9CA3AF; display:block; margin-bottom:0.4rem"></i>
            <div style="font-size:0.85rem; color:#6B7280; margin-bottom:0.5rem">
                Drag & drop files here or
                <label for="file-input" style="color:#4F46E5; cursor:pointer; font-weight:500">
                    browse
                </label>
            </div>
            <div style="font-size:0.75rem; color:#9CA3AF">
                PDF, Word, Excel, Images, ZIP — max 10MB
            </div>
            <input type="file" id="file-input" name="file"
                   style="position:absolute; inset:0; opacity:0; cursor:pointer"
                   onchange="showFileName(this)">
        </div>

        <div id="file-name-display" style="font-size:0.8rem; color:#4F46E5;
              margin-top:0.5rem; display:none">
            <i class="ti ti-file"></i> <span id="file-name-text"></span>
        </div>

        <button type="submit" id="upload-btn" class="btn" style="
            margin-top:0.75rem; background:#4F46E5; color:#fff;
            border-radius:8px; padding:0.5rem 1.2rem;
            font-size:0.85rem; border:none; display:none">
            <i class="ti ti-upload"></i> Upload file
        </button>
    </form>

    <!-- File list -->
    <?php if (empty($files)): ?>
        <div style="text-align:center; padding:1rem; color:#9CA3AF; font-size:0.825rem">
            No files attached yet.
        </div>
    <?php else: ?>
        <?php foreach ($files as $f): ?>
        <div style="display:flex; align-items:center; gap:10px; padding:0.65rem 0;
                     border-bottom:1px solid #F9FAFB">
            <div style="width:34px; height:34px; background:#F3F4F6; border-radius:8px;
                         display:flex; align-items:center; justify-content:center;
                         color:#4F46E5; font-size:1.1rem; flex-shrink:0">
                <i class="ti <?= Uploader::fileIcon($f['mimetype']) ?>"></i>
            </div>
            <div style="flex:1; min-width:0">
                <div style="font-size:0.825rem; font-weight:500; color:#111827;
                             white-space:nowrap; overflow:hidden; text-overflow:ellipsis">
                    <?= htmlspecialchars($f['original']) ?>
                </div>
                <div style="font-size:0.72rem; color:#9CA3AF; margin-top:1px">
                    <?= Uploader::formatSize($f['size']) ?>
                    &nbsp;·&nbsp;
                    <?= timeAgo($f['created_at']) ?>
                    &nbsp;·&nbsp;
                    <?= htmlspecialchars($f['uploader_name'] ?? 'Unknown') ?>
                </div>
            </div>
            <div style="display:flex; gap:6px; flex-shrink:0">
                <a href="<?= publicUrl('files/download/'.$f['id']) ?>"
                   title="Download"
                   style="width:30px; height:30px; border-radius:6px; border:1px solid #E5E7EB;
                           display:flex; align-items:center; justify-content:center;
                           color:#374151; text-decoration:none; font-size:0.9rem">
                    <i class="ti ti-download"></i>
                </a>
                <form method="POST" action="<?= publicUrl('files/delete/'.$f['id']) ?>"
                      onsubmit="return confirm('Delete this file?')">
                    <?= csrfField() ?>
                    <input type="hidden" name="back" value="<?= htmlspecialchars($backUrl) ?>">
                    <button type="submit" title="Delete"
                            style="width:30px; height:30px; border-radius:6px;
                                    border:1px solid #FECACA; background:none;
                                    display:flex; align-items:center; justify-content:center;
                                    color:#DC2626; cursor:pointer; font-size:0.9rem">
                        <i class="ti ti-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
function showFileName(input) {
    if (input.files.length > 0) {
        document.getElementById('file-name-text').textContent = input.files[0].name;
        document.getElementById('file-name-display').style.display = 'block';
        document.getElementById('upload-btn').style.display = 'inline-block';
    }
}
function handleDrop(e) {
    e.preventDefault();
    document.getElementById('drop-zone').style.borderColor = '#E5E7EB';
    const dt    = e.dataTransfer;
    const input = document.getElementById('file-input');
    if (dt.files.length > 0) {
        // Transfer dropped file to input
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(dt.files[0]);
        input.files = dataTransfer.files;
        showFileName(input);
    }
}
</script>