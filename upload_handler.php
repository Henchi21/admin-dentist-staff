<?php
// Enable CORS if testing locally (optional)
// header("Access-Control-Allow-Origin: *");

$response = [];

$uploadDir = 'uploads/'; // Make sure this folder exists and is writable

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (!empty($_FILES['files'])) {
    foreach ($_FILES['files']['name'] as $key => $name) {
        $tmpName = $_FILES['files']['tmp_name'][$key];
        $error = $_FILES['files']['error'][$key];

        if ($error === UPLOAD_ERR_OK) {
            $fileName = basename($name);
            $targetFile = $uploadDir . $fileName;

            if (move_uploaded_file($tmpName, $targetFile)) {
                $response[] = [
                    'name' => $fileName,
                    'url' => $targetFile
                ];
            }
        }
    }

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'No files uploaded']);
}
?>
