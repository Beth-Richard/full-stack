<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: list-books.php");
    exit;
}

// Delete the book
$stmt = $mysqli->prepare("DELETE FROM books WHERE book_id = ?");
$stmt->bind_param("i", $_GET['id']);

if ($stmt->execute()) {
    header("Location: list-books.php?deleted=1");
    exit;
} else {
    die("❌ Delete failed: " . $mysqli->error);
}
?>
