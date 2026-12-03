<?php

class PropertyController extends Controller {

    private Property $property;
    private Agent    $agent;

    public function __construct() {
        $this->property = new Property();
        $this->agent    = new Agent();
    }

    public function index() {
        $this->requireAuth();
        $properties = $this->property->allWithAgent();
        $stats      = $this->property->getStats();
        $title      = 'Properties';
        $this->view('properties/index', compact('properties', 'stats', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $agents = $this->agent->all('name', 'ASC');
        $title  = 'New Property';
        $this->view('properties/create', compact('agents', 'title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        // Handle image uploads
        $images = $this->uploadImages();

        $data = [
            'title'        => $this->post('title'),
            'description'  => $this->post('description')  ?: null,
            'type'         => $this->post('type', 'house'),
            'status'       => $this->post('status', 'available'),
            'listing_type' => $this->post('listing_type', 'sale'),
            'price'        => $this->post('price')        ?: null,
            'bedrooms'     => $this->post('bedrooms')     ?: null,
            'bathrooms'    => $this->post('bathrooms')    ?: null,
            'area_sqm'     => $this->post('area_sqm')    ?: null,
            'address'      => $this->post('address')      ?: null,
            'city'         => $this->post('city')         ?: null,
            'country'      => $this->post('country')      ?: null,
            'agent_id'     => $this->post('agent_id')     ?: null,
            'features'     => $this->post('features')     ?: null,
            'published'    => isset($_POST['published'])  ? 1 : 0,
            'images'       => !empty($images) ? json_encode($images) : null,
            'created_by'   => Auth::id(),
        ];

        if (empty($data['title'])) {
            flash('error', 'Property title is required.');
            redirect('properties/create');
            return;
        }

        $id = $this->property->create($data);

        notify(Auth::id(), 'Property listed',
            'New property listed: '.$data['title'],
            'success', 'properties/'.$id);

        // same notification start
        sendMailToAdmins(
            'New property listed — ' . $data['title'],
            '<h2 style="color:#111827">New property listing</h2>
            <p><strong>' . htmlspecialchars($data['title']) . '</strong></p>
            <p style="color:#6B7280">Price: ' . ($data['price'] ? '$' . number_format($data['price']) : 'POA') . '</p>
            <a href="' . APP_URL . '/properties/' . $id . '" style="background:#4F46E5; color:#fff;
                padding:10px 20px; border-radius:8px; text-decoration:none;
                font-size:14px; display:inline-block; margin-top:10px">
                View listing →
            </a>'
        );
        // notifiaction end

        flash('success', 'Property listed successfully.');
        redirect('properties/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $property = $this->property->findWithAgent($id);
        if (!$property) { redirect('properties'); return; }
        $viewings = $this->property->getViewings($id);
        $title    = $property['title'];
        $this->view('properties/show', compact('property', 'viewings', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $property = $this->property->find($id);
        if (!$property) { redirect('properties'); return; }
        $agents   = $this->agent->all('name', 'ASC');
        $title    = 'Edit Property';
        $this->view('properties/edit', compact('property', 'agents', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $property = $this->property->find($id);
        if (!$property) { redirect('properties'); return; }

        // Existing images
        $existingImages = $property['images']
            ? json_decode($property['images'], true) : [];

        // Handle deleted images
        $deleteImages = $_POST['delete_images'] ?? [];
        if (!empty($deleteImages)) {
            foreach ($deleteImages as $img) {
                $path = PUB_PATH . '/uploads/properties/' . $img;
                if (file_exists($path)) unlink($path);
            }
            $existingImages = array_values(
                array_filter($existingImages, fn($i) => !in_array($i, $deleteImages))
            );
        }

        // Upload new images
        $newImages = $this->uploadImages();
        $allImages = array_merge($existingImages, $newImages);

        // Max 10
        $allImages = array_slice($allImages, 0, 10);

        $data = [
            'title'        => $this->post('title')        ?: $property['title'],
            'description'  => $this->post('description')  ?: null,
            'type'         => $this->post('type')         ?: $property['type'],
            'status'       => $this->post('status')       ?: $property['status'],
            'listing_type' => $this->post('listing_type') ?: $property['listing_type'],
            'price'        => $this->post('price')        ?: null,
            'bedrooms'     => $this->post('bedrooms')     ?: null,
            'bathrooms'    => $this->post('bathrooms')    ?: null,
            'area_sqm'     => $this->post('area_sqm')    ?: null,
            'address'      => $this->post('address')      ?: null,
            'city'         => $this->post('city')         ?: null,
            'country'      => $this->post('country')      ?: null,
            'agent_id'     => $this->post('agent_id')     ?: null,
            'features'     => $this->post('features')     ?: null,
            'published'    => isset($_POST['published'])  ? 1 : 0,
            'images'       => !empty($allImages) ? json_encode($allImages) : null,
        ];

        $this->property->update($id, $data);
        flash('success', 'Property updated successfully.');
        redirect('properties/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();

        // Delete images
        $property = $this->property->find($id);
        if ($property && $property['images']) {
            $imgs = json_decode($property['images'], true);
            foreach ($imgs as $img) {
                $path = PUB_PATH . '/uploads/properties/' . $img;
                if (file_exists($path)) unlink($path);
            }
        }

        $this->property->delete($id);
        flash('success', 'Property removed.');
        redirect('properties');
    }

    private function uploadImages(): array {
        $uploaded = [];

        if (empty($_FILES['images']['name'][0])) return $uploaded;

        $uploadDir = PUB_PATH . '/uploads/properties/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowed    = ['image/jpeg','image/png','image/webp','image/gif'];
        $extensions = ['jpg','jpeg','png','webp','gif'];
        $maxSize    = 5 * 1024 * 1024; // 5MB per image
        $maxImages  = 10;

        $files = $_FILES['images'];
        $count = min(count($files['name']), $maxImages);

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
            if ($files['size'][$i] > $maxSize) continue;

            $ext  = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            $mime = mime_content_type($files['tmp_name'][$i]);

            if (!in_array($ext, $extensions)) continue;
            if (!in_array($mime, $allowed))   continue;

            $filename = bin2hex(random_bytes(12)) . '.' . $ext;
            $dest     = $uploadDir . $filename;

            if (move_uploaded_file($files['tmp_name'][$i], $dest)) {
                $uploaded[] = $filename;
            }
        }

        return $uploaded;
    }
}