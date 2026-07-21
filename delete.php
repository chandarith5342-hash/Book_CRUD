<?php
require_once "pdo.php";
session_start();

if ( isset($_POST['delete']) && isset($_POST['book_id']) ) {
    $sql = "DELETE FROM books WHERE book_id = :book_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(':book_id' => $_POST['book_id']));
    $_SESSION['success'] = 'Book deleted';
    header( 'Location: index.php' ) ;
    return;
}

// Guardian: Make sure that book_id is present
if ( ! isset($_GET['book_id']) ) {
  $_SESSION['error'] = "Missing book_id";
  header('Location: index.php');
  return;
}

$stmt = $pdo->prepare("SELECT title, book_id FROM books where book_id = :book_id");
$stmt->execute(array(":book_id" => $_GET['book_id']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ( $row === false ) {
    $_SESSION['error'] = 'Bad value for book_id';
    header( 'Location: index.php' ) ;
    return;
}
?>
<html>
<head>
<title>Delete Book</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<h1>Confirm Delete</h1>
<p>Are you sure you want to delete <strong><?= htmlentities($row['title']) ?></strong>?</p>

<form method="post">
<input type="hidden" name="book_id" value="<?= $row['book_id'] ?>">
<input type="submit" value="Delete" name="delete">
<a href="index.php">Cancel</a>
</form>

</div>
</body>
</html>
