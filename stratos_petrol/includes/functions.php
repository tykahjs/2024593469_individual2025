<?php
// includes/functions.php
require_once __DIR__ . '/../conn/config.php';

function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.php");
        exit();
    }
}

function require_admin()
{
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
        header("Location: ../index.php");
        exit();
    }
}

function format_myr($amount)
{
    return 'RM ' . number_format($amount, 2);
}

function get_user_data($conn, $user_id)
{
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

/**
 * Get Product Image Path based on Folder Name (Slug)
 * Rules:
 * - Checks assets/images/{slug}/1.jpg
 * - Fallback: assets/images/dashboard/default.jpg
 * - Returns path relative to ROOT (e.g. "assets/images/slug/1.jpg")
 */
function get_product_image($slug)
{
    // Sanitize slug just in case
    $slug = trim($slug);

    // 0. Check if user entered a full filename (has extension like .jpg, .png)
    if (preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $slug)) {
        $direct_path = "assets/images/" . $slug;
        if (file_exists(__DIR__ . "/../" . $direct_path)) {
            return $direct_path;
        }
    }

    // 1. Check Folder Strategy: assets/images/{slug}/1.jpg
    $folder_path = "assets/images/" . $slug . "/1.jpg";
    if (file_exists(__DIR__ . "/../" . $folder_path)) {
        return $folder_path;
    }

    // 2. Check Flat File Strategy: assets/images/{slug}.jpg
    $flat_path = "assets/images/" . $slug . ".jpg";
    if (file_exists(__DIR__ . "/../" . $flat_path)) {
        return $flat_path;
    }

    // 3. Fallback
    return "assets/images/dashboard/default.jpg";
}
?>