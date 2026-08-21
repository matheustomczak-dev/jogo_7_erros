<?php

include '../infra/conexao.php';
if (isset($_POST['editar'])) {

    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $sql = "UPDATE usuarios SET nome = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ssi", $nome, $email, $id);
    $stmt->execute();

    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'] ?? null;
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
?>

<h2>Editar Usuário</h2>
<form method="POST">
    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
    <label>Nome:</label>
    <input type="text" name="nome" value="<?= $usuario['nome'] ?>" required><br><br>
    <label>E-mail:</label>
    <input type="email" name="email" value="<?= $usuario['email'] ?>" required><br><br>
    <button type="submit" name="editar">Salvar</button>
</form>