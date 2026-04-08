<?php
session_start();

// 1. Verificar si existe sesión
if (!isset($_SESSION['user'])) {
   header("Location: ../auth/login.php?error=login");
   exit;
}

// 2. Verificar rol
if ($_SESSION['user']['role_id'] != 1) {
   header("Location: ../auth/login.php?error=login");   
   exit;
}

require '../config/db.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// KPIs
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalBooks = $conn->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalLoans = $conn->query("SELECT COUNT(*) FROM transactions")->fetchColumn();

// Datos para gráfica
$stats = $conn->query("
    SELECT status, COUNT(*) as total 
    FROM transactions 
    GROUP BY status
");

$labels = [];
$data = [];

foreach($stats as $row){
    $labels[] = $row['status'];
    $data[] = $row['total'];
}
?>

<h2>Dashboard Administrador</h2>

<!-- KPI CARDS -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-3 bg-primary text-white shadow">
            <h5>Usuarios</h5>
            <h2><?= $totalUsers ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 bg-success text-white shadow">
            <h5>Libros</h5>
            <h2><?= $totalBooks ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 bg-warning text-dark shadow">
            <h5>Préstamos</h5>
            <h2><?= $totalLoans ?></h2>
        </div>
    </div>
</div>

<!-- GRÁFICA -->
<div class="card p-4 shadow">
    <h5>Estado de Préstamos</h5>
    <canvas id="chart"></canvas>
</div>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Cantidad',
            data: <?= json_encode($data) ?>,
            borderWidth: 1
        }]
    }
});
</script>

<?php include '../includes/footer.php'; ?>