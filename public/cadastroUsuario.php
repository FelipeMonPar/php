<?php
session_start();
?>


<!DOCTYPE html>
<link rel="stylesheet" href="../styles/style.css">
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    
</head>
<body>

    <h1>Cadastro de Usuário</h1>

    <form action="usuario.php" method="post" onsubmit="return validar()">
        <input type="text" name="user" placeholder="Nome"><br><br>
        <input type="password" name="password" placeholder="Senha"><br><br>
        <input type="submit" value="Cadastrar">
    </form>
    <script src="js/validacao.js"></script>
</body>
</html>