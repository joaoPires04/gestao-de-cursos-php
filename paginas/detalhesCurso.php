<?php
session_start();

include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if ($_SESSION['acesso'] != ALUNO) {
    header("Location: inicio.php?mensagem=AcessoInvalido");
    exit();
}

$id = $_GET['id'];

$sqlAulas = "SELECT * FROM aulas WHERE curso = $id ORDER BY dia ASC";
$resultadoAulas = mysqli_query($conn, $sqlAulas);

if (!$resultadoAulas) {
    header("Location: aluno.php?mensagem=ErroCurso");
    exit();
}

$sqlCurso = "SELECT * FROM cursos WHERE id = $id";
$resultadoCurso = mysqli_query($conn, $sqlCurso);

if ($resultadoCurso) {
    $curso = mysqli_fetch_assoc($resultadoCurso);
} else {
    header("Location: aluno.php?mensagem=ErroCurso");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $curso['nome'] ?></title>
    <!-- Incluindo o CSS do Bootstrap via CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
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

    <div class="container mt-4">
        <h2 class="mb-2">Informações do curso</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="row no-gutters">
                        <div class="col-md-7">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $curso['nome']; ?></h5>
                                <p class="card-text"><strong>Docente:</strong> <?php echo $curso['docente']; ?></p>
                                <p class="card-text"><strong>Data de Início:</strong>
                                    <?php echo $curso['data_inicio']; ?></p>
                                <p class="card-text"><strong>Data de Fim:</strong> <?php echo $curso['data_fim']; ?></p>
                                <p class="card-text"><strong>Vagas:</strong> <?php echo $curso['vagas']; ?> pessoas</p>
                                <p class="card-text"><strong>Preço:</strong> <?php echo $curso['preco']; ?>€</p>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-center justify-content-center">
                            <img src="./<?php echo $curso['imagem']; ?>" class="card-img mr-5" alt="Imagem do Curso">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-3">
        <h2>Aulas do Curso (todas têm duração de 2h)</h2>
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Hora</th>
                    <th>Dia</th>
                    <th>Sala</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($aula = mysqli_fetch_assoc($resultadoAulas)) {
                    echo "<tr>";
                    echo "<td>" . $aula['hora'] . "</td>";
                    echo "<td>" . traduzirDias($aula['dia']) . "</td>";
                    echo "<td>" . $aula['sala'] . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                Materiais Necessários
            </div>
            <div class="card-body">
                <p class="card-text">Para as aulas é aconselhado levar os seguintes materiais</p>
                <ul class="list-group">
                    <li class="list-group-item">Portátil ou caderno</li>
                    <li class="list-group-item">Material de escrita</li>
                    <li class="list-group-item">Livro aconselhado pelo docente em aulas</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container mt-2">
        <div class="alert alert-warning" role="alert">
            <h4 class="alert-heading">Aviso de Pontualidade e Assiduidade</h4>
            <p>Caros alunos,</p>
            <p>É importante ressaltar a importância da pontualidade e assiduidade nestas aulas</p>
            <hr>
            <p class="mb-0">Por favor, cheguem às aulas no horário estabelecido</p>
        </div>
    </div>

</body>

</html>