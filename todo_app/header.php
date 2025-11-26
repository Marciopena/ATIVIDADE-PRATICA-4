<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>To-Do App</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script src="script.js" defer></script>
</head>
<body class="app-body">

<nav class="navbar">
    <a href="index.php">Home</a>
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="tarefas.php">Tarefas</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Registrar</a>
    <?php endif; ?>
</nav>
