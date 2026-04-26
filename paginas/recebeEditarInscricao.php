<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if ($_SESSION['acesso'] != ADMINISTRADOR && $_SESSION['acesso'] != DOCENTE) {
    header("Location: voltar.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: voltar.php");
    exit();
} else {
    $id = $_GET['id'];

    $sql = "SELECT * FROM inscricoes WHERE id = '$id'";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) == 0) {
        header("Location: voltar.php");
        exit();
    } else {
        $inscricao = mysqli_fetch_assoc($resultado);
    }

    $sqlCursos = "SELECT id, nome FROM cursos";  // Aqui, adicionamos a seleção do id do curso
    $resultadoCursos = mysqli_query($conn, $sqlCursos);
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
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
                        <a class="nav-link" href="voltar.php">Voltar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Editar Informação</h1>
        <form method="post" action="editarInscricao.php?id=<?php echo $id; ?>">
            <div class="mb-3">
                <label for="mail" class="form-label">Aluno:</label>
                <input type="text" class="form-control" id="mail" name="aluno"
                    value="<?php echo $inscricao['aluno']; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="curso" class="form-label">Curso:</label>
                <select class="form-control" id="curso" name="curso">
                    <?php
                    if (mysqli_num_rows($resultadoCursos) > 0) {
                        while ($rowCursos = mysqli_fetch_assoc($resultadoCursos)) {
                            $idCurso = $rowCursos["id"];
                            $nomeCurso = $rowCursos["nome"];

                            echo "<option value=\"$idCurso\"";
                            if ($idCurso == $inscricao["curso"]) {
                                echo " selected";
                            }
                            echo ">$nomeCurso</option>";
                        }
                    } else {
                        echo "<option value=\"\">Nenhum curso disponível</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Atualizar</button>
            <a href="voltar.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

    <!-- Inclua o JavaScript do Bootstrap (opcional, dependendo dos componentes usados) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>