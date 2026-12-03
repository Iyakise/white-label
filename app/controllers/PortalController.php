<?php

class PortalController extends Controller {

    public function index() {
        $db = getDB();

        $featured = $db->query("
            SELECT p.*, a.name AS agent_name
            FROM re_properties p
            LEFT JOIN re_agents a ON a.id = p.agent_id
            WHERE p.published = 1 AND p.status = 'available'
            ORDER BY p.created_at DESC
            LIMIT 6
        ")->fetchAll();

        $stats = $db->query("
            SELECT
                COUNT(*)                     AS total,
                SUM(listing_type = 'sale')   AS for_sale,
                SUM(listing_type = 'rent')   AS for_rent,
                SUM(status = 'sold')         AS sold
            FROM re_properties
            WHERE published = 1
        ")->fetch();

        $cities = $db->query("
            SELECT city, COUNT(*) AS count
            FROM re_properties
            WHERE published = 1 AND city IS NOT NULL AND city != ''
            GROUP BY city
            ORDER BY count DESC
            LIMIT 8
        ")->fetchAll();

        $title = 'Property Listings';
        $this->view('portal/index', compact('featured', 'stats', 'cities', 'title'));
    }

    public function properties() {
        $db = getDB();

        $type         = $_GET['type']         ?? '';
        $listingType  = $_GET['listing_type'] ?? '';
        $city         = $_GET['city']         ?? '';
        $minPrice     = $_GET['min_price']    ?? '';
        $maxPrice     = $_GET['max_price']    ?? '';
        $bedrooms     = $_GET['bedrooms']     ?? '';
        $search       = $_GET['search']       ?? '';
        $page         = max(1, (int)($_GET['page'] ?? 1));
        $per          = 12;
        $offset       = ($page - 1) * $per;

        $where  = ['p.published = 1'];
        $params = [];

        if ($type)        { $where[] = 'p.type = ?';         $params[] = $type; }
        if ($listingType) { $where[] = 'p.listing_type = ?'; $params[] = $listingType; }
        if ($city)        { $where[] = 'p.city = ?';         $params[] = $city; }
        if ($bedrooms)    { $where[] = 'p.bedrooms >= ?';    $params[] = $bedrooms; }
        if ($minPrice)    { $where[] = 'p.price >= ?';       $params[] = $minPrice; }
        if ($maxPrice)    { $where[] = 'p.price <= ?';       $params[] = $maxPrice; }
        if ($search)      {
            $where[]  = '(p.title LIKE ? OR p.address LIKE ? OR p.city LIKE ? OR p.description LIKE ?)';
            $s        = "%$search%";
            $params   = array_merge($params, [$s, $s, $s, $s]);
        }

        $whereClause = 'WHERE ' . implode(' AND ', $where);

        $countStmt = $db->prepare(
            "SELECT COUNT(*) FROM re_properties p $whereClause"
        );
        $countStmt->execute($params);
        $total    = (int) $countStmt->fetchColumn();
        $lastPage = (int) ceil($total / $per);

        $stmt = $db->prepare("
            SELECT p.*, a.name AS agent_name
            FROM re_properties p
            LEFT JOIN re_agents a ON a.id = p.agent_id
            $whereClause
            ORDER BY p.created_at DESC
            LIMIT $per OFFSET $offset
        ");
        $stmt->execute($params);
        $properties = $stmt->fetchAll();

        $cities = $db->query("
            SELECT DISTINCT city FROM re_properties
            WHERE published = 1 AND city IS NOT NULL AND city != ''
            ORDER BY city ASC
        ")->fetchAll(PDO::FETCH_COLUMN);

        $title = 'Browse Properties';
        $this->view('portal/properties', compact(
            'properties', 'cities', 'total', 'page', 'lastPage',
            'type', 'listingType', 'city', 'minPrice', 'maxPrice',
            'bedrooms', 'search', 'title'
        ));
    }

    public function property($id) {
        $db   = getDB();
        $stmt = $db->prepare("
            SELECT p.*, a.name AS agent_name, a.phone AS agent_phone,
                   a.email AS agent_email, a.bio AS agent_bio
            FROM re_properties p
            LEFT JOIN re_agents a ON a.id = p.agent_id
            WHERE p.id = ? AND p.published = 1
            LIMIT 1
        ");
        $stmt->execute([$id]);
        $property = $stmt->fetch();

        if (!$property) {
            redirect('portal/properties');
            return;
        }

        // Similar properties
        $similar = $db->prepare("
            SELECT * FROM re_properties
            WHERE published = 1 AND id != ? AND type = ? AND status = 'available'
            ORDER BY RAND() LIMIT 3
        ");
        $similar->execute([$id, $property['type']]);
        $similar = $similar->fetchAll();

        $title = $property['title'];
        $this->view('portal/property', compact('property', 'similar', 'title'));
    }

    public function enquiry() {
    verifyCsrf();

    $propertyId = $_POST['property_id'] ?? null;
    $name       = sanitize($_POST['name']    ?? '');
    $email      = sanitize($_POST['email']   ?? '');
    $phone      = sanitize($_POST['phone']   ?? '');
    $message    = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($email)) {
        flash('error', 'Please fill in your name and email.');
        redirect('portal/properties/' . $propertyId);
        return;
    }

    $db   = getDB();
    $stmt = $db->prepare(
        "INSERT INTO re_enquiries (property_id, name, email, phone, message, created_at)
         VALUES (?, ?, ?, ?, ?, NOW())"
    );
    $stmt->execute([$propertyId, $name, $email, $phone, $message]);

    // Get property title
    $propStmt = $db->prepare("SELECT title FROM re_properties WHERE id = ? LIMIT 1");
    $propStmt->execute([$propertyId]);
    $prop = $propStmt->fetch();

    // Create lead in admin
    $db->prepare(
        "INSERT INTO re_leads (name, email, phone, interest, status, source,
         notes, created_at, updated_at)
         VALUES (?, ?, ?, 'buying', 'new', 'website', ?, NOW(), NOW())"
    )->execute([
        $name, $email, $phone,
        'Portal enquiry about: ' . ($prop['title'] ?? 'a property')
    ]);

    // Notify ALL admins and superadmins
    $admins = $db->query(
        "SELECT id FROM users WHERE role IN ('admin','superadmin') AND is_active = 1"
    )->fetchAll();

    foreach ($admins as $admin) {
        notify(
            $admin['id'],
            'New property enquiry',
            $name . ' enquired about: ' . ($prop['title'] ?? 'a property'),
            'info',
            'enquiries'
        );

        // mail to all admin
        // Send email to all admins
$propTitle = $prop['title'] ?? 'a property';
sendMailToAdmins(
    'New portal enquiry — ' . $propTitle,
    '<h2 style="color:#111827; margin-bottom:8px">New enquiry received</h2>
     <p>A visitor has submitted an enquiry from your property portal.</p>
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
         <td style="padding:8px 0; color:#6B7280; font-size:14px">Property</td>
         <td style="padding:8px 0; font-weight:500; font-size:14px">' . htmlspecialchars($propTitle) . '</td>
       </tr>
       <tr>
         <td style="padding:8px 0; color:#6B7280; font-size:14px">Message</td>
         <td style="padding:8px 0; font-size:14px">' . nl2br(htmlspecialchars($message)) . '</td>
       </tr>
     </table>
     <a href="' . APP_URL . '/enquiries" style="background:#4F46E5; color:#fff;
        padding:10px 20px; border-radius:8px; text-decoration:none;
        font-size:14px; font-weight:500; display:inline-block">
        View enquiry in admin →
     </a>'
);
        // maail to all admin endds here
    }

    flash('success', 'Thank you! Your enquiry has been sent. An agent will contact you shortly.');
    redirect('portal/properties/' . $propertyId);
}

    public function search() {
        redirect('portal/properties?' . http_build_query($_GET));
    }
}