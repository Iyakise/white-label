<?php

class BookingController extends Controller {

    private function getSettings(): array {
        static $s = null;
        if ($s === null) {
            $db   = getDB();
            $rows = $db->query("SELECT key_name, value FROM settings")->fetchAll();
            $s    = [];
            foreach ($rows as $row) $s[$row['key_name']] = $row['value'];
        }
        return $s;
    }

    public function index() {
        $db = getDB();

        // Get all specializations for dropdown
        $specializations = $db->query("
            SELECT DISTINCT specialization
            FROM doctors
            WHERE is_active = 1
              AND specialization IS NOT NULL
              AND specialization != ''
            ORDER BY specialization ASC
        ")->fetchAll(PDO::FETCH_COLUMN);

        // Get all active doctors for initial load
        $doctors = $db->query("
            SELECT id, name, specialization
            FROM doctors
            WHERE is_active = 1
            ORDER BY name ASC
        ")->fetchAll();

        $settings = $this->getSettings();
        $title    = 'Book an Appointment';
        $this->view('booking/index', compact(
            'specializations', 'doctors', 'settings', 'title'
        ));
    }

    public function getDoctors() {
        // AJAX endpoint — returns doctors filtered by specialization
        header('Content-Type: application/json');

        $specialization = sanitize($_GET['specialization'] ?? '');
        $db = getDB();

        if ($specialization && $specialization !== 'all') {
            $stmt = $db->prepare("
                SELECT id, name, specialization
                FROM doctors
                WHERE is_active = 1 AND specialization = ?
                ORDER BY name ASC
            ");
            $stmt->execute([$specialization]);
        } else {
            $stmt = $db->query("
                SELECT id, name, specialization
                FROM doctors
                WHERE is_active = 1
                ORDER BY name ASC
            ");
        }

        echo json_encode($stmt->fetchAll());
        exit;
    }

    public function getSlots() {
        // AJAX endpoint — returns available time slots for a doctor on a date
        header('Content-Type: application/json');

        $doctorId = (int)($_GET['doctor_id'] ?? 0);
        $date     = sanitize($_GET['date']      ?? '');

        if (!$doctorId || !$date) {
            echo json_encode(['slots' => [], 'booked' => []]);
            exit;
        }

        // Validate date is not in the past
        if (strtotime($date) < strtotime('today')) {
            echo json_encode(['slots' => [], 'booked' => [], 'error' => 'Date is in the past']);
            exit;
        }

        $db = getDB();

        // Get already booked slots for this doctor on this date
        $stmt = $db->prepare("
            SELECT appointment_time
            FROM appointments
            WHERE doctor_id = ?
              AND appointment_date = ?
              AND status NOT IN ('cancelled','no_show')
        ");
        $stmt->execute([$doctorId, $date]);
        $booked = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Generate all slots 8am–5pm every 30 mins
        $allSlots  = [];
        $start     = strtotime('08:00');
        $end       = strtotime('17:00');
        $interval  = 30 * 60;

        while ($start < $end) {
            $allSlots[] = date('H:i:s', $start);
            $start     += $interval;
        }

        // Mark which are available
        $slots = [];
        foreach ($allSlots as $slot) {
            $slots[] = [
                'time'      => $slot,
                'label'     => date('g:i A', strtotime($slot)),
                'available' => !in_array($slot, $booked),
            ];
        }

        echo json_encode([
            'slots'  => $slots,
            'booked' => $booked,
        ]);
        exit;
    }

    public function store() {
        verifyCsrf();

        $name       = sanitize($_POST['name']       ?? '');
        $email      = sanitize($_POST['email']      ?? '');
        $phone      = sanitize($_POST['phone']      ?? '');
        $doctorId   = (int)($_POST['doctor_id']     ?? 0);
        $date       = sanitize($_POST['date']       ?? '');
        $time       = sanitize($_POST['time']       ?? '');
        $message    = sanitize($_POST['message']    ?? '');
        $errors     = [];

        // Validation
        if (strlen($name) < 2)
            $errors[] = 'Please enter your full name.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors[] = 'Please enter a valid email address.';
        if (!$doctorId)
            $errors[] = 'Please select a doctor.';
        if (!$date || strtotime($date) < strtotime('today'))
            $errors[] = 'Please select a valid appointment date.';
        if (!$time)
            $errors[] = 'Please select an appointment time.';

        if ($errors) {
            flash('error', implode('<br>', $errors));
            redirect('book');
            return;
        }

        $db = getDB();

        // ── Duplicate check ────────────────────────────────────────────────
        $dupCheck = $db->prepare("
            SELECT id FROM appointments
            WHERE doctor_id        = ?
              AND appointment_date = ?
              AND appointment_time = ?
              AND status NOT IN ('cancelled','no_show')
            LIMIT 1
        ");
        $dupCheck->execute([$doctorId, $date, $time . ':00']);

        if ($dupCheck->fetch()) {
            flash('error', 'Sorry — that time slot is no longer available. Please choose another time.');
            redirect('book');
            return;
        }

        // ── Get doctor name ────────────────────────────────────────────────
        $docStmt = $db->prepare("SELECT name, specialization FROM doctors WHERE id = ? LIMIT 1");
        $docStmt->execute([$doctorId]);
        $doctor  = $docStmt->fetch();

        if (!$doctor) {
            flash('error', 'Selected doctor not found. Please try again.');
            redirect('book');
            return;
        }

        // ── Insert appointment ─────────────────────────────────────────────
        $title = 'Public booking — ' . $name;

        $stmt = $db->prepare("
            INSERT INTO appointments
                (doctor_id, title, description, status, priority,
                 appointment_date, appointment_time, duration_mins,
                 booked_by_name, booked_by_email, booked_by_phone,
                 booking_source, booking_message, created_at, updated_at)
            VALUES
                (?, ?, ?, 'scheduled', 'normal',
                 ?, ?, 30,
                 ?, ?, ?,
                 'public', ?, NOW(), NOW())
        ");
        $stmt->execute([
            $doctorId,
            $title,
            'Appointment booked online by ' . $name,
            $date,
            $time . ':00',
            $name,
            $email,
            $phone,
            $message,
        ]);

        $appointmentId = $db->lastInsertId();

        // ── Notify all admins — notification bell ──────────────────────────
        $admins = $db->query(
            "SELECT id FROM users WHERE role IN ('admin','superadmin') AND is_active = 1"
        )->fetchAll();

        $notifMessage = $name . ' booked with Dr. ' . $doctor['name']
            . ' on ' . date('M j, Y', strtotime($date))
            . ' at ' . date('g:i A', strtotime($time));

        foreach ($admins as $admin) {
            notify(
                $admin['id'],
                'New appointment booking',
                $notifMessage,
                'info',
                'appointments/' . $appointmentId
            );
        }

        // ── Email admins ───────────────────────────────────────────────────
        $settings = $this->getSettings();
        $companyName = $settings['company_name'] ?? 'Nexora';

        sendMailToAdmins(
            'New appointment — ' . $name . ' with Dr. ' . $doctor['name'],
            '<h2 style="color:#111827;margin-bottom:8px">New online booking</h2>
             <p>A patient has booked an appointment through your public portal.</p>
             <table style="width:100%;border-collapse:collapse;margin:16px 0">
               <tr style="border-bottom:1px solid #E5E7EB">
                 <td style="padding:8px 0;color:#6B7280;font-size:14px;width:140px">Patient name</td>
                 <td style="padding:8px 0;font-weight:500;font-size:14px">' . htmlspecialchars($name) . '</td>
               </tr>
               <tr style="border-bottom:1px solid #E5E7EB">
                 <td style="padding:8px 0;color:#6B7280;font-size:14px">Email</td>
                 <td style="padding:8px 0;font-size:14px">' . htmlspecialchars($email) . '</td>
               </tr>
               <tr style="border-bottom:1px solid #E5E7EB">
                 <td style="padding:8px 0;color:#6B7280;font-size:14px">Phone</td>
                 <td style="padding:8px 0;font-size:14px">' . htmlspecialchars($phone ?: '—') . '</td>
               </tr>
               <tr style="border-bottom:1px solid #E5E7EB">
                 <td style="padding:8px 0;color:#6B7280;font-size:14px">Doctor</td>
                 <td style="padding:8px 0;font-weight:500;font-size:14px">Dr. ' . htmlspecialchars($doctor['name']) . '
                   <span style="color:#6B7280;font-weight:400"> — ' . htmlspecialchars($doctor['specialization'] ?? '') . '</span>
                 </td>
               </tr>
               <tr style="border-bottom:1px solid #E5E7EB">
                 <td style="padding:8px 0;color:#6B7280;font-size:14px">Date</td>
                 <td style="padding:8px 0;font-weight:500;font-size:14px">' . date('l, F j, Y', strtotime($date)) . '</td>
               </tr>
               <tr style="border-bottom:1px solid #E5E7EB">
                 <td style="padding:8px 0;color:#6B7280;font-size:14px">Time</td>
                 <td style="padding:8px 0;font-weight:500;font-size:14px">' . date('g:i A', strtotime($time)) . '</td>
               </tr>
               <tr>
                 <td style="padding:8px 0;color:#6B7280;font-size:14px">Message</td>
                 <td style="padding:8px 0;font-size:14px">' . nl2br(htmlspecialchars($message ?: '—')) . '</td>
               </tr>
             </table>
             <a href="' . APP_URL . '/appointments/' . $appointmentId . '"
                style="background:#4F46E5;color:#fff;padding:10px 20px;border-radius:8px;
                       text-decoration:none;font-size:14px;font-weight:500;display:inline-block">
                View appointment →
             </a>'
        );

        // ── Confirmation email to patient ──────────────────────────────────
        sendMail(
            $email,
            $name,
            'Appointment confirmed — Dr. ' . $doctor['name'],
            '<h2 style="color:#111827;margin-bottom:8px">Your appointment is confirmed ✅</h2>
             <p>Thank you, <strong>' . htmlspecialchars($name) . '</strong>. Your appointment has been booked successfully.</p>
             <div style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:10px;
                          padding:1.25rem;margin:1.25rem 0">
               <table style="width:100%;border-collapse:collapse">
                 <tr>
                   <td style="padding:6px 0;color:#6B7280;font-size:14px;width:120px">Doctor</td>
                   <td style="padding:6px 0;font-weight:600;font-size:14px;color:#111827">
                     Dr. ' . htmlspecialchars($doctor['name']) . '
                   </td>
                 </tr>
                 <tr>
                   <td style="padding:6px 0;color:#6B7280;font-size:14px">Date</td>
                   <td style="padding:6px 0;font-weight:600;font-size:14px;color:#111827">
                     ' . date('l, F j, Y', strtotime($date)) . '
                   </td>
                 </tr>
                 <tr>
                   <td style="padding:6px 0;color:#6B7280;font-size:14px">Time</td>
                   <td style="padding:6px 0;font-weight:600;font-size:14px;color:#111827">
                     ' . date('g:i A', strtotime($time)) . '
                   </td>
                 </tr>
               </table>
             </div>
             <p style="color:#6B7280;font-size:14px">
               Please arrive 10 minutes before your appointment time.
               If you need to cancel or reschedule, please contact us as soon as possible.
             </p>
             <p style="color:#9CA3AF;font-size:13px;margin-top:1rem">
               — The team at ' . htmlspecialchars($companyName) . '
             </p>'
        );

        redirect('book/confirmation/' . $appointmentId);
    }

    public function confirmation($id) {
        $db   = getDB();
        $stmt = $db->prepare("
            SELECT a.*, d.name AS doctor_name, d.specialization
            FROM appointments a
            LEFT JOIN doctors d ON d.id = a.doctor_id
            WHERE a.id = ? AND a.booking_source = 'public'
            LIMIT 1
        ");
        $stmt->execute([$id]);
        $appointment = $stmt->fetch();

        if (!$appointment) {
            redirect('book');
            return;
        }

        $settings = $this->getSettings();
        $title    = 'Booking Confirmed';
        $this->view('booking/confirmation', compact('appointment', 'settings', 'title'));
    }
}