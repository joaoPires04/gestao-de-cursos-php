<?php
session_start();

include("./ConstantesUsers.php");
include("../basedados/basedados.h");

if($_SESSION['acesso'] != ALUNO){
    exit();
    header("Location: inicio.php?mensagem=AcessoInvalido");
}

if(isset($_GET['mensagem'])) {

    if($_GET['mensagem'] == 'ErroCancelar') {
        echo "<script>alert('Não foi possível cancelar a inscrição, tente novamente mais tarde!');</script>";
    }
}

$mail = $_SESSION['mail'];

$sql = "SELECT inscricoes.id, cursos.nome, inscricoes.estado 
        FROM inscricoes 
        INNER JOIN cursos ON inscricoes.curso = cursos.id
        WHERE aluno = '$mail'";

$resultado = mysqli_query($conn, $sql);


if(!$resultado)
    header("Location: aluno.php?mensagem=ErroInscricoes");

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>As minhas inscrições</title>
    <!-- Bootstrap e tipo de letra -->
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
                    <a class="nav-link" href="aluno.php">Voltar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Sair</a>
                </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        <strong style="font-size: 30px;">Estas são as suas inscrições</strong>
    </div>


    <div class="container mt-5">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome do curso</th>
                    <th>Estado</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)) { ?>
                    <?php if($row['estado'] != -1){?>
                    <tr>
                        <td><?php echo $row['id']?></td>
                        <td><?php echo $row['nome']?></td>
                        <td>
                            <?php
                                switch ($row['estado']) {
                                    case 1:
                                        echo "Aprovada";
                                        break;
                                    case 0:
                                        echo "Há espera de aprovação";
                                        break;
                                    case -1:
                                        echo "Apagada";
                                        break;
                                    default:
                                        echo "Desconhecida";
                                        break;
                                }
                            ?>
                        </td>
                        <td>
                            <?php 
                                if($row['estado'] == 0){
                                    echo '<a href="verificaCancelarInscricao.php?id=' . $row['id'] . '" class="btn btn-danger">Cancelar</a>';
                                }
                                if($row['estado'] == 1){
                                    echo '<div class="alert alert-success" role="alert">
                                            A inscrição foi aceite.
                                          </div>';
                                }
                            ?>
                        </td>
                    </tr>
                    <?php } ?>
                <?php } ?>
            </tbody>
        </table>
    </div>
    </body>
<html>
