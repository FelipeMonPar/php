<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="../styles/style.css">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Página de Login</h1>

    <?php
        if (isset($_SESSION['error'])) {
            ?>
                <p style="color:red"><?= $_SESSION['error'] ?></p>
            <?php
        }
        unset($_SESSION['error']);
    ?>

    <form action="login.php" method="post">
        <input type="text" name="usuario" placeholder="Usuário"><br><br>
        <input type="password" name="senha" placeholder="Senha"><br><br>
        <input type="submit" value="Entrar">
    </form>
    <a href="cadastroUsuario.php">Cadastro Usuário</a>
</body>
</html>