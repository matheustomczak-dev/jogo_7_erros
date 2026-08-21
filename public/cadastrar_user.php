<?php

if (isset($_POST ['cadastrar'])) {
    $nome = $_POST['nome'];
    $email = $_POST ['email'];

    $sql = "INSERT INTO usuarios (nome, email) VALUES (?, ?)"; --> 
    $smt = $conn-> prepare($sql);

    $stmt->bind_param("SS" , $nome, $email)
    $stmt-> execute();

    header("Location: index.php")

    exit;
}