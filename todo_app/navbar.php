<nav class="navbar">
    <a href="index.php">Home</a>
    <a href="tarefas.php">Tarefas</a>
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Registrar</a>
    <?php endif; ?>
</nav>
