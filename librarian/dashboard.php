<?php
session_start();

// 1. Verificar si existe sesión
if (!isset($_SESSION['user'])) {
   header("Location: ../auth/login.php?error=login");
   exit;
}

// 2. Verificar rol
if ($_SESSION['user']['role_id'] != 2) {
   header("Location: ../auth/login.php?error=login");   
   exit;
}

require '../config/db.php';
include '../includes/header.php';
include '../includes/sidebar.php';

$totalBooks = $conn->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalLoans = $conn->query("SELECT COUNT(*) FROM transactions WHERE status='prestado'")->fetchColumn();
?>

<h2>Dashboard Bibliotecario</h2>

<div class="row">
    <div class="col-md-6">
        <div class="card p-3 bg-info text-white">
            <h5>Libros disponibles</h5>
            <h3><?= $totalBooks ?></h3>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3 bg-danger text-white">
            <h5>Préstamos activos</h5>
            <h3><?= $totalLoans ?></h3>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>