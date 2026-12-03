<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: list-books.php");
    exit;
}

$stmt = $mysqli->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if (!$book) {
    echo "<div class='alert alert-danger'>Book not found</div><a href='list-books.php' class='btn btn-secondary'>Go back</a>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($book['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <a href="list-books.php" class="btn btn-secondary mb-3">← Back to Library</a>
    
    <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">✅ Book updated successfully!</div>
    <?php endif; ?>

    <div class="card" style="max-width: 600px;">
        <div class="card-body">
            <h2 class="card-title"><?= htmlspecialchars($book['title']) ?></h2>
            <h6 class="card-subtitle mb-2 text-muted">by <?= htmlspecialchars($book['author']) ?></h6>
            <p><strong>Genre:</strong> <?= htmlspecialchars($book['genre']) ?><br>
            <strong>Published:</strong> <?= htmlspecialchars($book['publication_year']) ?><br>
            <strong>Price:</strong> £<?= number_format($book['price'], 2) ?></p>
            <hr>
            <h5>Description</h5>
            <p class="card-text"><?= nl2br(htmlspecialchars($book['description'])) ?></p>
            <hr>
            <a href="edit.php?id=<?= $book['book_id'] ?>" class="btn btn-warning">✏️ Edit</a>
            <a href="delete.php?id=<?= $book['book_id'] ?>" class="btn btn-danger"
               onclick="return confirm('⚠️ Delete this book? This cannot be undone!')">🗑️ Delete</a>
        </div>
    </div>
</body>
</html>
