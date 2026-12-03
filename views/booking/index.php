<?php
$companyName = $settings['company_name'] ?? 'Nexora';
$companyLogo = $settings['company_logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book an Appointment — <?= htmlspecialchars($companyName) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <style>
        :root { --nx:#4F46E5; --nx-dark:#3730A3; }
        * { box-sizing:border-box; }
        body { font-family:'Segoe UI',system-ui,sans-serif; background:#F3F4F6; color:#111827; margin:0; }

        /* Nav */
        .book-nav {
            background:#fff; border-bottom:1px solid #E5E7EB;
            padding:0 2rem; height:60px; display:flex;
            align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:100;
        }
        .book-logo { font-size:1.2rem; font-weight:700; color:var(--nx); text-decoration:none; }
        .btn-login { background:var(--nx); color:#fff !important; padding:0.4rem 1rem; border-radius:7px; font-size:0.85rem; text-decoration:none; }

        /* Hero */
        .book-hero {
            background:linear-gradient(135deg,#1E1B4B 0%,#312E81 60%,#4F46E5 100%);
            padding:3.5rem 2rem 3rem; text-align:center; color:#fff;
        }
        .book-hero h1 { font-size:clamp(1.8rem,4vw,2.8rem); font-weight:700; margin-bottom:0.5rem; }
        .book-hero p { font-size:0.95rem; opacity:0.75; margin:0; }

        /* Steps indicator */
        .steps-bar {
            background:#fff; border-bottom:1px solid #E5E7EB;
            padding:1rem 2rem; display:flex;
            justify-content:center; gap:0;
        }
        .step-item {
            display:flex; align-items:center; gap:8px;
            font-size:0.82rem; color:#9CA3AF; padding:0 1.5rem;
        }
        .step-item.active { color:var(--nx); }
        .step-item.done { color:#16A34A; }
        .step-num {
            width:26px; height:26px; border-radius:50%; display:flex;
            align-items:center; justify-content:center; font-size:0.78rem;
            font-weight:600; background:#E5E7EB; color:#9CA3AF; flex-shrink:0;
        }
        .step-item.active .step-num { background:var(--nx); color:#fff; }
        .step-item.done  .step-num { background:#16A34A; color:#fff; }
        .step-divider { width:40px; height:1px; background:#E5E7EB; align-self:center; }

        /* Form card */
        .book-card {
            background:#fff; border-radius:16px; border:1px solid #E5E7EB;
            padding:2rem; max-width:640px; margin:0 auto;
        }
        .section-title {
            font-size:1rem; font-weight:600; color:#111827;
            margin-bottom:1.25rem; padding-bottom:0.75rem;
            border-bottom:1px solid #F3F4F6;
            display:flex; align-items:center; gap:8px;
        }
        .section-title i { color:var(--nx); }
        .form-label { font-size:0.85rem; font-weight:500; color:#374151; }
        .form-control, .form-select {
            border:1px solid #D1D5DB; border-radius:8px; font-size:0.9rem;
            padding:0.6rem 0.85rem;
        }
        .form-control:focus, .form-select:focus {
            border-color:var(--nx); box-shadow:0 0 0 3px rgba(79,70,229,0.1);
        }

        /* Doctor card */
        .doctor-card {
            border:2px solid #E5E7EB; border-radius:10px; padding:1rem;
            cursor:pointer; transition:all 0.15s; display:flex;
            align-items:center; gap:12px;
        }
        .doctor-card:hover { border-color:var(--nx); background:#F5F3FF; }
        .doctor-card.selected { border-color:var(--nx); background:#EEF2FF; }
        .doctor-avatar {
            width:44px; height:44px; border-radius:50%; background:var(--nx);
            color:#fff; display:flex; align-items:center; justify-content:center;
            font-size:0.9rem; font-weight:600; flex-shrink:0;
        }
        .doctor-name { font-weight:600; font-size:0.9rem; color:#111827; }
        .doctor-spec { font-size:0.78rem; color:#6B7280; margin-top:1px; }
        .doctor-check {
            margin-left:auto; width:20px; height:20px; border-radius:50%;
            background:var(--nx); color:#fff; display:none;
            align-items:center; justify-content:center; font-size:0.75rem;
        }
        .doctor-card.selected .doctor-check { display:flex; }

        /* Time slots */
        .slots-grid {
            display:grid; grid-template-columns:repeat(auto-fill, minmax(90px,1fr));
            gap:8px; margin-top:0.75rem;
        }
        .slot-btn {
            padding:8px 6px; border:1.5px solid #E5E7EB; border-radius:8px;
            background:#fff; font-size:0.8rem; cursor:pointer; text-align:center;
            transition:all 0.15s; color:#374151;
        }
        .slot-btn:hover:not(.booked) { border-color:var(--nx); background:#EEF2FF; color:var(--nx); }
        .slot-btn.selected { border-color:var(--nx); background:var(--nx); color:#fff; }
        .slot-btn.booked {
            background:#F9FAFB; color:#D1D5DB; cursor:not-allowed;
            border-color:#F3F4F6; text-decoration:line-through;
        }

        /* Submit button */
        .btn-book {
            background:var(--nx); color:#fff; border:none; border-radius:10px;
            padding:0.75rem 2rem; font-size:0.95rem; font-weight:600;
            width:100%; cursor:pointer; transition:background 0.2s;
        }
        .btn-book:hover { background:var(--nx-dark); }
        .btn-book:disabled { background:#9CA3AF; cursor:not-allowed; }

        /* Loading spinner */
        .spinner {
            display:inline-block; width:16px; height:16px;
            border:2px solid rgba(79,70,229,0.3); border-top-color:var(--nx);
            border-radius:50%; animation:spin 0.6s linear infinite;
        }
        @keyframes spin { to { transform:rotate(360deg); } }

        /* Alert */
        .alert-error {
            background:#FEF2F2; color:#B91C1C; border:1px solid #FECACA;
            border-radius:8px; padding:0.75rem 1rem; font-size:0.875rem; margin-bottom:1rem;
        }

        /* Footer */
        .book-footer {
            background:#1E1B4B; color:rgba(255,255,255,0.5);
            padding:1.5rem; text-align:center; font-size:0.85rem; margin-top:3rem;
        }
        .book-footer a { color:#A5B4FC; text-decoration:none; }
    </style>
</head>
<body>

<!-- Nav -->
<nav class="book-nav">
    <a href="<?= publicUrl('book') ?>" class="book-logo">
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                 style="height:36px; max-width:160px; object-fit:contain"
                 alt="<?= htmlspecialchars($companyName) ?>">
        <?php else: ?>
            <i class="ti ti-heart-rate-monitor"></i>
            <?= htmlspecialchars($companyName) ?>
        <?php endif; ?>
    </a>
    <a href="<?= publicUrl('login') ?>" class="btn-login">Staff login</a>
</nav>

<!-- Hero -->
<div class="book-hero">
    <h1><i class="ti ti-calendar-plus"></i> Book an Appointment</h1>
    <p>Schedule your visit with one of our doctors in just a few steps</p>
</div>

<!-- Steps bar -->
<div class="steps-bar">
    <div class="step-item active" id="step-ind-1">
        <div class="step-num">1</div>
        <span>Your details</span>
    </div>
    <div class="step-divider"></div>
    <div class="step-item" id="step-ind-2">
        <div class="step-num">2</div>
        <span>Choose doctor</span>
    </div>
    <div class="step-divider"></div>
    <div class="step-item" id="step-ind-3">
        <div class="step-num">3</div>
        <span>Date & time</span>
    </div>
    <div class="step-divider"></div>
    <div class="step-item" id="step-ind-4">
        <div class="step-num">4</div>
        <span>Confirm</span>
    </div>
</div>

<div style="padding:2rem 1rem; max-width:680px; margin:0 auto">

    <?php if (hasFlash('error')): ?>
    <div class="alert-error">
        <i class="ti ti-alert-circle"></i> <?= flash('error') ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= publicUrl('book') ?>" id="booking-form">
        <?= csrfField() ?>
        <input type="hidden" name="doctor_id" id="selected-doctor-id" value="">
        <input type="hidden" name="time"      id="selected-time"      value="">

        <!-- STEP 1: Patient details -->
        <div class="book-card mb-3" id="step-1">
            <div class="section-title">
                <i class="ti ti-user"></i> Step 1 — Your details
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full name <span style="color:#DC2626">*</span></label>
                    <input type="text" name="name" id="patient-name" class="form-control"
                           placeholder="e.g. Idongesit Effiong" required autofocus
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone number</label>
                    <input type="text" name="phone" class="form-control"
                           placeholder="+234 800 000 0000"
                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Email address <span style="color:#DC2626">*</span></label>
                    <input type="email" name="email" class="form-control"
                           placeholder="your@email.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    <div class="form-text">
                        Your confirmation will be sent to this address.
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Reason for visit</label>
                    <textarea name="message" class="form-control" rows="2"
                              placeholder="Brief description of your symptoms or reason for visit..."><?=
                        htmlspecialchars($_POST['message'] ?? '')
                    ?></textarea>
                </div>
            </div>
            <div style="text-align:right; margin-top:1rem">
                <button type="button" onclick="goToStep(2)"
                        style="background:var(--nx); color:#fff; border:none; border-radius:8px;
                               padding:0.55rem 1.4rem; font-size:0.9rem; font-weight:500; cursor:pointer">
                    Continue <i class="ti ti-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- STEP 2: Choose doctor -->
        <div class="book-card mb-3" id="step-2" style="display:none">
            <div class="section-title">
                <i class="ti ti-stethoscope"></i> Step 2 — Choose your doctor
            </div>

            <!-- Specialty filter -->
            <div class="mb-3">
                <label class="form-label">Filter by specialization</label>
                <select id="spec-filter" class="form-select" onchange="filterDoctors()">
                    <option value="all">All specializations</option>
                    <?php foreach ($specializations as $spec): ?>
                    <option value="<?= htmlspecialchars($spec) ?>">
                        <?= htmlspecialchars($spec) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Doctor list -->
            <div id="doctors-loading" style="display:none; text-align:center; padding:1rem; color:#9CA3AF">
                <span class="spinner"></span> Loading doctors...
            </div>

            <div id="doctors-list">
                <?php if (empty($doctors)): ?>
                    <div style="text-align:center; padding:2rem; color:#9CA3AF">
                        <i class="ti ti-stethoscope" style="font-size:2rem; display:block; margin-bottom:0.5rem"></i>
                        No doctors available at the moment.
                    </div>
                <?php else: ?>
                    <div class="row g-2" id="doctors-grid">
                        <?php foreach ($doctors as $d): ?>
                        <div class="col-12 doctor-item" data-spec="<?= htmlspecialchars($d['specialization'] ?? '') ?>">
                            <div class="doctor-card"
                                 onclick="selectDoctor(<?= $d['id'] ?>, '<?= htmlspecialchars(addslashes($d['name'])) ?>', '<?= htmlspecialchars(addslashes($d['specialization'] ?? '')) ?>', this)">
                                <div class="doctor-avatar">
                                    <?= strtoupper(substr($d['name'], 0, 2)) ?>
                                </div>
                                <div>
                                    <div class="doctor-name">Dr. <?= htmlspecialchars($d['name']) ?></div>
                                    <?php if ($d['specialization']): ?>
                                    <div class="doctor-spec">
                                        <i class="ti ti-activity" style="font-size:0.7rem"></i>
                                        <?= htmlspecialchars($d['specialization']) ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="doctor-check">
                                    <i class="ti ti-check"></i>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div id="doctor-selected-info" style="display:none; margin-top:1rem; background:#EEF2FF;
                 border-radius:8px; padding:0.75rem 1rem; font-size:0.875rem; color:#3730A3">
                <i class="ti ti-circle-check"></i>
                Selected: <strong id="selected-doctor-name"></strong>
            </div>

            <div style="display:flex; justify-content:space-between; margin-top:1rem">
                <button type="button" onclick="goToStep(1)"
                        style="background:#F3F4F6; color:#374151; border:none; border-radius:8px;
                               padding:0.55rem 1.2rem; font-size:0.9rem; cursor:pointer">
                    <i class="ti ti-arrow-left"></i> Back
                </button>
                <button type="button" id="step2-next" onclick="goToStep(3)" disabled
                        style="background:var(--nx); color:#fff; border:none; border-radius:8px;
                               padding:0.55rem 1.4rem; font-size:0.9rem; font-weight:500;
                               cursor:pointer; opacity:0.5">
                    Continue <i class="ti ti-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- STEP 3: Date & time -->
        <div class="book-card mb-3" id="step-3" style="display:none">
            <div class="section-title">
                <i class="ti ti-calendar"></i> Step 3 — Choose date & time
            </div>

            <div class="mb-3">
                <label class="form-label">Appointment date <span style="color:#DC2626">*</span></label>
                <input type="date" name="date" id="appt-date" class="form-control"
                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                       onchange="loadSlots()"
                       value="<?= htmlspecialchars($_POST['date'] ?? '') ?>">
                <div class="form-text">
                    Appointments available Monday–Saturday, 8:00 AM – 5:00 PM
                </div>
            </div>

            <div id="slots-section" style="display:none">
                <label class="form-label">
                    Available time slots
                    <span id="slots-date-label" style="color:#9CA3AF; font-weight:400; margin-left:4px"></span>
                </label>
                <div id="slots-loading" style="display:none; text-align:center; padding:1rem; color:#9CA3AF">
                    <span class="spinner"></span> Loading available slots...
                </div>
                <div class="slots-grid" id="slots-grid"></div>
                <div id="no-slots" style="display:none; text-align:center; padding:1.5rem; color:#9CA3AF">
                    <i class="ti ti-calendar-x" style="font-size:1.5rem; display:block; margin-bottom:0.5rem"></i>
                    No available slots for this date. Please try another day.
                </div>
            </div>

            <div id="time-selected-info" style="display:none; margin-top:1rem; background:#F0FDF4;
                 border-radius:8px; padding:0.75rem 1rem; font-size:0.875rem; color:#15803D">
                <i class="ti ti-circle-check"></i>
                Selected: <strong id="selected-time-label"></strong>
            </div>

            <div style="display:flex; justify-content:space-between; margin-top:1rem">
                <button type="button" onclick="goToStep(2)"
                        style="background:#F3F4F6; color:#374151; border:none; border-radius:8px;
                               padding:0.55rem 1.2rem; font-size:0.9rem; cursor:pointer">
                    <i class="ti ti-arrow-left"></i> Back
                </button>
                <button type="button" id="step3-next" onclick="goToStep(4)" disabled
                        style="background:var(--nx); color:#fff; border:none; border-radius:8px;
                               padding:0.55rem 1.4rem; font-size:0.9rem; font-weight:500;
                               cursor:pointer; opacity:0.5">
                    Continue <i class="ti ti-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- STEP 4: Confirm -->
        <div class="book-card mb-3" id="step-4" style="display:none">
            <div class="section-title">
                <i class="ti ti-clipboard-check"></i> Step 4 — Confirm your booking
            </div>

            <!-- Summary -->
            <div style="background:#F9FAFB; border-radius:10px; padding:1.25rem; margin-bottom:1.5rem">
                <div style="font-weight:600; font-size:0.9rem; color:#111827; margin-bottom:0.75rem">
                    Booking summary
                </div>
                <div style="display:flex; flex-direction:column; gap:8px">
                    <div style="display:flex; justify-content:space-between; font-size:0.875rem">
                        <span style="color:#6B7280">Patient</span>
                        <span style="font-weight:500" id="confirm-name">—</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:0.875rem">
                        <span style="color:#6B7280">Email</span>
                        <span style="font-weight:500" id="confirm-email">—</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:0.875rem">
                        <span style="color:#6B7280">Doctor</span>
                        <span style="font-weight:500; color:var(--nx)" id="confirm-doctor">—</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:0.875rem">
                        <span style="color:#6B7280">Date</span>
                        <span style="font-weight:500" id="confirm-date">—</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:0.875rem">
                        <span style="color:#6B7280">Time</span>
                        <span style="font-weight:500" id="confirm-time">—</span>
                    </div>
                </div>
            </div>

            <div style="background:#FFFBEB; border:1px solid #FDE68A; border-radius:8px;
                         padding:0.75rem 1rem; font-size:0.82rem; color:#92400E; margin-bottom:1.5rem">
                <i class="ti ti-info-circle"></i>
                A confirmation email will be sent to your email address once your booking is submitted.
                Please arrive 10 minutes before your appointment.
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center">
                <button type="button" onclick="goToStep(3)"
                        style="background:#F3F4F6; color:#374151; border:none; border-radius:8px;
                               padding:0.55rem 1.2rem; font-size:0.9rem; cursor:pointer">
                    <i class="ti ti-arrow-left"></i> Back
                </button>
                <button type="submit" class="btn-book" id="submit-btn"
                        style="width:auto; padding:0.65rem 2rem">
                    <i class="ti ti-calendar-check"></i> Confirm booking
                </button>
            </div>
        </div>

    </form>
</div>

<footer class="book-footer">
    <div>
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                 style="height:24px; max-width:100px; object-fit:contain; opacity:0.6" alt="">
        <?php else: ?>
            <strong style="color:rgba(255,255,255,0.6)"><?= htmlspecialchars($companyName) ?></strong>
        <?php endif; ?>
        — Online Appointment Booking
    </div>
    <div style="margin-top:0.4rem">
        <a href="<?= publicUrl('login') ?>">Staff login</a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ── State ─────────────────────────────────────────────────────────────────
let selectedDoctorId   = null;
let selectedDoctorName = '';
let selectedTime       = '';
let selectedTimeLabel  = '';

// ── Step navigation ────────────────────────────────────────────────────────
function goToStep(step) {
    // Validate step 1 before proceeding
    if (step > 1) {
        const name  = document.getElementById('patient-name').value.trim();
        const email = document.querySelector('[name="email"]').value.trim();
        if (!name || !email) {
            alert('Please fill in your name and email before continuing.');
            goToStep(1);
            return;
        }
    }
    if (step > 2 && !selectedDoctorId) {
        alert('Please select a doctor before continuing.');
        return;
    }
    if (step > 3 && (!document.getElementById('appt-date').value || !selectedTime)) {
        alert('Please select a date and time before continuing.');
        return;
    }

    // Hide all steps
    [1,2,3,4].forEach(s => {
        document.getElementById('step-' + s).style.display = 'none';
        const ind = document.getElementById('step-ind-' + s);
        if (ind) ind.className = 'step-item';
    });

    // Show current step
    document.getElementById('step-' + step).style.display = '';
    const ind = document.getElementById('step-ind-' + step);
    if (ind) ind.className = 'step-item active';

    // Mark previous steps as done
    for (let i = 1; i < step; i++) {
        const prev = document.getElementById('step-ind-' + i);
        if (prev) prev.className = 'step-item done';
    }

    // Fill confirmation summary
    if (step === 4) fillSummary();

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── Doctor selection ────────────────────────────────────────────────────────
function selectDoctor(id, name, spec, card) {
    document.querySelectorAll('.doctor-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
    selectedDoctorId   = id;
    selectedDoctorName = 'Dr. ' + name + (spec ? ' — ' + spec : '');
    document.getElementById('selected-doctor-id').value = id;
    document.getElementById('selected-doctor-name').textContent = 'Dr. ' + name + (spec ? ' (' + spec + ')' : '');
    document.getElementById('doctor-selected-info').style.display = 'block';
    const btn = document.getElementById('step2-next');
    btn.disabled = false;
    btn.style.opacity = '1';
    // Reset slots when doctor changes
    selectedTime = '';
    selectedTimeLabel = '';
    document.getElementById('selected-time').value = '';
    document.getElementById('time-selected-info').style.display = 'none';
    const step3next = document.getElementById('step3-next');
    step3next.disabled = true;
    step3next.style.opacity = '0.5';
    if (document.getElementById('appt-date').value) loadSlots();
}

// ── Specialty filter (AJAX) ─────────────────────────────────────────────────
function filterDoctors() {
    const spec = document.getElementById('spec-filter').value;
    const loading = document.getElementById('doctors-loading');
    const grid    = document.getElementById('doctors-grid');

    if (!grid) return;

    loading.style.display = 'block';
    grid.style.display = 'none';

    fetch('<?= publicUrl('book/doctors') ?>?specialization=' + encodeURIComponent(spec))
        .then(r => r.json())
        .then(doctors => {
            loading.style.display = 'none';
            grid.innerHTML = '';

            if (!doctors.length) {
                grid.innerHTML = '<div style="text-align:center;padding:2rem;color:#9CA3AF;grid-column:1/-1">' +
                    '<i class="ti ti-stethoscope" style="font-size:2rem;display:block;margin-bottom:0.5rem"></i>' +
                    'No doctors available for this specialization.</div>';
                grid.style.display = 'grid';
                return;
            }

            doctors.forEach(d => {
                const initials = d.name.substring(0,2).toUpperCase();
                const isSelected = selectedDoctorId === d.id;
                const div = document.createElement('div');
                div.className = 'col-12 doctor-item';
                div.dataset.spec = d.specialization || '';
                div.innerHTML = `
                    <div class="doctor-card ${isSelected ? 'selected' : ''}"
                         onclick="selectDoctor(${d.id}, '${d.name.replace(/'/g,"\\'")}',
                                  '${(d.specialization||'').replace(/'/g,"\\'")}', this)">
                        <div class="doctor-avatar">${initials}</div>
                        <div>
                            <div class="doctor-name">Dr. ${d.name}</div>
                            ${d.specialization ? `<div class="doctor-spec"><i class="ti ti-activity" style="font-size:0.7rem"></i> ${d.specialization}</div>` : ''}
                        </div>
                        <div class="doctor-check" ${isSelected ? '' : 'style="display:none"'}>
                            <i class="ti ti-check"></i>
                        </div>
                    </div>`;
                grid.appendChild(div);
            });

            grid.style.display = 'grid';
        })
        .catch(() => {
            loading.style.display = 'none';
            grid.style.display = 'grid';
        });
}

// ── Time slots (AJAX) ───────────────────────────────────────────────────────
function loadSlots() {
    const date     = document.getElementById('appt-date').value;
    const doctorId = selectedDoctorId;

    if (!date) return;

    const section = document.getElementById('slots-section');
    const loading = document.getElementById('slots-loading');
    const grid    = document.getElementById('slots-grid');
    const noSlots = document.getElementById('no-slots');
    const dateLabel = document.getElementById('slots-date-label');

    section.style.display = 'block';
    loading.style.display = 'block';
    grid.style.display    = 'none';
    noSlots.style.display = 'none';

    const d = new Date(date);
    dateLabel.textContent = '— ' + d.toLocaleDateString('en-US', { weekday:'long', month:'long', day:'numeric' });

    const url = '<?= publicUrl('book/slots') ?>?doctor_id=' + (doctorId || 0) + '&date=' + encodeURIComponent(date);

    fetch(url)
        .then(r => r.json())
        .then(data => {
            loading.style.display = 'none';

            if (!data.slots || !data.slots.length) {
                noSlots.style.display = 'block';
                return;
            }

            const available = data.slots.filter(s => s.available);
            if (!available.length) {
                noSlots.style.display = 'block';
                return;
            }

            grid.innerHTML = '';
            data.slots.forEach(slot => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'slot-btn' + (slot.booked ? ' booked' : '') + (slot.time === selectedTime ? ' selected' : '');
                btn.textContent = slot.label;
                btn.disabled = !slot.available;
                if (slot.available) {
                    btn.onclick = () => selectSlot(slot.time, slot.label, btn);
                }
                grid.appendChild(btn);
            });

            grid.style.display = 'grid';
        })
        .catch(() => {
            loading.style.display = 'none';
            noSlots.style.display = 'block';
        });
}

// ── Select time slot ────────────────────────────────────────────────────────
function selectSlot(time, label, btn) {
    document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    selectedTime      = time;
    selectedTimeLabel = label;
    document.getElementById('selected-time').value = time.substring(0, 5);
    document.getElementById('selected-time-label').textContent = label + ' on ' +
        new Date(document.getElementById('appt-date').value).toLocaleDateString('en-US',
            { weekday:'long', month:'long', day:'numeric' });
    document.getElementById('time-selected-info').style.display = 'block';
    const btn3 = document.getElementById('step3-next');
    btn3.disabled = false;
    btn3.style.opacity = '1';
}

// ── Fill summary ────────────────────────────────────────────────────────────
function fillSummary() {
    document.getElementById('confirm-name').textContent   = document.getElementById('patient-name').value;
    document.getElementById('confirm-email').textContent  = document.querySelector('[name="email"]').value;
    document.getElementById('confirm-doctor').textContent = selectedDoctorName || '—';
    const dateVal = document.getElementById('appt-date').value;
    document.getElementById('confirm-date').textContent   = dateVal
        ? new Date(dateVal).toLocaleDateString('en-US', { weekday:'long', month:'long', day:'numeric', year:'numeric' })
        : '—';
    document.getElementById('confirm-time').textContent   = selectedTimeLabel || '—';
}

// ── Prevent double submit ───────────────────────────────────────────────────
document.getElementById('booking-form').addEventListener('submit', function() {
    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Booking...';
});
</script>
</body>
</html>