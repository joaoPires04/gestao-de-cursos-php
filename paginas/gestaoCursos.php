<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if (!($_SESSION['acesso'] == ADMINISTRADOR || $_SESSION['acesso'] == DOCENTE)) {
    header("Location: voltar.php");
    exit();
}

if (isset($_GET['mensagem'])) {
    if ($_GET['mensagem'] == 'SemID') {
        // Exibe um alerta a informar que não conseguiu chegar ao ID do curso
        echo "<script>alert('Não fou possível obter o curso!');</script>";
    }
    if ($_GET['mensagem'] == 'ErroCriar') {
        // Exibe um alerta a informar que não conseguiu chegar ao ID do curso
        echo "<script>alert('Não fou possível criar o curso!');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Cursos</title>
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
                        <a href=<?php
                        if ($_SESSION['acesso'] == ADMINISTRADOR)
                            echo "admin.php";
                        else
                            echo "docente.php";
                        ?> class="nav-link">Voltar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        <strong style="font-size: 30px;">Gestão dos cursos de formação</strong><br>
    </div>

    <?php if ($_SESSION['acesso'] == ADMINISTRADOR) { ?>
        <div class="container mt-3">
            <a href="recebeCriarCurso.php" class="btn btn-success mt-2">Criar Curso</a>
        </div>
    <?php } ?>

    <?php
    // Consulta para obter todos os cursos
    if ($_SESSION['acesso'] == ADMINISTRADOR) {
        $sql = "SELECT * FROM cursos";
    } else if ($_SESSION['acesso'] == DOCENTE) {
        $mail = $_SESSION['mail']; // Armazena o email do docente em uma variável
        $sql = "SELECT * FROM cursos WHERE docente = '$mail' AND estado = 1";
    }

    $resultado = mysqli_query($conn, $sql);

    // Verificar se há resultados e exibi-los em uma tabela
    if (mysqli_num_rows($resultado) > 0) {
        ?>

        <div class="container mt-5">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <?php
                        if ($_SESSION['acesso'] == ADMINISTRADOR) {
                            echo "<th>Docente</th>";
                        }
                        ?>
                        <?php
                        if ($_SESSION['acesso'] == ADMINISTRADOR) {
                            echo "<th>Estado</th>";
                        }
                        ?>
                        <th>Data de Início</th>
                        <th>Data de Fim</th>
                        <th>Vagas</th>
                        <th>Preço</th>
                        <th>Imagem</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($resultado)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['nome']; ?></td>
                            <?php
                            if ($_SESSION['acesso'] == ADMINISTRADOR) {
                                echo "<td>" . $row['docente'] . "</td>";
                            }
                            ?>
                            <?php
                            if ($_SESSION['acesso'] == ADMINISTRADOR) {
                                switch ($row['estado']) {
                                    case 1:
                                        echo "<td> Ativo </td>";
                                        break;
                                    case 0:
                                        echo " <td> Apagado </td>";
                                        break;
                                    default:
                                        echo " <td> Desconhecido </td>";
                                        break;
                                }
                            }
                            ?>
                            <td><?php echo $row['data_inicio']; ?></td>
                            <td><?php echo $row['data_fim']; ?></td>
                            <td><?php echo $row['vagas']; ?></td>
                            <td><?php echo $row['preco']; ?></td>
                            <td><?php echo $row['imagem']; ?></td>
                            <td>
                                <div>
                                    <a href="verificaEditarCurso.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-info mt-2">Editar</a>
                                    <a href="gerirAulas.php?id=<?php echo $row['id']; ?>" class="btn btn-warning mt-2">Gerir
                                        Aulas</a>
                                    <a href="gerirAlunos.php?id=<?php echo $row['id']; ?>" class="btn btn-success mt-2">Gerir
                                        Alunos</a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
        <?php
    } else {
        echo "<div class='col'><p>Nenhum utilizador disponível.</p></div>";
    }
    ?>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>