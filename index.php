<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Sistema Biblioteca</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<!-- HERO -->
<section class="hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">📚 Sistema de Biblioteca Online</h1>

        <p class="lead mt-3">
            Tarea Práctica 5 – Programación Web Avanzada
        </p>

        <p class="mt-2">
            Desarrollado por: <strong>Jhonny Bermudez</strong>
        </p>

        <a href="auth/login.php" class="btn btn-light btn-lg mt-4">
            Ingresar al Sistema
        </a>
    </div>
</section>

<!-- FUNCIONALIDADES -->
<section class="section text-center">
    <div class="container">
        <h2 class="mb-5">Funcionalidades del Sistema</h2>

        <div class="row">
            <div class="col-md-4">
                <div class="card p-4 feature-card shadow">
                    <h4>👤 Gestión de Usuarios</h4>
                    <p>Administración de roles: Administrador, Bibliotecario y Lector.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 feature-card shadow">
                    <h4>📚 Gestión de Libros</h4>
                    <p>Control completo del catálogo de libros y su disponibilidad.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 feature-card shadow">
                    <h4>🔄 Préstamos</h4>
                    <p>Registro de préstamos y devoluciones con control de stock.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TECNOLOGÍAS -->
<section class="section bg-light text-center">
    <div class="container">
        <h2 class="mb-4">Tecnologías Utilizadas</h2>

        <p class="lead">
            HTML5, CSS3, Bootstrap 5, JavaScript, PHP y MySQL
        </p>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <p>© 2026 - Sistema Biblioteca | Tarea Práctica #5 | Desarrollado por Jhonny Bermudez</p>
</footer>

</body>
</html>