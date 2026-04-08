<?php
session_start();
require '../config/db.php';

if ($_POST) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    // Verificar si ya existe
    $check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $error = "El correo ya está registrado";
    } else {

        // Insertar como LECTOR (role_id = 3)
        $stmt = $conn->prepare("
            INSERT INTO users(username,email,password,role_id)
            VALUES(?,?,?,3)
        ");
        $stmt->execute([$username,$email,$password]);

        header("Location: login.php");
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width: 400px;">
    <h3 class="text-center">Crear Cuenta</h3>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-warning text-center">
            Debes iniciar sesión para acceder al sistema
        </div>
    <?php endif; ?>

    <form method="POST">
        <input name="username" class="form-control mb-3" placeholder="Usuario" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Correo" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>

        <button class="btn btn-success w-100">Registrarse</button>
    </form>

    <p class="text-center mt-3">
        <a href="login.php">Volver al login</a>
    </p>
</div>

</body>
</html>