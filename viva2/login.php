<?php

session_start();
include('connect.php');
include('dao/ColaboradorDAO.php');

if (empty($_POST['email']) || empty($_POST['senha'])) {
    header('location: index.php');
    exit();
}

$email = trim($_POST['email']);
$senha = trim($_POST['senha']);

$colaboradorDAO = new ColaboradorDAO($con);
$result = $colaboradorDAO->selectByEmail($email);

if ($result) {
    if (password_verify($senha, $result->senha)) {

        $_SESSION['id'] = $result->id;
        $_SESSION['nome'] = $result->nome;
        $_SESSION['email'] = $result->master;
        $_SESSION['master'] = $result->email;

        header('location: menu.php');
        exit();
    }
}

$_SESSION['nao_autenticado'] = true;
header('location: index.php');
exit();
