<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'read':
        handleRead($mysqli);
        break;
    case 'create':
        handleCreate($mysqli, $uploadDir);
        break;
    case 'update':
        handleUpdate($mysqli, $uploadDir);
        break;
    case 'delete':
        handleDelete($mysqli, $uploadDir);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action endpoint.']);
        break;
}

/**
 * FETCH ALL RECORDS
 */
function handleRead($mysqli) {
    $sql = "SELECT id, title, subject_name, semester, material_type, uploaded_by, file_path FROM materials ORDER BY id DESC";
    $result = $mysqli->query($sql);

    if ($result) {
        $materials = [];
        while ($row = $result->fetch_assoc()) {
            $materials[] = $row;
        }
        echo json_encode(['success' => true, 'data' => $materials]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database query failed.']);
    }
}

/**
 * CREATE NEW RECORD & FILE UPLOAD
 */
function handleCreate($mysqli, $uploadDir) {
    $title = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    $materialType = trim($_POST['material_type'] ?? '');
    $uploadedBy = trim($_POST['uploaded_by'] ?? '');

    // Server-side validation
    if (empty($title) || empty($subject) || empty($semester) || empty($materialType) || empty($uploadedBy)) {
        echo json_encode(['success' => false, 'message' => 'All text fields are required.']);
        return;
    }

    if (!isset($_FILES['file_upload']) || $_FILES['file_upload']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'A valid PDF file is required.']);
        return;
    }

    $file = $_FILES['file_upload'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $mimeType = mime_content_type($file['tmp_name']);

    if ($fileExt !== 'pdf' || $mimeType !== 'application/pdf') {
        echo json_encode(['success' => false, 'message' => 'Only PDF files are allowed.']);
        return;
    }

    // Unique filename generation (timestamp + sanitized slug)
    $cleanSlug = preg_replace('/[^a-zA-Z0-9]/', '_', strtolower($title));
    $uniqueFileName = time() . '_' . $cleanSlug . '.pdf';
    $targetPath = $uploadDir . $uniqueFileName;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        $stmt = $mysqli->prepare("INSERT INTO materials (title, subject_name, semester, material_type, uploaded_by, file_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisss", $title, $subject, $semester, $materialType, $uploadedBy, $uniqueFileName);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Material uploaded successfully.']);
        } else {
            unlink($targetPath); // Cleanup on failed DB insert
            echo json_encode(['success' => false, 'message' => 'Database error during insertion.']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save file on server.']);
    }
}

/**
 * UPDATE EXISTING RECORD
 */
function handleUpdate($mysqli, $uploadDir) {
    $id = intval($_POST['edit_id'] ?? 0);
    $title = trim($_POST['edit_title'] ?? '');
    $subject = trim($_POST['edit_subject'] ?? '');
    $semester = trim($_POST['edit_semester'] ?? '');
    $materialType = trim($_POST['edit_material_type'] ?? '');
    $uploadedBy = trim($_POST['edit_uploaded_by'] ?? '');

    if ($id <= 0 || empty($title) || empty($subject) || empty($semester) || empty($materialType) || empty($uploadedBy)) {
        echo json_encode(['success' => false, 'message' => 'Invalid inputs provided.']);
        return;
    }

    // Fetch existing record
    $stmt = $mysqli->prepare("SELECT file_path FROM materials WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $existing = $res->fetch_assoc();
    $stmt->close();

    if (!$existing) {
        echo json_encode(['success' => false, 'message' => 'Record not found.']);
        return;
    }

    $uniqueFileName = $existing['file_path'];

    // Process new file upload if provided
    if (isset($_FILES['edit_file_upload']) && $_FILES['edit_file_upload']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['edit_file_upload'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mimeType = mime_content_type($file['tmp_name']);

        if ($fileExt !== 'pdf' || $mimeType !== 'application/pdf') {
            echo json_encode(['success' => false, 'message' => 'Updated file must be a PDF.']);
            return;
        }

        $cleanSlug = preg_replace('/[^a-zA-Z0-9]/', '_', strtolower($title));
        $newFileName = time() . '_' . $cleanSlug . '.pdf';
        $targetPath = $uploadDir . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            // Delete old file
            if (file_exists($uploadDir . $existing['file_path'])) {
                unlink($uploadDir . $existing['file_path']);
            }
            $uniqueFileName = $newFileName;
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save updated file.']);
            return;
        }
    }

    $stmt = $mysqli->prepare("UPDATE materials SET title = ?, subject_name = ?, semester = ?, material_type = ?, uploaded_by = ?, file_path = ? WHERE id = ?");
    $stmt->bind_param("ssisssi", $title, $subject, $semester, $materialType, $uploadedBy, $uniqueFileName, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Material updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update record in database.']);
    }
    $stmt->close();
}

/**
 * DELETE RECORD & PHYSICAL FILE
 */
function handleDelete($mysqli, $uploadDir) {
    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID specified.']);
        return;
    }

    // Get file name before deleting
    $stmt = $mysqli->prepare("SELECT file_path FROM materials WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();

    if ($row) {
        // Delete record from DB
        $delStmt = $mysqli->prepare("DELETE FROM materials WHERE id = ?");
        $delStmt->bind_param("i", $id);

        if ($delStmt->execute()) {
            // Remove file from server storage
            $filePath = $uploadDir . $row['file_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            echo json_encode(['success' => true, 'message' => 'Material deleted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete record from database.']);
        }
        $delStmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Record not found.']);
    }
}