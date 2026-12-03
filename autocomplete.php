<?php
include 'db.php';
header('Content-Type: application/json');

$q = $_GET['q'] ?? '';
if (strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

$stmt = $mysqli->prepare("SELECT DISTINCT title FROM books WHERE title LIKE ? ORDER BY title LIMIT 10");
$search_term = "%" . $q . "%";
$stmt->bind_param("s", $search_term);
$stmt->execute();
$result = $stmt->get_result();
$titles = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($titles);
?>
