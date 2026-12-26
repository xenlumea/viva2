<?php
session_start();
 
?>

<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>
    <title>Experiência Viva</title>
</head>

<body class="container min-vh-100 d-flex flex-column pt-3 bg-subtle-info ">

    <main class="container my-auto d-flex flex-column  align-items-center justify-content-center  bg-white w-fit border border-2 rounded-5 border-black py-5">

        <div style="max-width: 300px" class="mx-auto">
            <img src="./assets/img/logo/logo600px.jpg" class="img-fluid rounded-circle" />
        </div>

        <div class="py-3">
            <?php
            if (isset($_SESSION['nao_autenticado'])) {
                echo ('
                <div class="alert">
                     <p>ERRO: Usuário ou senha inválidos</p>
                 </div>');
            }
            unset($_SESSION['nao_autenticado']);

            ?>
        </div>

        <form action="login.php" method="post" style="min-width: 600px" class="p-4 d-flex flex-column gap-4  rounded-4">

            <div class="py-3 px-2 rounded-5 bg-subtle-info ">
                <label for="email" class="form-label  fw-bold">Email: </label>
                <input autofocus type="email" class="form-control" id="email" name="email" placeholder="Digite seu email: email@exemplo.com" />
            </div>

            <div class="py-3 px-2  rounded-5 bg-subtle-info ">
                <label for="senha" class="form-label fw-bold">Senha: </label>
                <input type="password" class="form-control" id="senha" name="senha" placeholder="Digite sua senha" />

            </div>

            <div class="text-center">
                <button class="m-1  btn-solid theme-success" style="width: 250px" id="entrar" type="submit" name="submit">Conectar</button>
            </div>
        </form>

    </main>

</body>

</html>
