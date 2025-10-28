<?php
function optimizeUpload($file) {
    // Add file size limit
    $maxFileSize = 10 * 1024 * 1024; // 10MB
    if ($file['size'] > $maxFileSize) {
        throw new Exception('File size exceeds limit');
    }

    // Add file type validation
    $allowedTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExt, $allowedTypes)) {
        throw new Exception('Invalid file type');
    }

    // Generate unique filename
    $newFileName = uniqid() . '.' . $fileExt;
    return $newFileName;
}