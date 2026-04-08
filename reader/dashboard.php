<?php
session_start();

// 1. Verificar si existe sesión
if (!isset($_SESSION['user'])) {
   header("Location: ../auth/login.php?error=login");
   exit;
}

// 2. Verificar rol
if ($_SESSION['user']['role_id'] != 3) {
   header("Location: ../auth/login.php?error=login");   
   exit;
}

require '../config/db.php';

include '../includes/header.php';
include '../includes/sidebar.php';

$userId = $_SESSION['user']['id'];

$stmt = $conn->prepare("SELECT COUNT(*) FROM transactions WHERE user_id=? AND status='prestado'");
$stmt->execute([$userId]);
$books = $stmt->fetchColumn();
?>

<h2>Mi Panel</h2>

<div class="card p-3 bg-success text-white">
    <h5>Libros en préstamo</h5>
    <h3><?= $books ?></h3>
</div>

<?php include '../includes/footer.php'; ?>