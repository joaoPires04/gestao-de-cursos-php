<?php
session_start();

include("./ConstantesUsers.php");
include("../basedados/basedados.h");


$mail = $_SESSION['mail'];
$id = $_GET['id'];

if($_SESSION['acesso'] != ALUNO){
    header("Location: voltar.php");
    exit();
}

$sql = "SELECT nome FROM cursos WHERE id = $id";
$resultado = mysqli_query($conn, $sql);

if($resultado){
    $curso = mysqli_fetch_assoc($resultado);
    $nomeCurso = $curso['nome'];
}else{
    header("Location: aluno?mensagem=ErroInscricao");
}
?>

<!doctype html>
<html lang="pt">
    <head>
        <title>Fazer Inscrição</title>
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
                    <h1 class="text-center">Fazer Inscrição</h1>
                    <?php
                    echo "<p class='text-center'>Você ($mail) vai se inscrever no curso $nomeCurso</p>";
                    ?>
                    <p class="text-center">Tem certeza que deseja realizar uma inscrição?</p>
                    <div class="text-center">
                        <a href="fazerInscricao.php?id=<?php echo $id; ?>" class="btn btn-primary">Sim, realizar</a>
                        <a href="aluno.php" class="btn btn-secondary">Cancelar</a>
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