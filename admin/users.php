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

$users = $conn->query("
    SELECT users.*, roles.name as role 
    FROM users 
    JOIN roles ON users.role_id = roles.id
");
?>

<h2>Gestión de Usuarios</h2>

<a href="create_user.php" class="btn btn-primary mb-3">+ Nuevo Usuario</a>

<table class="table table-hover">
    <thead class="table-dark">
        <tr>
            <th>Usuario</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($users as $u): ?>
        <tr>
            <td><?= $u['username'] ?></td>
            <td><?= $u['email'] ?></td>
            <td><?= $u['role'] ?></td>
            <td>
                <a href="edit_user.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="delete_user.php?id=<?= $u['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>