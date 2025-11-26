<?php

require "../app/functions.php";

$dataFile = "../app/users.json";
$conta = loadJson($dataFile);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = htmlspecialchars(trim($_POST['user'])) ?? '';
    $password = htmlspecialchars(trim($_POST['password'])) ?? '';

    $novo = [
        "username" => $username,
        "password" => password_hash($password, PASSWORD_DEFAULT)
    ];

    $conta[] = $novo;
    saveJson($dataFile, $conta);

    header("Location: formLogin.php");
    echo "Conta criada";
} else {
    $_SESSION["erro_cadastro"] = "Preencha todos os campos";
    header("Location: cadastroUsuario.php");
    exit;
}