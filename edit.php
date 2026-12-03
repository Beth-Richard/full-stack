<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: list-books.php");
    exit;
}

// Load existing book
$stmt = $mysqli->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book) {
    echo "<div class='alert alert-danger'>Book not found</div><a href='list-books.php' class='btn btn-secondary'>Go back</a>";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $mysqli->prepare("UPDATE books SET title=?, author=?, genre=?, publication_year=?, description=?, price=? WHERE book_id=?");
    $stmt->bind_param("sssisdi",
        $_POST['title'],
        $_POST['author'],
        $_POST['genre'],
        $_POST['year'],
        $_POST['description'],
        $_POST['price'],
        $_GET['id']
    );
    
    if ($stmt->execute()) {
        header("Location: view.php?id=" . $_GET['id'] . "&updated=1");
        exit;
    } else {
        $error = "❌ Error: " . $mysqli->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit: <?= htmlspecialchars($book['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h1>✏️ Edit Book</h1>
    <a href="view.php?id=<?= $book['book_id'] ?>" class="btn btn-secondary mb-3">← Cancel & View</a>

    <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="edit.php?id=<?= $book['book_id'] ?>" method="POST" class="col-md-6">
        <div class="mb-3">
            <label class="form-label">Title *</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($book['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Author *</label>
            <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($book['author']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Genre *</label>
            <input type="text" name="genre" class="form-control" value="<?= htmlspecialchars($book['genre']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Publication Year *</label>
            <input type="number" name="year" class="form-control" value="<?= $book['publication_year'] ?>" min="1000" max="<?= date('Y') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($book['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Price (£) *</label>
            <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?= $book['price'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Book</button>
    </form>
</body>
</html>
