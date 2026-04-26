<?php
session_start();

include("./ConstantesUsers.php");
include("../basedados/basedados.h");

if($_SESSION['acesso'] == UTILIZADOR_APAGADO){
    header("Location: voltar.php");
    exit();
}

$mail = $_SESSION['mail'];
$sql = "SELECT * FROM utilizadores WHERE mail = '$mail'";

$resultado = mysqli_query($conn, $sql);

if(mysqli_num_rows($resultado) == 0){
    switch($_SESSION['acesso']){
        case ADMINISTRADOR:
            header("Location: admin.php");
            break;
        case DOCENTE:
            header("Location: docente.php");
        case ALUNO:
            header("Location: aluno.php");
            break;
        default:
            header("Location: inicio.php");
            break;
    }  
}else{
    $utilizador = mysqli_fetch_assoc($resultado);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerir Dados</title>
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
                    <a href="
                        <?php
                            //Lógica para o processamemto do botão 
                            // voltar ir para a página inicial de cada um dos perfis
                           switch($_SESSION['acesso']){
                            case ADMINISTRADOR:
                                echo "admin.php";
                                break;
                            case DOCENTE:
                                echo "docente.php";
                                break;
                            case ALUNO:
                                echo "aluno.php";
                                break;
                            default:
                                echo "inicio.php";
                                break;
                           } 
                        ?>
                    " class="nav-link">Voltar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Sair</a>
                </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Editar os meus dados</h1>
        <form action="alteraDadosPessoais.php?mailAntigo=<?php echo $utilizador['mail'] ?>" method="post">
            <div class="mb-3">
                <label for="id" class="form-label">Mail:</label>
                <input type="text" class="form-control" id="mail" name="mail" value="<?php echo $utilizador['mail']; ?>">
            </div>
            <div class="mb-3">
                <label for="id" class="form-label">Nome de Utilizador:</label>
                <input type="text" class="form-control" id="nome" name="nome" value="<?php echo $utilizador['nomeUtilizador']; ?>">
            </div>
            <div class="mb-3">
                <label for="id" class="form-label">Telemóvel:</label>
                <input type="number" class="form-control" id="telemovel" name="telemovel" value="<?php echo $utilizador['telemovel']; ?>">
            </div>
            <div class="mb-3">
                <label for="id" class="form-label">Morada:</label>
                <input type="text" class="form-control" id="id" name="morada" value="<?php echo $utilizador['morada']; ?>">
            </div>
            <div class="mb-3">
                <label for="id" class="form-label">Idade:</label>
                <input type="text" class="form-control" id="id" name="idade" value="<?php echo $utilizador['idade']; ?>">
            </div>
            <div class="mb-3">
                <label for="id" class="form-label">Password:</label>
                <input type="text" class="form-control" id="password" name="password" value="<?php echo $utilizador['password']; ?>">
            </div>
            <button type="submit" class="btn btn-primary">Atualizar Informações</button>
        </form>
    </div>

    
    






    </body>

<html>
