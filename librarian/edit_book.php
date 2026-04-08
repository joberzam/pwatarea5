<?php
session_start();
require '../config/db.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if ($_POST) {
    $update = $conn->prepare("UPDATE books SET title=?, author=?, year=?, genre=?, quantity=? WHERE id=?");
    $update->execute([
        $_POST['title'],
        $_POST['author'],
        $_POST['year'],
        $_POST['genre'],
        $_POST['quantity'],
        $id
    ]);

    header("Location: books.php");
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h2>Editar Libro</h2>

<form method="POST">
    <input name="title" value="<?= $book['title'] ?>" class="form-control mb-2">
    <input name="author" value="<?= $book['author'] ?>" class="form-control mb-2">
    <input name="year" value="<?= $book['year'] ?>" class="form-control mb-2">
    <input name="genre" value="<?= $book['genre'] ?>" class="form-control mb-2">
    <input name="quantity" value="<?= $book['quantity'] ?>" class="form-control mb-2">

    <button class="btn btn-primary">Actualizar</button>
</form>

<?php include '../includes/footer.php'; ?>