<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if (!($_SESSION['acesso'] == ADMINISTRADOR || $_SESSION['acesso'] == DOCENTE)) {
    header("Location: voltar.php");
    exit();
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];
}

$sqlNomeCurso = "SELECT * FROM cursos WHERE id = $id";
$resultadoNomeCurso = mysqli_query($conn, $sqlNomeCurso);
$curso = mysqli_fetch_assoc($resultadoNomeCurso);
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Aulas</title>
    <!-- Incluindo o CSS do Bootstrap via CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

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
                        <a href="gestaoCursos.php" class="nav-link">Voltar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        <h1>Estas são as aulas do curso <?php echo $curso["nome"]; ?></h1>
    </div>

    <div class="container mt-3">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Hora</th>
                        <th>Dia da semana</th>
                        <th>Sala</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM aulas WHERE curso = $id AND estado != 0 ORDER BY dia ASC";
                    $resultado = mysqli_query($conn, $sql);

                    while ($row = mysqli_fetch_assoc($resultado)) { ?>
                        <tr>
                            <td><?php echo $row["hora"]; ?></td>
                            <td><?php echo traduzirDias($row["dia"]); ?></td>
                            <td><?php echo $row["sala"]; ?></td>
                            <td>
                                <a href="verificaApagarAula.php?id=<?php echo $row['id']; ?>&idCurso=<?php echo $id; ?>"
                                    class="btn btn-danger">Apagar</a>
                            </td>

                            <td>
                                <a href="verificaEditarAula.php?id=<?php echo $row['id']; ?>&idCurso=<?php echo $id; ?>"
                                    class="btn btn-info">
                                    Editar
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="container mt-3">
        <a href="recebeAdicionarAula.php?idCurso=<?php echo $id; ?>" class="btn btn-success">
            Adicionar uma nova aula
        </a>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>