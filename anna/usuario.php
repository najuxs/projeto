<?php
require 'conexao.php';

$nome = isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : '';
$email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';

if (!$nome || !$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>
            alert('Por favor, preencha todos os campos corretamente.');
            window.history.back();
          </script>";
    exit;
}

$stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
$stmt->bind_param("ss", $nome, $email);

if ($stmt->execute()) {
    echo "<script>
            alert('Usuário cadastrado com sucesso!');
            window.location.href='index.php';
          </script>";
} else {
    echo "<script>
            alert('Erro ao cadastrar usuário. Tente novamente.');
            window.history.back();
          </script>";
}

$stmt->close();
$conn->close();
?>
