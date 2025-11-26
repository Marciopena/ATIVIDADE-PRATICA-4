<?php
include 'conexao.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['edit'])){
    $id = intval($_POST['id']);
    $titulo = htmlspecialchars($_POST['titulo']);
    $descricao = htmlspecialchars($_POST['descricao']);
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("UPDATE tarefas SET titulo=?, descricao=? WHERE id=? AND usuario_id=?");
    $stmt->execute([$titulo, $descricao, $id, $user_id]);
}

header("Location: tarefas.php");
