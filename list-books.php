<?php
include 'db.php';

// Get search parameters
$where = ["1=1"]; // always true by default
$params = [];
$types = "";

if (!empty($_GET['title'])) {
    $where[] = "title LIKE ?";
    $params[] = "%" . $_GET['title'] . "%";
    $types .= "s";
}
if (!empty($_GET['author'])) {
    $where[] = "author LIKE ?";
    $params[] = "%" . $_GET['author'] . "%";
    $types .= "s";
}
if (!empty($_GET['genre'])) {
    $where[] = "genre = ?";
    $params[] = $_GET['genre'];
    $types .= "s";
}
if (!empty($_GET['year'])) {
    $where[] = "publication_year = ?";
    $params[] = $_GET['year'];
    $types .= "i";
}

// Build query safely
$sql = "SELECT * FROM books WHERE " . implode(" AND ", $where) . " ORDER BY title";
$stmt = $mysqli->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$books = $result->fetch_all(MYSQLI_ASSOC);

// Get distinct genres for dropdown
$genres = $mysqli->query("SELECT DISTINCT genre FROM books ORDER BY genre")->fetch_all(MYSQLI_ASSOC);
$years = $mysqli->query("SELECT DISTINCT publication_year FROM books ORDER BY publication_year DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📖 Book Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h1 class="mb-4">📚 Book Library</h1>

    <!-- Success Messages -->
    <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success">✅ Book added successfully!</div>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">✅ Book deleted successfully!</div>
    <?php endif; ?>

    <!-- Search Form -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">🔍 Search Books</h5>
            <form action="list-books.php" method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="title" class="form-control" placeholder="Title" 
                           value="<?= htmlspecialchars($_GET['title'] ?? '') ?>" id="search-title">
                    <div id="autocomplete-results" class="list-group position-absolute w-auto mt-1 shadow" style="z-index:100; display:none;"></div>
                </div>
                <div class="col-md-3">
                    <input type="text" name="author" class="form-control" placeholder="Author"
                           value="<?= htmlspecialchars($_GET['author'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <select name="genre" class="form-select">
                        <option value="">All Genres</option>
                        <?php foreach ($genres as $g): ?>
                        <option value="<?= htmlspecialchars($g['genre']) ?>"
                            <?= (($_GET['genre'] ?? '') === $g['genre']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($g['genre']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="year" class="form-select">
                        <option value="">All Years</option>
                        <?php foreach ($years as $y): ?>
                        <option value="<?= $y['publication_year'] ?>"
                            <?= (($_GET['year'] ?? '') == $y['publication_year']) ? 'selected' : '' ?>>
                            <?= $y['publication_year'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                    <a href="list-books.php" class="btn btn-secondary w-100 mt-1">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Add New Button -->
    <p><a href="add.php" class="btn btn-success">➕ Add New Book</a></p>

    <!-- Books Table -->
    <?php if (count($books) > 0): ?>
    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Year</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= htmlspecialchars($book['title']) ?></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td><?= htmlspecialchars($book['genre']) ?></td>
                    <td><?= htmlspecialchars($book['publication_year']) ?></td>
                    <td>£<?= number_format($book['price'], 2) ?></td>
                    <td>
                        <a href="view.php?id=<?= $book['book_id'] ?>" class="btn btn-sm btn-info">View</a>
                        <a href="edit.php?id=<?= $book['book_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete.php?id=<?= $book['book_id'] ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('⚠️ Delete this book? This cannot be undone!')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="text-muted">📋 <?= count($books) ?> book(s) found</p>
    <?php else: ?>
    <div class="alert alert-info">No books found matching your search.</div>
    <?php endif; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
// Ajax Autocomplete Search
$(function() {
    $('#search-title').on('keyup', function() {
        let q = $(this).val();
        if (q.length < 2) {
            $('#autocomplete-results').hide();
            return;
        }
        $.getJSON('autocomplete.php', { q: q }, function(data) {
            let html = '';
            data.forEach(function(item) {
                html += '<a class="list-group-item list-group-item-action" href="#">' + 
                        item.title + '</a>';
            });
            if (html) {
                $('#autocomplete-results').html(html).show();
            } else {
                $('#autocomplete-results').hide();
            }
        });
    });
    // Click suggestion
    $(document).on('click', '#autocomplete-results a', function(e) {
        e.preventDefault();
        $('#search-title').val($(this).text());
        $('#autocomplete-results').hide();
    });
    // Hide on outside click
    $(document).click(function(e) {
        if (!$(e.target).closest('#search-title, #autocomplete-results').length) {
            $('#autocomplete-results').hide();
        }
    });
});
</script>
</body>
</html>
