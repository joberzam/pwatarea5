<?php
session_start();
require '../config/db.php';

$id = $_GET['id'];

$user = $conn->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$id]);
$data = $user->fetch();

if ($_POST) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET username=?, email=?, role_id=? WHERE id=?");
    $stmt->execute([$username,$email,$role,$id]);

    header("Location: users.php");
}

$roles = $conn->query("SELECT * FROM roles");
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h2>Editar Usuario</h2>

<form method="POST">
    <input name="username" value="<?= $data['username'] ?>" class="form-control mb-2">
    <input name="email" value="<?= $data['email'] ?>" class="form-control mb-2">

    <select name="role" class="form-control mb-2">
        <?php foreach($roles as $r): ?>
            <option value="<?= $r['id'] ?>" <?= $r['id']==$data['role_id']?'selected':'' ?>>
                <?= $r['name'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button class="btn btn-primary">Actualizar</button>
</form>

<?php include '../includes/footer.php'; ?>