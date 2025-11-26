<?php
include 'conexao.php';
session_start();

if(!isset($_SESSION['user_id'])){
    echo json_encode(['pendentes'=>0,'concluidas'=>0]);
    exit;
}

$user_id = $_SESSION['user_id'];

$pendentes = $pdo->prepare("SELECT COUNT(*) FROM tarefas WHERE usuario_id=? AND concluida=0");
$pendentes->execute([$user_id]);
$pendentes = $pendentes->fetchColumn();

$concluidas = $pdo->prepare("SELECT COUNT(*) FROM tarefas WHERE usuario_id=? AND concluida=1");
$concluidas->execute([$user_id]);
$concluidas = $concluidas->fetchColumn();

echo json_encode(['pendentes'=>$pendentes, 'concluidas'=>$concluidas]);
