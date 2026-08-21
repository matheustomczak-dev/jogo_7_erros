<?php

include '../infra/conexao.php';

if (isset($_POST['cadastrar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $sql = 'INSERT INTO usuarios (nome, email) VALUES (?, ?)';
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Erro na preparação do banco de dados: " . $conn->error);
    }

    $stmt->bind_param('ss', $nome, $email);
    $stmt->execute();

    header('Location: ../index.php');
    exit;
}