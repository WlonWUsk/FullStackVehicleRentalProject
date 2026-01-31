<?php
session_start();
require_once __DIR__ . "/../config/db.php";

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    // Delete using prepared statement
    $stmt = $conn->prepare("DELETE FROM vehicles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    header("Location: index.php?msg=Vehicle deleted successfully!");
} else {
    header("Location: index.php?msg=Invalid vehicle ID");
}

$conn->close();
exit;
?>
