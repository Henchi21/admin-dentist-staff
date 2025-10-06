<?php
session_start();
require_once 'db_connect.php';

// --- Security Check ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Content-Type: application/json');
    http_response_code(403); // Forbidden
    echo json_encode(['status' => 'error', 'message' => 'Access denied.']);
    exit;
}

// --- Configuration ---
define('UPLOADS_DIR', 'uploads/');

// --- Main Router ---
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_files':
        get_files($conn);
        break;
    case 'upload_files':
        upload_files($conn);
        break;
    case 'delete_file':
        delete_file($conn);
        break;
    case 'create_group':
        create_group($conn);
        break;
    default:
        send_response(['status' => 'error', 'message' => 'Invalid action.']);
}

$conn->close();

// --- Functions ---

function get_files($conn) {
    $searchTerm = $_GET['search'] ?? '';
    $files = [];
    $sql = "SELECT id, file_name, file_type, file_size, category, group_name, upload_date, file_path FROM documents";
    
    if (!empty($searchTerm)) {
        $sql .= " WHERE file_name LIKE ?";
        $stmt = $conn->prepare($sql);
        $likeTerm = "%" . $searchTerm . "%";
        $stmt->bind_param("s", $likeTerm);
    } else {
        $sql .= " ORDER BY upload_date DESC";
        $stmt = $conn->prepare($sql);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $files[] = [
            'id' => $row['id'],
            'name' => htmlspecialchars($row['file_name']),
            'type' => $row['file_type'],
            'size' => format_file_size($row['file_size']),
            'date' => date("M d, Y", strtotime($row['upload_date'])),
            'category' => $row['category'],
            'group' => $row['group_name'] ? htmlspecialchars($row['group_name']) : null,
            'preview' => $row['file_type'] === 'image',
            'url' => $row['file_path'], // Direct path for opening/downloading
            'previewUrl' => $row['file_type'] === 'image' ? $row['file_path'] : null
        ];
    }
    send_response($files);
}

function upload_files($conn) {
    if (empty($_FILES['files'])) {
        send_response(['status' => 'error', 'message' => 'No files were uploaded.'], 400);
        return;
    }

    $uploadedFiles = [];
    foreach ($_FILES['files']['tmp_name'] as $key => $tmp_name) {
        if ($_FILES['files']['error'][$key] !== UPLOAD_ERR_OK) continue;

        $original_name = $_FILES['files']['name'][$key];
        $file_size = $_FILES['files']['size'][$key];
        
        // Sanitize filename and create a unique stored name
        $safe_name = preg_replace('/[^A-Za-z0-9.\-_]/', '', basename($original_name));
        $stored_name = uniqid() . '_' . $safe_name;
        $file_path = UPLOADS_DIR . $stored_name;

        if (move_uploaded_file($tmp_name, $file_path)) {
            $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
            $file_type = get_file_type($file_ext, $_FILES['files']['type'][$key]);
            $category = get_file_category($file_type, $original_name);

            $stmt = $conn->prepare("INSERT INTO documents (file_name, stored_name, file_path, file_type, file_size, category) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssis", $original_name, $stored_name, $file_path, $file_type, $file_size, $category);
            
            if ($stmt->execute()) {
                $uploadedFiles[] = ['name' => $original_name, 'status' => 'success'];
            } else {
                unlink($file_path); // Clean up if DB insert fails
                $uploadedFiles[] = ['name' => $original_name, 'status' => 'error', 'message' => 'Database insert failed.'];
            }
        } else {
            $uploadedFiles[] = ['name' => $original_name, 'status' => 'error', 'message' => 'Failed to move uploaded file.'];
        }
    }
    send_response(['status' => 'success', 'uploaded' => $uploadedFiles]);
}

function delete_file($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id'] ?? 0);

    if ($id <= 0) {
        send_response(['status' => 'error', 'message' => 'Invalid file ID.'], 400);
        return;
    }

    // First, get the file path to delete the physical file
    $stmt = $conn->prepare("SELECT file_path FROM documents WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        // Delete the physical file if it exists
        if (file_exists($row['file_path'])) {
            unlink($row['file_path']);
        }
        
        // Then, delete the database record
        $delete_stmt = $conn->prepare("DELETE FROM documents WHERE id = ?");
        $delete_stmt->bind_param("i", $id);
        if ($delete_stmt->execute()) {
            send_response(['status' => 'success', 'message' => 'File deleted successfully.']);
        } else {
            send_response(['status' => 'error', 'message' => 'Failed to delete database record.'], 500);
        }
    } else {
        send_response(['status' => 'error', 'message' => 'File not found.'], 404);
    }
}

function create_group($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $groupName = trim($data['groupName'] ?? '');
    $fileIds = $data['fileIds'] ?? [];

    if (empty($groupName) || empty($fileIds) || !is_array($fileIds)) {
        send_response(['status' => 'error', 'message' => 'Invalid data provided.'], 400);
        return;
    }

    // Sanitize file IDs to ensure they are integers
    $fileIds = array_map('intval', $fileIds);
    $placeholders = implode(',', array_fill(0, count($fileIds), '?'));
    
    $sql = "UPDATE documents SET group_name = ? WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    
    // Bind parameters dynamically
    $types = 's' . str_repeat('i', count($fileIds));
    $params = array_merge([$groupName], $fileIds);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        send_response(['status' => 'success', 'message' => 'Group created successfully.']);
    } else {
        send_response(['status' => 'error', 'message' => 'Failed to create group.'], 500);
    }
}


// --- Helper Functions ---

function send_response($data, $http_code = 200) {
    header('Content-Type: application/json');
    http_response_code($http_code);
    echo json_encode($data);
}

function format_file_size($bytes) {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 1) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 1) . ' KB';
    } elseif ($bytes > 1) {
        return $bytes . ' bytes';
    } elseif ($bytes == 1) {
        return '1 byte';
    } else {
        return '0 bytes';
    }
}

function get_file_type($ext, $mime_type) {
    if (strpos($mime_type, 'image/') === 0) return 'image';
    switch ($ext) {
        case 'pdf': return 'pdf';
        case 'doc':
        case 'docx': return 'word';
        case 'xls':
        case 'xlsx': return 'excel';
        default: return 'other';
    }
}

function get_file_category($file_type, $file_name) {
    if ($file_type === 'image') return 'images';
    if (stripos($file_name, 'consent') !== false || stripos($file_name, 'form') !== false) return 'consentForms';
    if (in_array($file_type, ['pdf', 'word', 'excel'])) return 'documents';
    return 'others';
}

?>