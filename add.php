<?php
require_once "pdo.php";
session_start();

if ( isset($_POST['title']) && isset($_POST['author']) ) {

    // Data validation (server-side-the real gatekeeper;
    // the JS validation is just a nicer first pass for the user)
    if ( strlen($_POST['title']) < 1 || strlen($_POST['author']) < 1 ) {
        $_SESSION['error'] = 'Title and author are required';
        header("Location: add.php");
        return;
    }

    $genre = isset($_POST['genre']) ? $_POST['genre'] : '';
    $year = (isset($_POST['year']) && $_POST['year'] !== '') ? (int)$_POST['year'] : null;
    $price = (isset($_POST['price']) && $_POST['price'] !== '') ? (float)$_POST['price'] : null;

    $sql = "INSERT INTO books (title, author, genre, year, price)
              VALUES (:title, :author, :genre, :year, :price)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(
        ':title' => $_POST['title'],
        ':author' => $_POST['author'],
        ':genre' => $genre,
        ':year' => $year,
        ':price' => $price));
    $_SESSION['success'] = 'Book added';
    header( 'Location: index.php' ) ;
    return;
}
?>
<html>
<head>
<title>Add Book</title>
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

<h1>Add A New Book</h1>
<form method="post" id="book-form">
<p>Title:
<input type="text" name="title"></p>
<p>Author:
<input type="text" name="author"></p>
<p>Genre:
<input type="text" name="genre"></p>
<p>Year:
<input type="text" name="year"></p>
<p>Price:
<input type="text" name="price"></p>
<p><input type="submit" value="Add New"/>
<a href="index.php">Cancel</a></p>
</form>

</div>
<script src="script.js"></script>
</body>
</html>
