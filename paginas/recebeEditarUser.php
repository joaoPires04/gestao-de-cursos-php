<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if ($_SESSION['acesso'] != ADMINISTRADOR) {
    header("Location: voltar.php");
    exit();
}

if (!isset($_GET['mail'])) {
    header("Location: admin.php?mensagem=SemID");
    exit();
} else {
    $mail = $_GET['mail'];

    $sql = "SELECT * FROM utilizadores WHERE mail = '$mail'";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) == 0) {
        header("Location: admin.php?mensagem=SemID");
        exit();
    } else {
        $utilizador = mysqli_fetch_assoc($resultado);
    }
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Informação</title>
    <!-- Adicione o Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
                <ul class="navbar-nav ms-auto">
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



    <div class="container">
        <h1>Editar Informação</h1>
        <form method="post" action="editarUser.php?mailAntigo=<?php echo $mail; ?>">
            <div class="mb-3">
                <label for="mail" class="form-label">Email:</label>
                <input type="text" class="form-control" id="mail" name="mail"
                    value="<?php echo $utilizador['mail']; ?>">
            </div>
            <div class="mb-3">
                <label for="nomeUtilizador" class="form-label">Nome:</label>
                <input type="text" class="form-control" id="nomeUtilizador" name="nomeUtilizador"
                    value="<?php echo $utilizador['nomeUtilizador']; ?>">
            </div>
            <div class="mb-3">
                <label for="telemovel" class="form-label">Telemovel:</label>
                <input type="number" class="form-control" id="telemovel" name="telemovel"
                    value="<?php echo $utilizador['telemovel']; ?>">
            </div>
            <div class="mb-3">
                <label for="morada" class="form-label">Morada:</label>
                <input type="text" class="form-control" id="morada" name="morada"
                    value="<?php echo $utilizador['morada']; ?>">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="text" class="form-control" id="password" name="password"
                    value="<?php echo $utilizador['password']; ?>">
            </div>
            <div class="mb-3">
                <label for="acesso" class="form-label">Acesso:</label>
                <select class="form-control" id="acesso" name="acesso">
                    <option value="1" <?php if ($utilizador['acesso'] == 1)
                        echo "selected"; ?>>Administrador</option>
                    <option value="2" <?php if ($utilizador['acesso'] == 2)
                        echo "selected"; ?>>Docente</option>
                    <option value="3" <?php if ($utilizador['acesso'] == 3)
                        echo "selected"; ?>>Aluno</option>
                    <option value="4" <?php if ($utilizador['acesso'] == 4)
                        echo "selected"; ?>>Aluno Não Validado
                    </option>
                    <option value="5" <?php if ($utilizador['acesso'] == 5)
                        echo "selected"; ?>>Cliente</option>
                    <option value="6" <?php if ($utilizador['acesso'] == 6)
                        echo "selected"; ?>>Utilizador Apagado
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label for="validacao" class="form-label">Validação:</label>
                <input type="number" class="form-control" id="validacao" name="validacao"
                    value="<?php echo $utilizador['validacao']; ?>" min=0 max=1>
            </div>
            <button type="submit" class="btn btn-primary">Atualizar</button>
            <a href="admin.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

    <!-- Inclua o JavaScript do Bootstrap (opcional, dependendo dos componentes usados) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>