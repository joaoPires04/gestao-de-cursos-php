<?php
session_start();
include ("../basedados/basedados.h");
include ("./ConstantesUsers.php");

if (!($_SESSION['acesso'] == ADMINISTRADOR || $_SESSION['acesso'] == DOCENTE)) {
    header("Location: voltar.php");
    exit();
}



if (isset($_GET["email"])) {
    $email = $_GET["email"];
} else {
    header("Location: escolherAluno.php");
    exit();
}

$sqlCursos = "SELECT id, nome FROM cursos";
$resultadoCursos = mysqli_query($conn, $sqlCursos);
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrever Aluno</title>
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
                        <a class="nav-link" href="gerirInscricoes.php">Voltar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        <strong style="font-size: 30px;">Selecionar Curso para <?php echo htmlspecialchars($email); ?></strong>
    </div>

    <div class="container mt-3">
        <form action="fazInscricao.php?mail=<?php echo $email; ?>" method="POST">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <div class="form-group">
                <label for="curso">Escolha o Curso:</label>
                <select class="form-control" id="curso" name="curso">
                    <?php
                    if (mysqli_num_rows($resultadoCursos) > 0) {
                        while ($rowCursos = mysqli_fetch_assoc($resultadoCursos)) {
                            $idCurso = $rowCursos["id"];
                            $nomeCurso = $rowCursos["nome"];
                            echo "<option value=\"" . $idCurso . "\">" . $nomeCurso . "</option>";
                        }
                    } else {
                        echo "<option value=\"\">Nenhum curso disponível</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Inscrever Aluno</button>
        </form>
    </div>
</body>

</html>