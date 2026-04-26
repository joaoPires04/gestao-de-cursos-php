<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");


if ($_SESSION['acesso'] != ADMINISTRADOR && $_SESSION['acesso'] != DOCENTE) {
    header("Location: inicio.php?mensagem=AcessoInvalido");
    exit();
}


if (!isset($_GET['id']) && !isset($_GET['mail'])) {
    header("Location: gerirInscricoes.php?mensagem=ErroAceitar");
    exit();
} else {
    $id = $_GET['id'];
    $mail = $_GET['mail'];
}

$sqlIdCurso = "SELECT curso FROM inscricoes WHERE id = $id";

$resultadoid = mysqli_query($conn, $sqlIdCurso);

if ($resultadoid) {
    if (mysqli_num_rows($resultadoid) > 0) {
        $row = mysqli_fetch_assoc($resultadoid);
        $idCurso = $row['curso'];
    }
}

?>

<!doctype html>
<html lang="pt">

<head>
    <title>Aceitar Inscrição</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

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
            <h1 class="text-center">Aceitar Inscrição</h1>
            <?php
            echo "<p class='text-center'>A inscrição que vai aceitar tem id: $id.</p>";
            ?>
            <p class="text-center">Tem certeza que deseja deseja aceitar?</p>
            <div class="text-center">
                <a href="aceitarInscricao.php?id=<?php echo $id; ?>&mail=<?php echo $mail; ?>"
                    class="btn btn-primary">Sim, Aceitar Inscrição</a>
                <a href="gerirInscricoes.php?id=<?php echo $idCurso; ?>" class="btn btn-secondary">Cancelar</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>