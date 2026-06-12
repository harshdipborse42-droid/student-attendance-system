<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['photo'])) {
    $target_dir = "images/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
    $new_filename = $_SESSION['user'] . "_" . time() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
        // Update database with new photo path
        $stmt = $pdo->prepare("UPDATE users SET photo = ? WHERE username = ?");
        $stmt->execute([$new_filename, $_SESSION['user']]);
        
        $_SESSION['photo'] = $new_filename;
        header('Location: ' . $_SESSION['role'] . '/dashboard.php?upload=success');
    } else {
        header('Location: ' . $_SESSION['role'] . '/dashboard.php?upload=error');
    }
}
?>
