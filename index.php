<?php
require_once "pdo.php";
session_start();

// Server-side search (works even with JS off).
// Prepared statement with LIKE keeps this safe from SQL injection.
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $sql = "SELECT book_id, title, author, genre, year, price FROM books
            WHERE title LIKE :search OR author LIKE :search OR genre LIKE :search";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(':search' => '%' . $search . '%'));
} else {
    $stmt = $pdo->query("SELECT book_id, title, author, genre, year, price FROM books");
}
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<html>
<head>
<title>Book CRUD</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<h1>Books</h1>

<?php
if ( isset($_SESSION['error']) ) {
    echo '<p class="error">'.htmlentities($_SESSION['error'])."</p>\n";
    unset($_SESSION['error']);
}
if ( isset($_SESSION['success']) ) {
    echo '<p class="success">'.htmlentities($_SESSION['success'])."</p>\n";
    unset($_SESSION['success']);
}
?>

<div class="top-bar">
    <form class="search-box" method="get">
        <input type="text" name="search" placeholder="Search by title, author, or genre"
               value="<?= htmlentities($search) ?>">
        <input type="submit" value="Search">
        <?php if ($search !== '') { ?>
            <a href="index.php">Clear</a>
        <?php } ?>
    </form>
    <a href="add.php">Add New</a>
</div>

<p>
    <label for="live-filter">Quick filter (no reload):</label>
    <input type="text" id="live-filter" placeholder="Type to filter the table below...">
</p>

<table id="books-table">
<thead>
<tr><th>Title</th><th>Author</th><th>Genre</th><th>Year</th><th>Price</th><th>Actions</th></tr>
</thead>
<tbody>
<?php if (count($books) === 0) { ?>
<tr><td colspan="6" class="no-results">No books found.</td></tr>
<?php } ?>
<?php foreach ($books as $row) { ?>
<tr>
<td><?= htmlentities($row['title']) ?></td>
<td><?= htmlentities($row['author']) ?></td>
<td><?= htmlentities($row['genre']) ?></td>
<td><?= htmlentities($row['year']) ?></td>
<td><?= $row['price'] !== null ? '$'.htmlentities(number_format($row['price'], 2)) : '' ?></td>
<td class="actions">
<a href="edit.php?book_id=<?= $row['book_id'] ?>">Edit</a>
<a href="delete.php?book_id=<?= $row['book_id'] ?>" class="delete-link" data-title="<?= htmlentities($row['title']) ?>">Delete</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
<script src="script.js"></script>
</body>
</html>
