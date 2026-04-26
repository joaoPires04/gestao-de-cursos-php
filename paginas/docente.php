<?php
session_start();

include("./ConstantesUsers.php");
include("../basedados/basedados.h");

if(!($_SESSION['acesso'] == DOCENTE)){
    header("Location: voltar.php");
    exit();
}

if (isset($_GET['mensagem'])) {
    if ($_GET['mensagem'] == 'ErroEditar') {
        // Exibe um alerta a informar que não foi possível editar o utilizador
        echo "<script>alert('Não foi possível editar os dados do utilizador, tente novamente mais tarde!');</script>";
    }

    if ($_GET['mensagem'] == 'ErroCurso') {
        // Exibe um alerta a informar que não foi possível editar o utilizador
        echo "<script>alert('Não foi possível chegar ao seus cursos, tente novamente mais tarde!');</script>";
    }

    if($_GET['mensagem'] == 'ErroReverter'){
        //Exibe um alerta a informar que não foi posível reverter a inscrição
        echo "<script>aler('Não foi possivel realizar a reverção, tente novamente mais tarde');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerir Utilizadores</title>
    <!-- Incluindo o CSS do Bootstrap via CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Raleway', sans-serif;
        }

        .navbar {
            background-color: #212A31;
        }

        .navbar-brand {
            font-size: 1.5rem;
        }
        
        .card-img-top {
            height: 250px;
            width: auto;
        }

    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand mr-auto" href="logout.php">ESTLearn</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="gestaoPessoal.php">Gerir os meus dados</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="gestaoCursos.php">Gerir os meus cursos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="gerirInscricoes.php">Gerir Inscrições</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Sair</a>
                </li>
                </ul>
            </div>
        </div>
    </nav>


<div class="container mt-4">
    <h2>Estes são os seus cursos de formação de momento, <?php echo $_SESSION['nome']?></h2>
    <div class="row">
        <?php

        $mail = $_SESSION['mail']; // Armazena o email do docente em uma variável
        $sql = "SELECT * 
        FROM cursos 
        WHERE docente = '$mail' 
        AND estado = 1";

        // Executar a consulta
        $result = mysqli_query($conn, $sql);

        // Verificar se há resultados e exibi-los como cards
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="./<?php echo $row['imagem']?>" class="card-img-top" alt="Imagem do Curso">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $row['nome']; ?></h5>
                            <p class="card-text"><strong>Data de Início:</strong> <?php echo $row['data_inicio']; ?></p>
                            <p class="card-text"><strong>Data de Fim:</strong> <?php echo $row['data_fim']; ?></p>
                            <p class="card-text"><strong>Vagas:</strong> <?php echo $row['vagas']; ?></p>
                            <p class="card-text"><strong>Preço:</strong> <?php echo $row['preco']; ?>€</p>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='col'><p>Nenhum curso disponível.</p></div>";
        }
        ?>
    </div>
</div>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
