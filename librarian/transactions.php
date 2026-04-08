<?php
session_start();
require '../config/db.php';

include '../includes/header.php';
include '../includes/sidebar.php';

$transactions = $conn->query("
    SELECT t.*, u.username, b.title 
    FROM transactions t
    JOIN users u ON t.user_id = u.id
    JOIN books b ON t.book_id = b.id
    ORDER BY t.id DESC
");
?>

<h2>Gestión de Préstamos</h2>

<a href="lend.php" class="btn btn-primary mb-3">+ Nuevo Préstamo</a>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Usuario</th>
            <th>Libro</th>
            <th>Fecha Préstamo</th>
            <th>Fecha Devolución</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($transactions as $t): ?>
        <tr>
            <td><?= $t['username'] ?></td>
            <td><?= $t['title'] ?></td>
            <td><?= $t['date_of_issue'] ?></td>
            <td><?= $t['date_of_return'] ?></td>
            <td>
                <span class="badge <?= $t['status']=='prestado'?'bg-danger':'bg-success' ?>">
                    <?= $t['status'] ?>
                </span>
            </td>
            <td>
                <?php if($t['status']=='prestado'): ?>
                    <a href="return.php?id=<?= $t['id'] ?>" class="btn btn-success btn-sm">
                        Devolver
                    </a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>