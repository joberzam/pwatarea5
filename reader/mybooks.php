<?php
session_start();
require '../config/db.php';

include '../includes/header.php';
include '../includes/sidebar.php';

$userId = $_SESSION['user']['id'];

$stmt = $conn->prepare("
    SELECT t.*, b.title 
    FROM transactions t
    JOIN books b ON t.book_id = b.id
    WHERE t.user_id = ?
");
$stmt->execute([$userId]);
$books = $stmt->fetchAll();
?>

<h2>Mis Libros</h2>

<table class="table">
    <thead class="table-dark">
        <tr>
            <th>Libro</th>
            <th>Fecha Préstamo</th>
            <th>Fecha Devolución</th>
            <th>Estado</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($books as $b): ?>
        <tr>
            <td><?= $b['title'] ?></td>
            <td><?= $b['date_of_issue'] ?></td>
            <td><?= $b['date_of_return'] ?></td>
            <td>
                <span class="badge <?= $b['status']=='prestado'?'bg-danger':'bg-success' ?>">
                    <?= $b['status'] ?>
                </span>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>