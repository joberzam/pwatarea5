<?php
if (!isset($_SESSION)) session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Biblioteca</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">📚 Biblioteca</span>

    <div class="text-white">
        <?= $_SESSION['user']['username'] ?> (<?= $_SESSION['user']['role_name'] ?>)
        <a href="../auth/logout.php" class="btn btn-sm btn-danger ms-3">Salir</a>
    </div>
</nav>

<div class="d-flex">