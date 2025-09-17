<?php
require 'conexao.php';

$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$setor = trim($_POST['setor'] ?? '');
$usuario_id = $_POST['usuario_id'] ?? '';
$prioridade = trim($_POST['prioridade'] ?? '');

if (!$titulo || !$descricao || !$setor || !$usuario_id || !$prioridade) {
    echo "<script>alert('Preencha todos os campos.'); window.history.back();</script>";
    exit;
}

$setores_validos = ['TI', 'Financeiro', 'RH', 'Marketing'];
if (!in_array($setor, $setores_validos)) {
    echo "<script>alert('Setor inválido.'); window.history.back();</script>";
    exit;
}

$prioridades_validas = ['baixa', 'media', 'alta'];
if (!in_array($prioridade, $prioridades_validas)) {
    echo "<script>alert('Prioridade inválida.'); window.history.back();</script>";
    exit;
}

if (!filter_var($usuario_id, FILTER_VALIDATE_INT)) {
    echo "<script>alert('Usuário inválido.'); window.history.back();</script>";
    exit;
}

$stmtCheck = $conn->prepare("SELECT id FROM usuarios WHERE id = ?");
$stmtCheck->bind_param("i", $usuario_id);
$stmtCheck->execute();
$stmtCheck->store_result();
if ($stmtCheck->num_rows === 0) {
    echo "<script>alert('Usuário não encontrado.'); window.history.back();</script>";
    exit;
}
$stmtCheck->close();

$stmt = $conn->prepare("INSERT INTO tarefas (titulo, descricao, setor, usuario_id, prioridade) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssiss", $titulo, $descricao, $setor, $usuario_id, $prioridade);

if ($stmt->execute()) {
    echo "<script>alert('Tarefa cadastrada com sucesso!'); window.location.href='index.php';</script>";
} else {
    echo "<script>alert('Erro ao cadastrar tarefa.'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>
