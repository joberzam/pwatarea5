<?php
session_start();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $stmt = $conn->prepare("SELECT users.*, roles.name as role_name 
                            FROM users 
                            JOIN roles ON users.role_id = roles.id 
                            WHERE email = ? AND password = ?");
    $stmt->execute([$email, $password]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
    $_SESSION['user'] = $user;

    switch ($user['role_id']) {
        case 1:
            header("Location: ../admin/dashboard.php");
            break;

        case 2:
            header("Location: ../librarian/dashboard.php");
            break;

        case 3:
            header("Location: ../reader/dashboard.php");
            break;
    }

    exit;
   }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login - Biblioteca</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow-lg" style="width: 350px;">
    
    <h3 class="text-center mb-3">📚 Biblioteca</h3>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-warning text-center">
            Debes iniciar sesión para acceder al sistema
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" class="form-control mb-3" placeholder="Correo" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>

        <button class="btn btn-primary w-100">Ingresar</button>
    </form>

    <p class="text-center mt-3">
        ¿No tienes cuenta? <a href="register.php">Regístrate</a>
    </p>

</div>

</body>
</html>