<?php
require_once "pdo.php";
session_start();

if ( isset($_POST['title']) && isset($_POST['author'])
     && isset($_POST['book_id']) ) {

    if ( strlen($_POST['title']) < 1 || strlen($_POST['author']) < 1 ) {
        $_SESSION['error'] = 'Title and author are required';
        header("Location: edit.php?book_id=".$_POST['book_id']);
        return;
    }

    $genre = isset($_POST['genre']) ? $_POST['genre'] : '';
    $year = (isset($_POST['year']) && $_POST['year'] !== '') ? (int)$_POST['year'] : null;
    $price = (isset($_POST['price']) && $_POST['price'] !== '') ? (float)$_POST['price'] : null;

    $sql = "UPDATE books SET title = :title,
            author = :author, genre = :genre, year = :year, price = :price
            WHERE book_id = :book_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(
        ':title' => $_POST['title'],
        ':author' => $_POST['author'],
        ':genre' => $genre,
        ':year' => $year,
        ':price' => $price,
        ':book_id' => $_POST['book_id']));
    $_SESSION['success'] = 'Book updated';
    header( 'Location: index.php' ) ;
    return;
}

// Guardian: Make sure that book_id is present
if ( ! isset($_GET['book_id']) ) {
  $_SESSION['error'] = "Missing book_id";
  header('Location: index.php');
  return;
}

$stmt = $pdo->prepare("SELECT * FROM books where book_id = :book_id");
$stmt->execute(array(":book_id" => $_GET['book_id']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ( $row === false ) {
    $_SESSION['error'] = 'Bad value for book_id';
    header( 'Location: index.php' ) ;
    return;
}

$t = htmlentities($row['title']);
$a = htmlentities($row['author']);
$g = htmlentities($row['genre']);
$y = htmlentities($row['year']);
$p = htmlentities($row['price']);
$book_id = $row['book_id'];
?>
<html>
<head>
<title>Edit Book</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<?php
if ( isset($_SESSION['error']) ) {
    echo '<p class="error">'.htmlentities($_SESSION['error'])."</p>\n";
    unset($_SESSION['error']);
}
?>

<h1>Edit Book</h1>
<form method="post" id="book-form">
<p>Title:
<input type="text" name="title" value="<?= $t ?>"></p>
<p>Author:
<input type="text" name="author" value="<?= $a ?>"></p>
<p>Genre:
<input type="text" name="genre" value="<?= $g ?>"></p>
<p>Year:
<input type="text" name="year" value="<?= $y ?>"></p>
<p>Price:
<input type="text" name="price" value="<?= $p ?>"></p>
<input type="hidden" name="book_id" value="<?= $book_id ?>">
<p><input type="submit" value="Update"/>
<a href="index.php">Cancel</a></p>
</form>

</div>
<script src="script.js"></script>
</body>
</html>
