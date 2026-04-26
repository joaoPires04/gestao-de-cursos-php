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

if (isset($_GET["idCurso"])) {
    $idCurso = $_GET["idCurso"];
}

$sql = "SELECT * FROM aulas WHERE id = $id";
$resultado = mysqli_query($conn, $sql);

if (mysqli_num_rows($resultado) == 0) {
    header("Location: gerirAulas?id=$idCurso");
    exit();
} else {
    $aula = mysqli_fetch_assoc($resultado);
}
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
                        <a href="gerirAulas.php?id=<?php echo $idCurso; ?>" class="nav-link">Voltar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">Criar Aula</h5>
                        <form action="editarAula.php?id=<?php echo $id; ?>" method="post">
                            <div class="mb-3">
                                <label for="curso" class="form-label">Curso</label>
                                <input type="number" class="form-control" id="curso" name="curso"
                                    value="<?php echo $idCurso; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="hora" class="form-label">Hora de início (Todas as aulas têm duração de
                                    2h)</label>
                                <select id="hora" name="hora" class="form-control" required>
                                    <option value="8:00" <?php
                                    if ($aula["hora"] == "8:00")
                                        echo "selected"; ?>>8:00
                                    </option>
                                    <option value="9:00" <?php
                                    if ($aula["hora"] == "9:00")
                                        echo "selected"; ?>>9:00
                                    </option>
                                    <option value="10:00" <?php
                                    if ($aula["hora"] == "10:00")
                                        echo "selected"; ?>>10:00
                                    </option>
                                    <option value="11:00" <?php
                                    if ($aula["hora"] == "11:00")
                                        echo "selected"; ?>>11:00
                                    </option>
                                    <option value="12:00" <?php
                                    if ($aula["hora"] == "12:00")
                                        echo "selected"; ?>>12:00
                                    </option>
                                    <option value="15:00" <?php
                                    if ($aula["hora"] == "15:00")
                                        echo "selected"; ?>>15:00
                                    </option>
                                    <option value="16:00" <?php
                                    if ($aula["hora"] == "16:00")
                                        echo "selected"; ?>>16:00
                                    </option>
                                    <option value="17:00" <?php
                                    if ($aula["hora"] == "17:00")
                                        echo "selected"; ?>>17:00
                                    </option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="dia" class="form-label">Dia</label>
                                <select id="dia" name="dia" class="form-control" required>
                                    <option value="1" <?php if ($aula["dia"] == "1")
                                        echo "selected"; ?>>Segunda-Feira
                                    </option>
                                    <option value="2" <?php if ($aula["dia"] == "2")
                                        echo "selected"; ?>>Terça-Feira
                                    </option>
                                    <option value="3" <?php if ($aula["dia"] == "3")
                                        echo "selected"; ?>>Quarta-Feira
                                    </option>
                                    <option value="4" <?php if ($aula["dia"] == "4")
                                        echo "selected"; ?>>Quinta-Feira
                                    </option>
                                    <option value="5" <?php if ($aula["dia"] == "5")
                                        echo "selected"; ?>>Sexta-Feira
                                    </option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="sala" class="form-label">Sala</label>
                                <input type="number" class="form-control" id="sala" name="sala"
                                    placeholder="Insira a sala, tendo em conta que apenas existem 20" required min=1
                                    max=20 value="<?php echo $aula["sala"] ?>">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Editar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>