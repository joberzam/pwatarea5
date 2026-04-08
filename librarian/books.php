<?php
session_start();
require '../config/db.php';

include '../includes/header.php';
include '../includes/sidebar.php';

$books = $conn->query("SELECT * FROM books");
?>

<h2>Gestión de Libros</h2>

<a href="create_book.php" class="btn btn-primary mb-3">+ Nuevo Libro</a>

<div class="row">
<?php foreach($books as $b): ?>
    <div class="col-md-4">
        <div class="card p-3 shadow mb-3">
            <h5><?= $b['title'] ?></h5>
            <p><?= $b['author'] ?></p>
            <span class="badge bg-success">Stock: <?= $b['quantity'] ?></span>

            <div class="mt-2">
                <a href="edit_book.php?id=<?= $b['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="delete_book.php?id=<?= $b['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar libro?')">Eliminar</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>