<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if (!($_SESSION['acesso'] == ADMINISTRADOR || $_SESSION['acesso'] == DOCENTE)) {
    header("Location: voltar.php");
    exit();
}

if (isset($_GET["idCurso"])) {
    $id = $_GET["idCurso"];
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
                        <a href="gerirAulas.php?id=<?php echo $id; ?>" class="nav-link">Voltar</a>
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
                        <form action="recebeNovaAula.php" method="post">
                            <div class="mb-3">
                                <label for="curso" class="form-label">Curso</label>
                                <input type="number" class="form-control" id="curso" name="curso"
                                    value="<?php echo $id; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="hora" class="form-label">
                                    Hora de início (Todas as aulas têm duração de 2h)
                                </label>
                                <select id="hora" name="hora" class="form-control" required>
                                    <option value="8:00">8:00</option>
                                    <option value="9:00">9:00</option>
                                    <option value="10:00">10:00</option>
                                    <option value="11:00">11:00</option>
                                    <option value="12:00">12:00</option>
                                    <option value="15:00">15:00</option>
                                    <option value="16:00">16:00</option>
                                    <option value="17:00">17:00</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="hora" class="form-label">
                                    Dia
                                </label>
                                <select id="dia" name="dia" class="form-control" required>
                                    <option value="1">Segunda-Feira</option>
                                    <option value="2">Terça-Feira</option>
                                    <option value="3">Quarta-Feira</option>
                                    <option value="4">Quinta-Feira</option>
                                    <option value="5">Sexta-Feira</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="sala" class="form-label">Sala</label>
                                <input type="number" class="form-control" id="sala" name="sala"
                                    placeholder="Insira a sala, tendo em conta que apenas existem 20" required min=1
                                    max=20 required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Criar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>