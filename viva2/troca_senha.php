<?php

include('verifica_login.php');
include('connect.php');

$erros_array = [];

$nome = $_SESSION['nome'];
$email = $_SESSION['email'];

if (isset($_POST['submit'])) {
    /*
    var_dump($_SESSION);
    echo "<br>";
    var_dump($_POST);
    */
    $senha_atual_informada = trim($_POST["senha-atual"]);
    $nova_senha1 = trim($_POST["nova-senha1"]);
    $nova_senha2 = trim($_POST["nova-senha2"]);

    $steatement = $con->prepare("select id, senha from colaborador where email = :email");
    $steatement->bindParam(':email', $email);
    $steatement->execute();
    $result = $steatement->fetch();

    $result_id = $result["id"];
    $result_senha = $result["senha"];

    if (!password_verify($senha_atual_informada, $result_senha)) {
        $erros_array[] = "A senha atual informada está incorreta!";
    }

    if ($senha_atual_informada == "") {
        $erros_array[] = "A senha atual está vazia!";
    }

    if (strlen($nova_senha1) < 5 || strlen($nova_senha2) < 5) {
        $erros_array[] = "Os campos da nova senha devem ter pelo menos 5 caracteres!";
    }

    if ($nova_senha1 != $nova_senha2) {
        $erros_array[] = "O campo de confirmação não confere com a nova senha!";
    }

    unset($result_senha, $result["senha"],   $nova_senha2, $senha_atual_informada);

    if (count($erros_array) == 0) {
        $nova_senha_hash = password_hash($nova_senha1, PASSWORD_DEFAULT);
        unset($nova_senha1);

        $update_steatement = $con->prepare("UPDATE colaborador set senha = :nova_senha WHERE id = :id ");
        $update_steatement->bindParam(":nova_senha", $nova_senha_hash);
        $update_steatement->bindParam(":id", $result_id);
        $update_steatement->execute();

        if ($update_steatement->rowCount() > 0) {
            header('Location: menu.php');
            exit();
        } else {
            die($con);
        }
    }
}
?>


<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>
    <script src="./troca_senha.js" defer></script>
    <title>Experiência Viva</title>
</head>

<body class="container min-vh-100 d-flex flex-column pt-3 bg-subtle-info ">

    <main class="container my-auto d-flex flex-column  align-items-center justify-content-center  bg-white w-fit border border-2 rounded-5 border-black py-5">

        <h3 class="text-center">
            <?php
            echo "Olá, $nome!";
            ?>
        </h3>

        <form method="post" style="min-width: 600px" class="p-4 d-flex flex-column gap-4  rounded-4">

            <div class="py-3 px-2  ">
                <label for="senha-atual" class="form-label fw-bold">Senha atual: </label>
                <input type="password" class="form-control" id="senha-atual" name="senha-atual" placeholder="Digite sua senha" />
            </div>

            <div class="py-3 px-2  ">
                <label for="nova-senha1" class="form-label fw-bold">Nova senha: </label>
                <input type="password" class="form-control" id="nova-senha1" name="nova-senha1" placeholder="Digite sua senha" />
            </div>

            <div class="py-3 px-2 ">
                <label for="nova-senha2" class="form-label fw-bold">Confirme a senha: </label>
                <input type="password" class="form-control" id="nova-senha2" name="nova-senha2" placeholder="Confirme sua senha" />
            </div>

            <div class="form-field  px-2 ">
                <input type="checkbox" id="checkLabel" class="check" />
                <label for="checkLabel">Visualizar senha</label>
            </div>

            <div class="text-center">
                <button class="m-1  btn-solid theme-success" style="width: 250px" id="entrar" type="submit" name="submit">Confirmar</button>

                <a href="./menu.php" class="m-1  btn-solid theme-warning" style="width: 250px">Voltar</a>
            </div>

        </form>

        <?php

        if (count($erros_array) != 0) {

            foreach ($erros_array as $erro) {
                echo "<p class='p-3 my-3 fg-white bg-danger'>$erro</p>";
            }
            $erros_array = [];
        }

        ?>

    </main>
</body>

</html>
