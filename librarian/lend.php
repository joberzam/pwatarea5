<?php
session_start();
require '../config/db.php';

if ($_POST) {
    $user = $_POST['user_id'];
    $book = $_POST['book_id'];

    // Verificar stock
    $stock = $conn->prepare("SELECT quantity FROM books WHERE id=?");
    $stock->execute([$book]);
    $qty = $stock->fetchColumn();

    if ($qty > 0) {

        // Registrar préstamo
        $stmt = $conn->prepare("
            INSERT INTO transactions(user_id, book_id, date_of_issue, status)
            VALUES(?,?,CURDATE(),'prestado')
        ");
        $stmt->execute([$user, $book]);

        // Reducir stock
        $conn->prepare("UPDATE books SET quantity = quantity - 1 WHERE id=?")
             ->execute([$book]);

        header("Location: transactions.php");
    } else {
        $error = "No hay stock disponible";
    }
}

$users = $conn->query("SELECT * FROM users WHERE role_id=3");
$books = $conn->query("SELECT * FROM books");

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h2>Nuevo Préstamo</h2>

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <select name="user_id" class="form-control mb-2">
        <?php foreach($users as $u): ?>
            <option value="<?= $u['id'] ?>"><?= $u['username'] ?></option>
        <?php endforeach; ?>
    </select>

    <select name="book_id" class="form-control mb-2">
        <?php foreach($books as $b): ?>
            <option value="<?= $b['id'] ?>">
                <?= $b['title'] ?> (Stock: <?= $b['quantity'] ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <button class="btn btn-primary">Prestar</button>
</form>

<?php include '../includes/footer.php'; ?>