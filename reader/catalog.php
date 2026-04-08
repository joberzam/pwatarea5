<?php
session_start();
require '../config/db.php';

include '../includes/header.php';
include '../includes/sidebar.php';

$books = $conn->query("SELECT * FROM books");
?>

<h2>Catálogo</h2>

<div class="row">
<?php foreach($books as $b): ?>
    <div class="col-md-4">
        <div class="card p-3 shadow mb-3">
            <h5><?= $b['title'] ?></h5>
            <p><?= $b['author'] ?></p>
            <span class="badge bg-primary"><?= $b['genre'] ?></span>
            <span class="badge bg-success">Stock: <?= $b['quantity'] ?></span>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>