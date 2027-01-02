<?php

include('verifica_login.php');
include('connect.php');

include('dao/ColaboradorDAO.php');

$colaboradorDAO = new ColaboradorDAO($con);

$erros_array = [];
if (isset($_POST['submit'])) {

    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $master = trim($_POST['master']);
    $senha = trim($_POST['senha']);

    // REGRAS DE VALIDAÇÃO
    // validações  extra inicio

    if ($nome == "") {
        $erros_array[] = "O campo nome não pode estar vazio!";
    }

    if ($email == "") {
        $erros_array[] = "O campo email não pode estar vazio!";
    }

    if ($senha == "") {
        $erros_array[] = "O campo senha não pode estar vazio!";
    }


    $result = $colaboradorDAO->selectByEmail($email);

    if ($result) {
        $erros_array[] = "O email {$result->email} já está cadastrado!";
    }
    // validações  extra fim
    if (count($erros_array) == 0) {

        $colaborador = new Colaborador();
        $colaborador->nome = $nome;
        $colaborador->email = $email;
        $colaborador->master = $master;
        $colaborador->senha = password_hash($senha, PASSWORD_DEFAULT);

        $colaboradorInserido = $colaboradorDAO->insert($colaborador);

        if ($colaboradorInserido) {
            header('Location: colselect.php');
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
    <link rel="stylesheet" href="./assets/css/colinsert.css">
    <title>Inserir</title>
</head>

<body class=" container min-vh-100 d-flex flex-column   bg-subtle-info py-5 ">

    <header class="d-flex align-items-center justify-content-around p-5 mb-5 bg-white  border border-2 rounded-5 border-black ">
        <h2 class="text-center">Incluir usuário</h2>
    </header>

    <main>
        <div class="p-5 my-4 bg-white  border border-2 rounded-5 border-black
        d-flex flex-column align-items-center
        ">

            <form method="post">
                <div class="d-flex flex-column gap-5 align-items-center  ">
                    <div class="row g-3 align-items-center">
                        <div class="col-auto ">
                            <label for="nome" class="col-form-label ">NOME: </label>
                        </div>
                        <div class="col-auto">
                            <input value="" type="text" id="nome" name="nome" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="email" class="col-form-label">EMAIL: </label>
                        </div>
                        <div class="col-auto">
                            <input value="" type="email" id="email" name="email" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="senha" class="col-form-label">SENHA: </label>
                        </div>
                        <div class="col-auto">
                            <input value="" type="password" id="senha" name="senha" class="form-control">
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-auto">
                            <label for="opcao" class="col-form-label">MASTER: </label>
                        </div>
                        <div class="col-auto">
                            <select class="form-control" id="master" name="master">
                                <option value="S">SIM</option>
                                <option selected value="N">NÃO</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <button class="largura-botao btn-solid theme-success" type="submit" name="submit">Cadastrar</button>
                        <a class="largura-botao btn-solid theme-warning" href="./colselect.php">Voltar</a>

                    </div>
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

        </div>

    </main>

</body>

</html>
