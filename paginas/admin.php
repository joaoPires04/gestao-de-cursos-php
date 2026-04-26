<?php
session_start();

include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if ($_SESSION['acesso'] != ADMINISTRADOR) {
    header("Location: voltar:php");
    exit();
}

if (isset($_GET['mensagem'])) {

    if ($_GET['mensagem'] == 'ErroApagar') {
        // Exibe um alerta a informar que não foi possível apagar o utilizador
        echo "<script>alert('Não foi possível apagar o utilizador, tente novamente mais tarde!');</script>";
    }

    if ($_GET['mensagem'] == 'ErroEditar') {
        // Exibe um alerta a informar que não foi possível editar o utilizador
        echo "<script>alert('Não foi possível editar os dados do utilizador, tente novamente mais tarde!');</script>";
    }

    if ($_GET['mensagem'] == 'SemID') {
        //Exibe um alerta a informar que não foi posível chegar ao ID
        echo "<script>aler('Não foi possivel realizar a operação devido ao ID, tente novamente mais tarde');</script>";
    }

    if ($_GET['mensagem'] == 'ErroReverter') {
        //Exibe um alerta a informar que não foi posível reverter a inscrição
        echo "<script>aler('Não foi possivel realizar a reverção, tente novamente mais tarde');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerir Utilizadores</title>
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
                        <a class="nav-link" href="gestaoPessoal.php">Gerir os meus dados</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gestaoCursos.php">Gerir Cursos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gerirInscricoes.php">Gerir Inscrições</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php
    // Consulta para obter todos os utilizadores
    $sql = "SELECT * FROM utilizadores WHERE acesso != 6";

    $resultado = mysqli_query($conn, $sql);

    // Verificar se há resultados e exibi-los em uma tabela
    if (mysqli_num_rows($resultado) > 0) {
        ?>

        <div class="container mt-3">
            <strong style="font-size: 30px;">Gestão de utilizadores</strong>
            <div class="mt-3">
                <a href="criaUtilizador.php" class="btn btn-success">Adicionar Utilizador</a>
            </div>
        </div>
        <div class="container mt-2">
            <table class="table">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>Nome do Utilizador</th>
                        <th>Telemóvel</th>
                        <th>Morada</th>
                        <th>Idade</th>
                        <th>Palavra-Passe</th>
                        <th>Acesso</th>
                        <th>Validação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($resultado)) { ?>
                        <tr>
                            <td><?php echo $row['mail']; ?></td>
                            <td><?php echo $row['nomeUtilizador']; ?></td>
                            <td><?php echo $row['telemovel']; ?></td>
                            <td><?php echo $row['morada']; ?></td>
                            <td><?php echo $row['idade']; ?></td>
                            <td><?php echo $row['password']; ?></td>
                            <td><?php echo traduzirAcesso($row['acesso']); ?></td>
                            <td><?php echo $row['validacao'] ? 'Sim' : 'Não'; ?></td>
                            <td>
                                <?php
                                if (!$row['validacao']) {
                                    ?>
                                    <a href="validaUser.php?mail=<?php echo $row['mail']; ?>" class="btn btn-warning">Validar</a>
                                    <?php
                                } else {
                                    ?>
                                    <a href="verificaApagaUser.php?mail=<?php echo $row['mail']; ?>"
                                        class="btn btn-danger">Remover</a>
                                    <?php
                                }
                                ?>
                                <a href="verificaEditarUser.php?mail=<?php echo $row['mail']; ?>"
                                    class="btn btn-primary mt-1">Editar</a>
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