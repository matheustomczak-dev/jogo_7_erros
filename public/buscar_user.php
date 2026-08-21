<?php

include '../infra/conexao.php';

$sql = "SELECT id, nome, email, FROM usuarios"
$resultado = $conn->query($sql);
