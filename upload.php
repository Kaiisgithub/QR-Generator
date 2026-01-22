<?php

header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

// 1. CHECK IF FILE EXISTS
if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['error' => 'No file uploaded or upload error']);
    exit;
}

// 2. VALIDATE FILE TYPE
$file = $_FILES['pdf'];
$mime = mime_content_type($file['tmp_name']);

if ($mime !== 'application/pdf') {
    echo json_encode(['error' => 'File must be a PDF']);
    exit;
}

// 3. VALIDATE FILE SIZE (max 10MB)
$maxSize = 10 * 1024 * 1024;
if ($file['size'] > $maxSize) {
    echo json_encode(['error' => 'File too large (max 10MB)']);
    exit;
}

// 4. CREATE UPLOAD DIRECTORY
$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// 5. GENERATE UNIQUE FILENAME
$filename = uniqid('pdf_', true) . '.pdf';
$destination = $uploadDir . $filename;

// 6. MOVE UPLOADED FILE
if (move_uploaded_file($file['tmp_name'], $destination)) {
    // 7. GENERATE PUBLIC URL
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
    $url = $protocol . '://' . $host . $scriptPath . '/uploads/' . $filename;
    
    echo json_encode([
        'success' => true,
        'url' => $url,
        'filename' => $filename
    ]);
} else {
    echo json_encode(['error' => 'Failed to save file']);
}
exit;