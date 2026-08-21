<?php

include "infra/conexao.php";
$ = mysqli_query($conexao, "SELECT * FROM ");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro</title>
    
</head>
<body>
    <header>
        <h1>CADASTRO</h1>
    </header>

    <main>

        <form action="public/cadastrar.php" method="POST">
            <label for="nome"> NOME</label>
            <input type="text" name="titulo">
            <br>
            <label for="Email"> Email</label>
            <input type="text" name="Email">
            
        </form>

    </main>



</body>
</html>
