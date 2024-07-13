<?php
//prendo la dir images
$upload_dir = './inkspire-html/images/'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(['error' => 'Upload error: ' . $file['error']]);
        exit;
    }

    // path completo
    $target_path = $upload_dir . basename($file['name']);

    // upload del file
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        echo json_encode(['success' => true, 'message' => 'File uploaded successfully.', 'file_path' => $target_path]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to move uploaded file.']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request.']);
}
?>
