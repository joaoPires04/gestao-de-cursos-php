<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if ($_SESSION['acesso'] != ADMINISTRADOR) {
    header("Location: voltar.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Curso</title>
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
                        <a class="nav-link" href="gestaoCursos.php">Voltar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Criar novo curso</h1>
        <form method="post" action="novoCurso.php">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome:</label>
                <input type="text" class="form-control" id="nome" name="nome" required>
            </div>
            <div class="mb-3">
                <label for="docente" class="form-label" required>Docente:</label>
                <select class="form-select" id="docente" name="docente">
                    <?php
                    // Vai buscar todos os docentes
                    $sql = "SELECT mail FROM utilizadores WHERE acesso = 2";
                    $result = mysqli_query($conn, $sql);
                    // Caso haja docentes
                    if (mysqli_num_rows($result) > 0) {
                        //Enquanto houver docentes
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Caso o docente do curso que estamos a editar seja o mesmo que vemos na tabela
                            // então quer dizer que esse é o docente do curso logo será o pré-selecionado
                            $selected = ($curso['docente'] == $row['mail']) ? "selected" : "";
                            echo "<option value='" . $row['mail'] . "' $selected>" . $row['mail'] . "</option>";
                        }
                    } else {
                        echo "<option value=''>Nenhum docente disponível</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="dataInicio" class="form-label">Data de início:</label>
                <input type="date" class="form-control" id="data_inicio" name="data_inicio"
                    value="<?php echo $curso['data_inicio']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="dataFim" class="form-label">Data de fim:</label>
                <input type="date" class="form-control" id="data_fim" name="data_fim"
                    value="<?php echo $curso['data_fim']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="vagas" class="form-label">Vagas:</label>
                <input type="number" class="form-control" id="vagas" name="vagas" required>
            </div>
            <div class="mb-3">
                <label for="preco" class="form-label">Preço:</label>
                <input type="float" class="form-control" id="preco" name="preco" required>
            </div>
            <div class="mb-3">
                <label for="imagem" class="form-label">Imagem:</label>
                <div>
                    <input type="radio" id="imagem1" name="imagem" value="agronomia.jpg" required>
                    <label for="imagem1">Agronomia</label>
                </div>
                <div>
                    <input type="radio" id="imagem2" name="imagem" value="cozinha.jpg">
                    <label for="imagem2">Cozinha</label>
                </div>
                <div>
                    <input type="radio" id="imagem3" name="imagem" value="informatica.jpg">
                    <label for="imagem3">Informática</label>
                </div>
                <div>
                    <input type="radio" id="imagem4" name="imagem" value="mecanica.jpeg">
                    <label for="imagem4">Mecânica</label>
                </div>
                <div>
                    <input type="radio" id="imagem5" name="imagem" value="php.png">
                    <label for="imagem5">PHP</label>
                </div>
                <div>
                    <input type="radio" id="imagem6" name="imagem" value="canalizador.jpg">
                    <label for="imagem6">Canalizador</label>
                </div>
                <div>
                    <input type="radio" id="imagem7" name="imagem" value="carpintaria.jpg">
                    <label for="imagem7">Carpintaria</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Criar</button>
            <a href="gestaoCursos.php" class="btn btn-secondary">Cancelar</a><br><br>
        </form>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>