<?php
include('verifica_login.php');

/*
// REMOVER // // REMOVER //
echo  $_SESSION['id']  . "</br>";
echo  $_SESSION['nome']  . "</br>";
echo  $_SESSION['email']  . "</br>";
echo  $_SESSION['master']  . "</br>";
// REMOVER // // REMOVER //
*/
?>

<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>
    <link rel="stylesheet" href="./assets/css/menu.css">
    <title>Menu - Experiência Viva</title>
</head>

<body class="min-vh-100 d-flex  flex-column justify-content-center bg-subtle-info ">
    <div class="d-flex justify-content-center  ">
        <main class="bg-white p-5 border border-2 rounded-5 border-black">

            <div style="max-width: 200px" class="mx-auto  ">
                <img src="./assets/img/logo/logo600px.jpg" class="img-fluid rounded-circle" />
            </div>

            <h3 class="text-center">
                <?php
                echo 'Bem-vindo, ' . $_SESSION['nome'] . '!';
                ?>
            </h3>

            <div id="link-container" class="container d-flex flex-wrap gap-3 justify-content-evenly border border-1 border-black rounded-5 p-5 bg-subtle-info my-5">
                <a href="./colselect.php" class="border rounded-5 p-5 bg-white ">
                    <img class="  img-fluid" src="./assets/img/icons/cracha.png">
                    <div class="p-2"> Colaborador </div>
                </a>

                <a href="./locselect.php" class="border border-2  rounded-5 p-5 bg-white ">
                    <img class="  img-fluid" src="./assets/img/icons/local.png">
                    <div class="p-2"> Local </div>
                </a>

                <a href="./atiselect.php" class="border border-2  rounded-5 p-5 bg-white ">
                    <img class="img-fluid" src="./assets/img/icons/atividades.png">
                    <div class="p-2"> Atividade </div>
                </a>

                <a href="./parselect.php" class="border border-2  rounded-5 p-5 bg-white ">
                    <img class="  img-fluid" src="./assets/img/icons/pessoas.png">
                    <div class="p-2"> Participante </div>
                </a>

                <a href="" class="border border-2  rounded-5 p-5 bg-white ">
                    <img class="  img-fluid" src="./assets/img/icons/inscricao.png">
                    <div class="p-2"> Inscrição </div>
                </a>
            </div>

            <div class="container d-flex  justify-content-center gap-5">
                <a href="logout.php" class="btn-solid theme-danger">Logout</a>
                <a href="troca_senha.php" class="btn-solid theme-warning">Trocar senha</a>
            </div>

        </main>
    </div>
</body>

</html>
