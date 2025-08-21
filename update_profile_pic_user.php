<?php
session_start();
include('include/config.php');

$response = ['success' => false, 'message' => ''];

try {
    // Check if file was uploaded
    if (!isset($_FILES['profile_pic'])) {
        throw new Exception('No file uploaded');
    }

    $file = $_FILES['profile_pic'];
    $oldImage = isset($_POST['old_profile_image']) ? $_POST['old_profile_image'] : '';

    // Check for errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File upload error: ' . $file['error']);
    }

    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Only JPG, PNG, and GIF files are allowed');
    }

    // Validate file size (max 2MB)
    if ($file['size'] > 2097152) {
        throw new Exception('File size exceeds 2MB limit');
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'profile_' . $_SESSION['id'] . '_' . time() . '.' . $extension;
    $uploadPath = 'profile/' . $filename;

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        throw new Exception('Failed to move uploaded file');
    }

    // Delete old image if it exists
    if ($oldImage && file_exists('profile/' . $oldImage) && $oldImage != $filename) {
        unlink('profile/' . $oldImage);
    }

    // Update database
    $updateQuery = "UPDATE users SET profile_pic = ? WHERE id = ?";
    $stmt = mysqli_prepare($con, $updateQuery);
    mysqli_stmt_bind_param($stmt, "si", $filename, $_SESSION['id']);
    
    if (!mysqli_stmt_execute($stmt)) {
        unlink($uploadPath); // Delete the uploaded file if DB update fails
        throw new Exception('Database update failed');
    }

    $response = [
        'success' => true,
        'message' => 'Profile picture updated successfully',
        'fileName' => $filename,
        'filePath' => 'profile/' . $filename
    ];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

header('Content-Type: application/json');
echo json_encode($response);
?>