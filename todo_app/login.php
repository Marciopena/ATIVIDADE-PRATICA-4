<?php
include 'header.php';
include 'conexao.php';

if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$erro = '';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($senha, $user['senha'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nome'] = $user['nome'];
        header("Location: index.php");
        exit;
    } else {
        $erro = "Email ou senha incorretos!";
    }
}
?>

<h2>Login</h2>

<?php if($erro) echo "<div class='alert'>$erro</div>"; ?>

<form class="form-login" method="post">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button type="submit" name="login">Entrar</button>
</form>

<p style="text-align:center;">Não tem conta? <a href="register.php">Registrar</a></p>

<?php include 'footer.php'; ?>
