<?php
session_start();

include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if ($_SESSION['acesso'] != ADMINISTRADOR) {
    header("Location: voltar:php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registo</title>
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
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">Registo</h5>
                        <form action="recebeCriaUtilizador.php" method="post">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="text" class="form-control" id="mail" placeholder="Insira o seu e-mail"
                                    name="mail" required>
                            </div>
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome de Utilizador</label>
                                <input type="text" class="form-control" id="email"
                                    placeholder="Insira o nome de utilizador" name="utilizador" required>
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="form-label">Password</label>
                                <input type="password" class="form-control" id="senha" name="password"
                                    placeholder="Insira a sua password" required>
                            </div>
                            <div class="mb-3">
                                <label for="telemovel" class="form-label">Telemóvel</label>
                                <input type="number" class="form-control" id="telemovel" name="telemovel"
                                    placeholder="Insira o seu nº de telemóvel" required>
                            </div>
                            <div class="mb-3">
                                <label for="morada" class="form-label">Morada</label>
                                <input type="text" class="form-control" id="morada" name="morada"
                                    placeholder="Insira a sua morada" required>
                            </div>
                            <div class="mb-3">
                                <label for="idade" class="form-label">Idade</label>
                                <input type="number" class="form-control" id="idade" name="idade"
                                    placeholder="Insira a sua idade" required min=18>
                            </div>
                            <div class="mb-3">
                                <label for="acesso" class="form-label">Acesso</label>
                                <select class="form-control" id="acesso" name="acesso" required>
                                    <option value="">Selecione o tipo de acesso</option>
                                    <option value="3">Aluno</option>
                                    <option value="1">Administrador</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Entrar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>