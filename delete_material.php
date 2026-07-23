<?php
session_start();
include 'db.php';

// Ensure user is logged in and is faculty
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'faculty') {
    echo "<script>alert('Unauthorized access! Please login as faculty.'); window.location='index.php';</script>";
    exit;
}

// Check if 'id' is passed in URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Step 1: Get the file name from DB before deleting
    $getFile = $conn->prepare("SELECT file_path FROM materials WHERE id=?");
    $getFile->bind_param("i", $id);
    $getFile->execute();
    $result = $getFile->get_result();

    if ($result->num_rows > 0) {
        $file = $result->fetch_assoc();
        $fileName = "uploads/" . basename($file['file_path']); // safer path

        // Step 2: Delete record from DB
        $stmt = $conn->prepare("DELETE FROM materials WHERE id=?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            // Step 3: Delete actual file from folder
            if (file_exists($fileName)) {
                unlink($fileName);
            }
            echo "<script>alert('✅ Material deleted successfully!'); window.location='view_materials.php';</script>";
        } else {
            echo "<script>alert('❌ Database error while deleting!'); window.location='view_materials.php';</script>";
        }
    } else {
        echo "<script>alert('❌ Material not found!'); window.location='view_materials.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request!'); window.location='view_materials.php';</script>";
}
?>
