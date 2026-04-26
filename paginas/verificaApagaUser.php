<?php
session_start();
include("./ConstantesUsers.php");


if($_SESSION['acesso'] != ADMINISTRADOR){
    header("Location: inicio.php?mensagem=AcessoInvalido");
    exit();
}
?>

<!doctype html>
<html lang="pt">
    <head>
        <title>Remover Utilizador</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />

        <style>
        /* Estilo para centralizar a caixa */
        .container-box {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        </style>

    </head>

        <body>
            <div class="container-box">
                <div class="container">
                    <h1 class="text-center">Remover Utilizador</h1>
                    <?php
                    $mail = $_GET['mail'];
                    echo "<p class='text-center'>O utilizador que vai remover tem o seguinte mail: $mail.</p>";
                    ?>
                    <p class="text-center">Tem certeza que deseja remover este utilizador?</p>
                    <div class="text-center">
                        <a href="removerUser.php?mail=<?php echo $mail; ?>" class="btn btn-primary">Sim, Remover Utilizador</a>
                        <a href="admin.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </div>
        </div>
            <script
                src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
                integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
                crossorigin="anonymous"
            ></script>
        </body>
</html>
