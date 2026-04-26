<?php
session_start();

include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if ($_SESSION['acesso'] != ADMINISTRADOR && $_SESSION['acesso'] != DOCENTE) {
    header("Location: voltar.php");
    exit();
}

if (isset($_GET['mensagem'])) {
    if ($_GET['mensagem'] == 'ErroAceitar') {
        echo "<script>alert('Não foi possível aceitar a inscrição, tente novamente mais tarde!');</script>";
    }
}

if ($_SESSION['acesso'] == DOCENTE) {
    $mailDocente = $_SESSION['mail'];

    if (!isset($_POST['min']) || !isset($_POST['max'])) {
        $sql = "SELECT cursos.nome, cursos.id, inscricoes.id, inscricoes.estado, inscricoes.aluno, utilizadores.idade, utilizadores.morada, utilizadores.telemovel
        FROM inscricoes 
        INNER JOIN cursos ON inscricoes.curso = cursos.id 
        INNER JOIN utilizadores ON inscricoes.aluno = utilizadores.mail 
        WHERE cursos.docente = '$mailDocente '
        AND cursos.estado = 1
        ORDER BY inscricoes.aluno ASC";

        $resultado = mysqli_query($conn, $sql);

        if (!$resultado) {
            header("Location: admin.php");
        }

    } else {
        $max = $_POST['max'];
        $min = $_POST['min'];

        $sql = "SELECT cursos.nome, cursos.id, inscricoes.id, inscricoes.estado, inscricoes.aluno, utilizadores.idade, utilizadores.morada, utilizadores.telemovel
        FROM inscricoes 
        INNER JOIN cursos ON inscricoes.curso = cursos.id 
        INNER JOIN utilizadores ON inscricoes.aluno = utilizadores.mail 
        WHERE utilizadores.idade > $min 
        AND utilizadores.idade < $max
        ORDER BY inscricoes.aluno ASC";

        $resultado = mysqli_query($conn, $sql);

        if (!$resultado) {
            echo "<script>alert('Não foi possivel realizar a procura, tente novamente mais tarde');</script>";
        }
    }

    $resultado = mysqli_query($conn, $sql);

    if (!$resultado) {
        header("Location: docente.php");
    }
} else if ($_SESSION['acesso'] == ADMINISTRADOR) {

    if (!isset($_POST['min']) || !isset($_POST['max'])) {
        $sql = "SELECT cursos.nome, cursos.id, inscricoes.id, inscricoes.estado, inscricoes.aluno, utilizadores.idade, utilizadores.morada, utilizadores.telemovel
            FROM inscricoes 
            INNER JOIN cursos ON inscricoes.curso = cursos.id 
            INNER JOIN utilizadores ON inscricoes.aluno = utilizadores.mail 
            ORDER BY inscricoes.aluno DESC";

        $resultado = mysqli_query($conn, $sql);

        if (!$resultado) {
            header("Location: admin.php");
        }
    } else {
        $max = $_POST['max'];
        $min = $_POST['min'];

        $sql = "SELECT cursos.nome, cursos.id, inscricoes.id, inscricoes.estado, inscricoes.aluno, utilizadores.idade, utilizadores.morada, utilizadores.telemovel
        FROM inscricoes 
        INNER JOIN cursos ON inscricoes.curso = cursos.id 
        INNER JOIN utilizadores ON inscricoes.aluno = utilizadores.mail 
        WHERE utilizadores.idade > $min AND utilizadores.idade < $max
        ORDER BY inscricoes.aluno DESC";

        $resultado = mysqli_query($conn, $sql);

        if (!$resultado) {
            echo "<script>alert('Não foi possivel realizar a procura, tente novamente mais tarde');</script>";
        }
    }

}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerir Inscrições</title>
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
                        <a class="nav-link" href=<?php
                        if ($_SESSION['acesso'] == ADMINISTRADOR) {
                            echo "admin.php";
                        }
                        if ($_SESSION['acesso'] == DOCENTE) {
                            echo "docente.php";
                        }
                        ?>>Voltar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php if ($_SESSION['acesso'] == DOCENTE || $_SESSION['acesso'] == ADMINISTRADOR) { ?>
        <div class="container mt-3">
            <strong style="font-size: 30px;">Gestão das inscrições nos seus cursos de formação</strong>
        </div>

        <div class="container mt-2">
            <div class="card">
                <div class="card-header">
                    <h3>Filtrar Inscrições</h3>
                </div>
                <div class="card-body">
                    <form action="gerirInscricoes.php" method="POST">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="idadeMinima">Idade Mínima</label>
                                <input type="number" class="form-control" id="idadeMinima" name="min"
                                    placeholder="Digite a idade mínima" value="0" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="idadeMaxima">Idade Máxima</label>
                                <input type="number" class="form-control" id="idadeMaxima" name="max"
                                    placeholder="Digite a idade máxima" value="100" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Filtrar</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="container mt-3">
            <table class="table">
                <thead>
                    <tr>
                        <th>Curso</th>
                        <th>ID da Inscrição</th>
                        <th>Estado</th>
                        <th>Aluno</th>
                        <th>Telémovel</th>
                        <th>Morada</th>
                        <th>Idade</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($resultado)) { ?>
                        <tr>
                            <td><?php echo $row['nome']; ?></td>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <?php
                                switch ($row['estado']) {
                                    case 1:
                                        echo "Aprovada";
                                        break;
                                    case 0:
                                        echo "Há espera de aprovação";
                                        break;
                                    case -1:
                                        echo "Apagada";
                                        break;
                                    default:
                                        echo "Desconhecida";
                                        break;
                                }
                                ?>
                            </td>
                            <td><?php echo $row['aluno']; ?></td>
                            <td><?php echo $row['telemovel'] ?></td>
                            <td><?php echo $row['morada'] ?></td>
                            <td><?php echo $row['idade'] ?></td>
                            <td>
                                <?php
                                if ($row['estado'] == 0) {
                                    echo '<a href="verificaAceitarInscricao.php?id=' . $row['id'] . '&mail=' . $row['aluno'] . '" class="btn btn-success mr-1">Aceitar</a>';
                                    echo '<a href="verificaApagarInscricao.php?id=' . $row['id'] . '" class="btn btn-danger mr-1">Apagar</a>';
                                    echo '<a href="verificaEditarInscricao.php?id=' . $row['id'] . '" class="btn btn-primary mr-1">Editar</a>';
                                }

                                if ($row['estado'] == -1) {
                                    echo '<div class="alert alert-danger" role="alert">
                                                  A inscrição foi apagada. 
                                                  <a href="reverteRemocao.php?id=' . $row['id'] . '">Reverter</a>
                                              </div>';
                                }

                                if ($row['estado'] == 1) {
                                    echo '<div class="alert alert-success" role="alert">
                                                A inscrição foi aceite.
                                              </div>';
                                }
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>

    <div class="container mt-3">
        <div class="row">
            <div class="col-md-12 text-center">
                <h3>Pode também inscrever um Utilizador à sua escolha<h3>
                        <a href="escolherAluno.php" class="btn btn-primary">Inscrever um Utilizador</a>
            </div>
        </div>
    </div>


</body>

</html>