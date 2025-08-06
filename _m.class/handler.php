<?php

class HANDLER
{
    function handle_file_upload($file, $allowed_types = ['image/jpeg', 'image/png', 'image/webp'], $max_size = 2 * 1024 * 1024)
    {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK)
        {
            return null; // or handle error
        }

        // Check file size
        if ($file['size'] > $max_size) {
            die("File is too large. Max allowed size is " . ($max_size / 1024 / 1024) . "MB.");
        }

        // Validate MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        if (!in_array($mime, $allowed_types)) {
            die("Invalid file type. Allowed types are JPEG, PNG, WEBP.");
        }

        // Generate unique safe filename
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $safe_filename = bin2hex(random_bytes(8)) . '.' . $ext;

        // Move the file to a secure folder (like /uploads)
        $upload_dir = __DIR__ . '../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $destination = $upload_dir . $safe_filename;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            die("Failed to move uploaded file.");
        }

        // Return relative or absolute path
        return 'uploads/' . $safe_filename;
    }
}
