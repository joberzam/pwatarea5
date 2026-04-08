<?php
session_start();
require '../config/db.php';

if ($_POST) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users(username,email,password,role_id) VALUES(?,?,?,?)");
    $stmt->execute([$username,$email,$password,$role]);

    header("Location: users.php");
}
$roles = $conn->query("SELECT * FROM roles");
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h2>Nuevo Usuario</h2>

<form method="POST">
    <input name="username" class="form-control mb-2" placeholder="Usuario" required>
    <input name="email" type="email" class="form-control mb-2" placeholder="Email" required>
    <input name="password" type="password" class="form-control mb-2" placeholder="Password" required>

    <select name="role" class="form-control mb-2">
        <?php foreach($roles as $r): ?>
            <option value="<?= $r['id'] ?>"><?= $r['name'] ?></option>
        <?php endforeach; ?>
    </select>

    <button class="btn btn-success">Guardar</button>
</form>

<?php include '../includes/footer.php'; ?>