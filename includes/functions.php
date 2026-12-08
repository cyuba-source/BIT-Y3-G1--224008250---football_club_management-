<?php
declare(strict_types=1);

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function current_user_id(): ?int {
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $item = $_SESSION['flash'];
        echo '<div class="alert ' . e($item['type']) . '">' . e($item['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}


/**
 * Upload a player/team image safely.
 * Returns the stored filename, or null when no file was selected.
 * Throws RuntimeException when an uploaded file is invalid or cannot be saved.
 */
function upload_club_image(string $field, string $folder): ?string {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The image upload failed. Please try again.');
    }

    if (!is_uploaded_file($_FILES[$field]['tmp_name'])) {
        throw new RuntimeException('Invalid uploaded image.');
    }

    if ($_FILES[$field]['size'] > 3 * 1024 * 1024) {
        throw new RuntimeException('Image must be 3 MB or smaller.');
    }

    $imageInfo = @getimagesize($_FILES[$field]['tmp_name']);
    if ($imageInfo === false) {
        throw new RuntimeException('Please select a valid image file.');
    }

    $mime = $imageInfo['mime'] ?? '';
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($extensions[$mime])) {
        throw new RuntimeException('Only JPG, PNG, and WEBP images are allowed.');
    }

    $relativeDir = 'assets/images/' . trim($folder, '/') . '/';
    $absoluteDir = dirname(__DIR__) . '/' . $relativeDir;

    if (!is_dir($absoluteDir) && !mkdir($absoluteDir, 0755, true) && !is_dir($absoluteDir)) {
        throw new RuntimeException('Could not create the image folder.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $absoluteDir . $filename)) {
        throw new RuntimeException('Could not save the uploaded image.');
    }

    return $filename;
}

/** Remove an old uploaded image, but never remove the default image. */
function delete_club_image(?string $filename, string $folder): void {
    if (!$filename || str_starts_with($filename, 'default')) {
        return;
    }

    $safeName = basename($filename);
    $path = dirname(__DIR__) . '/assets/images/' . trim($folder, '/') . '/' . $safeName;
    if (is_file($path)) {
        @unlink($path);
    }
}
