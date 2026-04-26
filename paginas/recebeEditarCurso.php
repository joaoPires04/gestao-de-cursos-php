<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");


if (!($_SESSION['acesso'] == ADMINISTRADOR || $_SESSION['acesso'] == DOCENTE)) {
    header("Location: voltar.php");
    exit();
}

if (isset($_GET['mensagem'])) {
    if ($_GET['mensagem'] == 'ErroID') {
        echo "<script>alert('Não foi possível chegar ao id do curso, tente novamente mais tarde!');</script>";
    }
    if ($_GET['mensagem'] == 'ErroApagar') {
        echo "<script>alert('Não foi possível apagar o curso, tente novamente mais tarde!');</script>";
    }
}

if (!isset($_GET['id'])) {
    header("Location: gestaoCursos.php?mensagem=SemID");
    exit();
} else {
    $id = $_GET['id'];

    $sql = "SELECT * FROM cursos WHERE id = $id";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) == 0) {
        header("Location: gestaoCursos.php?mensagem=SemID");
        exit();
    } else {
        $curso = mysqli_fetch_assoc($resultado);
    }
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Curso</title>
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
        <h1>Editar Curso</h1>
        <form method="post" action="editarCurso.php">
            <div class="mb-3">
                <label for="id" class="form-label">ID:</label>
                <input type="number" class="form-control" id="id" name="id" value="<?php echo $id; ?>">
            </div>
            <div class="mb-3">
                <label for="nome" class="form-label">Nome:</label>
                <input type="text" class="form-control" id="nome" name="nome" value="<?php echo $curso['nome']; ?>">
            </div>

            <?php
            //Apenas o administrador poderá alterar o docente da cada curso
            if ($_SESSION['acesso'] == ADMINISTRADOR) {
                ?>
                <div class="mb-3">
                    <label for="docente" class="form-label">Docente:</label>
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
                        mysqli_close($conn);
                        ?>
                    </select>
                </div>
                <?php
            } else {
                ?>
                <div class="mb-3">
                    <label for="docente" class="form-label">Docente:</label>
                    <select class="form-select" id="docente" name="docente">
                        <option value="<?php echo $_SESSION['mail'] ?>"><?php echo $_SESSION['mail'] ?></option>
                        <?php
            }
            ?>
                    <div class="mb-3">
                        <label for="dataInicio" class="form-label">Data de início:</label>
                        <input type="date" class="form-control" id="data_inicio" name="data_inicio"
                            value="<?php echo $curso['data_inicio']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="dataFim" class="form-label">Data de fim:</label>
                        <input type="date" class="form-control" id="data_fim" name="data_fim"
                            value="<?php echo $curso['data_fim']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="vagas" class="form-label">Vagas:</label>
                        <input type="number" class="form-control" id="vagas" name="vagas"
                            value="<?php echo $curso['vagas']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="preco" class="form-label">Preço:</label>
                        <input type="float" class="form-control" id="preco" name="preco"
                            value="<?php echo $curso['preco']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="imagem" class="form-label">Imagem:</label>
                        <input type="text" class="form-control" id="imagem" name="imagem"
                            value="<?php echo $curso['imagem']; ?>">
                    </div>

                    <button type="submit" class="btn btn-primary">Atualizar</button>
                    <?php
                    if ($_SESSION['acesso'] == ADMINISTRADOR && $curso['estado'] == 1) {
                        ?>
                        <a href="verificaEliminarCurso.php?id=<?php echo $id; ?>" class="btn btn-danger">Eliminar Curso</a>
                        <?php
                    } else if ($_SESSION['acesso'] == ADMINISTRADOR && $curso['estado'] == 0) {
                        ?>
                            <a href="ativaCurso.php?id=<?php echo $id; ?>" class="btn btn-success">Ativar Curso</a>
                        <?php
                    }
                    ?>
                    <a href="gestaoCursos.php" class="btn btn-secondary">Cancelar</a><br><br>
        </form>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>