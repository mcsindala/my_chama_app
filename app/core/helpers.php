<?php
// require_once __DIR__ . "/../../../core/bootstrap.php";

function uploadProfilePicture(array $file)
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [
            'success' => false,
            'message' => 'No profile picture uploaded or upload error'
        ];
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        return [
            'success' => false,
            'message' => 'Profile picture too large (Max 2MB)'
        ];
    }

    $allowedExt = ['jpg', 'jpeg', 'png'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExt)) {
        return [
            'success' => false,
            'message' => 'Only JPG, JPEG, PNG allowed'
        ];
    }

    $newName = uniqid('profile_', true) . '.' . $extension;

    $uploadDir = BASE_PATH . '/public/uploads/profile_pictures/';
    $destination = $uploadDir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return [
            'success' => false,
            'message' => 'Failed to upload profile picture'
        ];
    }

    return [
        'success' => true,
        'filename' => $newName
    ];
}
