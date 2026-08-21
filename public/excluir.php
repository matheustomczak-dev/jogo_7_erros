<?php

include '../infra/conexao.php';

$id = $_GET['excluir'] ?? $_GET['id'] ?? null;

if ($id) {
    $sql = 'DELETE FROM usuarios WHERE id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
}

header('Location: ../index.php');
exit;