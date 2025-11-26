<?php
include 'header.php';
include 'conexao.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Adicionar tarefa
if(isset($_POST['add'])){
    $titulo = htmlspecialchars($_POST['titulo']);
    $descricao = htmlspecialchars($_POST['descricao']);
    $stmt = $pdo->prepare("INSERT INTO tarefas (usuario_id,titulo,descricao) VALUES (?,?,?)");
    $stmt->execute([$user_id,$titulo,$descricao]);
    $mensagem = "Tarefa adicionada!";
}

// Concluir tarefa
if(isset($_GET['concluir'])){
    $id = intval($_GET['concluir']);
    $stmt = $pdo->prepare("UPDATE tarefas SET concluida=1 WHERE id=? AND usuario_id=?");
    $stmt->execute([$id,$user_id]);
    $mensagem = "Tarefa concluída!";
}

// Remover tarefa
if(isset($_GET['remover'])){
    $id = intval($_GET['remover']);
    $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id=? AND usuario_id=?");
    $stmt->execute([$id,$user_id]);
    $mensagem = "Tarefa removida!";
}

// Buscar/filtrar
$filter = '';
$params = [$user_id];
if(isset($_GET['status']) && $_GET['status'] !== ''){
    $filter = " AND concluida=?";
    $params[] = intval($_GET['status']);
} elseif(isset($_GET['buscar']) && $_GET['buscar'] != ''){
    $filter = " AND descricao LIKE ?";
    $params[] = '%' . $_GET['buscar'] . '%';
}

$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE usuario_id=? $filter ORDER BY data_criacao DESC");
$stmt->execute($params);
$tarefas = $stmt->fetchAll();
?>

<h2>Tarefas</h2>

<?php if(isset($mensagem)) echo "<div class='alert'>$mensagem</div>"; ?>

<form method="post" class="form-tarefa">
    <input type="text" name="titulo" placeholder="Título" required>
    <textarea name="descricao" placeholder="Descrição"></textarea>
    <button type="submit" name="add">Adicionar</button>
</form>

<form method="get" class="form-tarefa">
    <select name="status">
        <option value="">Todos</option>
        <option value="0">Pendentes</option>
        <option value="1">Concluídas</option>
    </select>
    <input type="text" name="buscar" placeholder="Buscar">
    <button type="submit">Filtrar/Buscar</button>
</form>

<table>
<tr>
    <th>Título</th>
    <th>Descrição</th>
    <th>Status</th>
    <th>Ações</th>
</tr>
<?php foreach($tarefas as $t): ?>
<tr>
    <td><?php echo $t['titulo']; ?></td>
    <td><?php echo $t['descricao']; ?></td>
    <td><?php echo $t['concluida'] ? 'Concluída' : 'Pendente'; ?></td>
    <td>
        <?php if(!$t['concluida']): ?>
            <a href="?concluir=<?php echo $t['id']; ?>">Concluir</a>
        <?php endif; ?>
        <a href="#" class="editar-btn" data-id="<?php echo $t['id']; ?>" data-titulo="<?php echo htmlspecialchars($t['titulo']); ?>" data-descricao="<?php echo htmlspecialchars($t['descricao']); ?>">Editar</a>
        <a href="?remover=<?php echo $t['id']; ?>" onclick="return confirm('Deseja realmente remover?')">Remover</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<!-- Modal -->
<div id="modalEditar" class="modal">
<div class="modal-content">
    <span class="close">&times;</span>
    <h2>Editar Tarefa</h2>
    <form id="formEditar" method="post" action="editar_tarefa.php">
        <input type="hidden" name="id" id="edit_id">
        <input type="text" name="titulo" id="edit_titulo" required>
        <textarea name="descricao" id="edit_descricao"></textarea>
        <button type="submit" name="edit">Salvar</button>
    </form>
</div>
</div>

<?php include 'footer.php'; ?>
