<?php

class Uploader {

    private array $allowed    = [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp',
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'text/plain', 'text/csv',
        'application/zip',
    ];

    private array  $extensions = [
        'jpg','jpeg','png','gif','webp',
        'pdf','doc','docx','xls','xlsx',
        'txt','csv','zip'
    ];

    private int    $maxSize    = 10485760; // 10MB
    private string $uploadDir;

    public function __construct(string $folder = 'misc') {
        $this->uploadDir = PUB_PATH . '/uploads/' . $folder . '/';
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    public function upload(array $file): array {
        // Validate error
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'Upload failed. Please try again.'];
        }

        // Validate size
        if ($file['size'] > $this->maxSize) {
            return ['success' => false, 'error' => 'File is too large. Maximum size is 10MB.'];
        }

        // Validate extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $this->extensions)) {
            return ['success' => false, 'error' => 'File type not allowed.'];
        }

        // Validate mime type
        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, $this->allowed)) {
            return ['success' => false, 'error' => 'File type not permitted.'];
        }

        // Generate safe filename
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        $dest     = $this->uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['success' => false, 'error' => 'Could not save file. Check folder permissions.'];
        }

        return [
            'success'  => true,
            'filename' => $filename,
            'original' => htmlspecialchars($file['name']),
            'mimetype' => $mime,
            'size'     => $file['size'],
        ];
    }

    public static function delete(string $folder, string $filename): void {
        $path = PUB_PATH . '/uploads/' . $folder . '/' . $filename;
        if (file_exists($path)) {
            unlink($path);
        }
    }

    public static function fileIcon(string $mime): string {
        if (str_contains($mime, 'image'))       return 'ti-photo';
        if (str_contains($mime, 'pdf'))         return 'ti-file-type-pdf';
        if (str_contains($mime, 'word'))        return 'ti-file-type-doc';
        if (str_contains($mime, 'excel') ||
            str_contains($mime, 'spreadsheet')) return 'ti-file-type-xls';
        if (str_contains($mime, 'zip'))         return 'ti-file-zip';
        if (str_contains($mime, 'text'))        return 'ti-file-type-txt';
        return 'ti-file';
    }

    public static function formatSize(int $bytes): string {
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 1) . ' KB';
        return $bytes . ' B';
    }
}