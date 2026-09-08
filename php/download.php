<?php
require_once __DIR__ . '/db.php';

$file = $_GET['file'] ?? '';

if (empty($file)) {
    die("File not specified.");
}

// Sanitize filename against directory traversal
$fileName = basename($file);
$filePath = __DIR__ . '/../uploads/' . $fileName;

if (file_exists($filePath)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="' . $fileName . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    exit;
} else {
    die("File not found on server.");
}