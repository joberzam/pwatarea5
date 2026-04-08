<div class="sidebar bg-dark text-white p-3" style="width:250px; min-height:100vh;">

    <h5>Menú</h5>
    <hr>

    <?php if($_SESSION['user']['role_id'] == 1): ?>
        <a href="../admin/dashboard.php" class="menu-item">Dashboard</a>
        <a href="../admin/users.php" class="menu-item">Usuarios</a>
    <?php endif; ?>

    <?php if($_SESSION['user']['role_id'] == 2): ?>
        <a href="../librarian/books.php" class="menu-item">Libros</a>
        <a href="../librarian/transactions.php" class="menu-item">Préstamos</a>
    <?php endif; ?>

    <?php if($_SESSION['user']['role_id'] == 3): ?>
        <a href="../reader/catalog.php" class="menu-item">Catálogo</a>
        <a href="../reader/mybooks.php" class="menu-item">Mis Libros</a>
    <?php endif; ?>

</div>

<div class="content p-4 w-100">