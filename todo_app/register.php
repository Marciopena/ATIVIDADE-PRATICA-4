<?php
include 'header.php';
include 'conexao.php';

if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$erro = '';
$sucesso = '';

if(isset($_POST['register'])){
    $nome = htmlspecialchars($_POST['nome']);
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email=?");
    $stmt->execute([$email]);
    if($stmt->fetch()){
        $erro = "Email já cadastrado!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome,email,senha) VALUES (?,?,?)");
        $stmt->execute([$nome,$email,$senha]);
        $sucesso = "Registrado com sucesso! Faça login.";
    }
}
?>

<h2>Registrar</h2>

<?php 
if($erro) echo "<div class='alert'>$erro</div>";
if($sucesso) echo "<div class='alert'>$sucesso</div>";
?>

<form class="form-register" method="post">
    <input type="text" name="nome" placeholder="Nome" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button type="submit" name="register">Registrar</button>
</form>

<p style="text-align:center;">Já tem conta? <a href="login.php">Entrar</a></p>

<?php include 'footer.php'; ?>
