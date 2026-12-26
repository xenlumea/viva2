<?php

session_start();
include('connect.php');

if (empty($_POST['email']) || empty($_POST['senha'])) {
    header('Location: index.php');
    exit();
}

$email = trim($_POST['email']);
$senha = trim($_POST['senha']);

$query = "select id, nome, email, senha, master from colaborador where email = :email";

$steatement = $con->prepare($query);
$steatement->bindParam(":email", $email);
$steatement->execute();

$result = $steatement->fetch(PDO::FETCH_ASSOC);

if ($result) {
    if (password_verify($senha, $result["password"])); {

        $id = $result["id"];
        $nome = $result['nome'];
        $master = $result['master'];
        $email = $result['email'];

        $_SESSION['id'] = $id;
        $_SESSION['nome'] = $nome;
        $_SESSION['email'] = $email;
        $_SESSION['master'] = $master;
        header('Location: menu.php');
        exit();
    }
} else {
    $_SESSION['nao_autenticado'] = true;
    header('Location: index.php');
    exit();
}
