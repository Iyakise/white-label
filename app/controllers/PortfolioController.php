<?php

class PortfolioController extends Controller {

    public function index() {
        $db = getDB();

        // Stats
        $stats = $db->query("
            SELECT
                COUNT(*)                        AS total,
                SUM(status = 'completed')       AS completed,
                SUM(status = 'active')          AS active,
                SUM(status = 'planning')        AS planning
            FROM projects
            WHERE published = 1
        ")->fetch();

        // Featured projects
        $featured = $db->query("
            SELECT p.*, c.name AS client_name, s.name AS site_name
            FROM projects p
            LEFT JOIN clients c ON c.id = p.client_id
            LEFT JOIN sites   s ON s.id = p.site_id
            WHERE p.published = 1 AND p.featured = 1
            ORDER BY p.created_at DESC
            LIMIT 6
        ")->fetchAll();

        // All published projects
        $projects = $db->query("
            SELECT p.*, c.name AS client_name, s.name AS site_name,
                s.city AS site_city, s.country AS site_country
            FROM projects p
            LEFT JOIN clients c ON c.id = p.client_id
            LEFT JOIN sites   s ON s.id = p.site_id
            WHERE p.published = 1
            ORDER BY p.created_at DESC
        ")->fetchAll();

        // Project types for filter
        $types = $db->query("
            SELECT DISTINCT status FROM projects
            WHERE published = 1
            ORDER BY status ASC
        ")->fetchAll(PDO::FETCH_COLUMN);

        $settings = $this->getSettings();
        $title    = 'Our Portfolio';
        $this->view('portfolio/index', compact(
            'stats', 'featured', 'projects', 'types', 'settings', 'title'
        ));
    }

    public function show($id) {
        $db   = getDB();
        $stmt = $db->prepare("
            SELECT p.*, c.name AS client_name, c.company AS client_company,
                s.name AS site_name, s.address AS site_address,
                s.city AS site_city, s.country AS site_country,
                u.name AS created_by_name
            FROM projects p
            LEFT JOIN clients c ON c.id = p.client_id
            LEFT JOIN sites   s ON s.id = p.site_id
            LEFT JOIN users   u ON u.id = p.created_by
            WHERE p.id = ? AND p.published = 1
            LIMIT 1
        ");
        $stmt->execute([$id]);
        $project = $stmt->fetch();

        if (!$project) {
            redirect('portfolio');
            return;
        }

        // Tasks summary
        $taskStats = $db->prepare("
            SELECT
                COUNT(*)            AS total,
                SUM(status='done')  AS done
            FROM tasks WHERE project_id = ?
        ");
        $taskStats->execute([$id]);
        $taskStats = $taskStats->fetch();

        // Similar projects
        $similar = $db->prepare("
            SELECT p.*, s.city AS site_city
            FROM projects p
            LEFT JOIN sites s ON s.id = p.site_id
            WHERE p.published = 1 AND p.id != ?
            ORDER BY RAND() LIMIT 3
        ");
        $similar->execute([$id]);
        $similar = $similar->fetchAll();

        $settings = $this->getSettings();
        $title    = $project['name'];
        $this->view('portfolio/show', compact(
            'project', 'taskStats', 'similar', 'settings', 'title'
        ));
    }

    public function enquiry() {
        verifyCsrf();

        $projectId = $_POST['project_id'] ?? null;
        $name      = sanitize($_POST['name']    ?? '');
        $email     = sanitize($_POST['email']   ?? '');
        $phone     = sanitize($_POST['phone']   ?? '');
        $message   = sanitize($_POST['message'] ?? '');

        if (empty($name) || empty($email)) {
            flash('error', 'Please fill in your name and email.');
            redirect('portfolio/' . $projectId);
            return;
        }

        $db = getDB();

        // Get project name
        $stmt = $db->prepare("SELECT name FROM projects WHERE id = ? LIMIT 1");
        $stmt->execute([$projectId]);
        $project = $stmt->fetch();
        $projectName = $project['name'] ?? 'a project';

        // Notify admins in-app
        $admins = $db->query(
            "SELECT id FROM users WHERE role IN ('admin','superadmin') AND is_active = 1"
        )->fetchAll();

        foreach ($admins as $admin) {
            notify(
                $admin['id'],
                'New portfolio enquiry',
                $name . ' enquired about: ' . $projectName,
                'info',
                'dashboard'
            );
        }

        // Send email to admins
        sendMailToAdmins(
            'New portfolio enquiry — ' . $projectName,
            '<h2 style="color:#111827">New project enquiry</h2>
             <p>Someone enquired about a project from your portfolio.</p>
             <table style="width:100%; border-collapse:collapse; margin:16px 0">
               <tr style="border-bottom:1px solid #E5E7EB">
                 <td style="padding:8px 0; color:#6B7280; font-size:14px; width:120px">Name</td>
                 <td style="padding:8px 0; font-weight:500; font-size:14px">' . htmlspecialchars($name) . '</td>
               </tr>
               <tr style="border-bottom:1px solid #E5E7EB">
                 <td style="padding:8px 0; color:#6B7280; font-size:14px">Email</td>
                 <td style="padding:8px 0; font-size:14px">' . htmlspecialchars($email) . '</td>
               </tr>
               <tr style="border-bottom:1px solid #E5E7EB">
                 <td style="padding:8px 0; color:#6B7280; font-size:14px">Phone</td>
                 <td style="padding:8px 0; font-size:14px">' . htmlspecialchars($phone ?: '—') . '</td>
               </tr>
               <tr style="border-bottom:1px solid #E5E7EB">
                 <td style="padding:8px 0; color:#6B7280; font-size:14px">Project</td>
                 <td style="padding:8px 0; font-weight:500; font-size:14px">' . htmlspecialchars($projectName) . '</td>
               </tr>
               <tr>
                 <td style="padding:8px 0; color:#6B7280; font-size:14px">Message</td>
                 <td style="padding:8px 0; font-size:14px">' . nl2br(htmlspecialchars($message)) . '</td>
               </tr>
             </table>
             <a href="' . APP_URL . '/dashboard" style="background:#4F46E5; color:#fff;
                padding:10px 20px; border-radius:8px; text-decoration:none;
                font-size:14px; font-weight:500; display:inline-block">
                View dashboard →
             </a>'
        );

        flash('success', 'Thank you! We will get back to you shortly.');
        redirect('portfolio/' . $projectId);
    }

    private function getSettings(): array {
        $db   = getDB();
        $rows = $db->query("SELECT key_name, value FROM settings")->fetchAll();
        $s    = [];
        foreach ($rows as $row) {
            $s[$row['key_name']] = $row['value'];
        }
        return $s;
    }
}