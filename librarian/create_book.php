<?php
session_start();
require '../config/db.php';

if ($_POST) {
    $stmt = $conn->prepare("INSERT INTO books(title,author,year,genre,quantity) VALUES(?,?,?,?,?)");
    $stmt->execute([
        $_POST['title'],
        $_POST['author'],
        $_POST['year'],
        $_POST['genre'],
        $_POST['quantity']
    ]);

    header("Location: books.php");
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h2>Nuevo Libro</h2>

<form method="POST">
    <input name="title" class="form-control mb-2" placeholder="Título" required>
    <input name="author" class="form-control mb-2" placeholder="Autor" required>
    <input name="year" type="number" class="form-control mb-2" placeholder="Año">
    <input name="genre" class="form-control mb-2" placeholder="Género">
    <input name="quantity" type="number" class="form-control mb-2" placeholder="Cantidad" required>

    <button class="btn btn-success">Guardar</button>
</form>

<?php include '../includes/footer.php'; ?>