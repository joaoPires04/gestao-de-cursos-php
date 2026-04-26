<?php
session_start();
include ("../basedados/basedados.h");

if (isset($_SESSION['mail'])) {
    header("Location: voltar.php");
    exit();
}

// Verifica se existe mensagem a ser mostrada
if (isset($_GET['mensagem'])) {

    if ($_GET['mensagem'] == 'UserNaoValidado') {
        // Exibe um alerta a informar que o user não está validado
        echo "<script>alert('User não validado.');</script>";
    }

    if ($_GET['mensagem'] == 'UserNaoEncontrado') {
        // Exibe um alerta a informar que o user não foi encontrado
        echo "<script>alert('User não encontrado');</script>";
    }

    if ($_GET['mensagem'] == 'AcessoInvalido') {
        // Exibe um alerta a informar que o user não foi encontrado
        echo "<script>alert('Acesso Inválido!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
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
                        <a class="nav-link" href="informacoes.php">Sobre nós</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="registo.php">Registe-se</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title">Bem-vindo à plataforma da ESTLearn</h1>
                        <p class="card-text">Comece tua jornada connosco!</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title">Descubra novas possibilidades</h1>
                        <p class="card-text">Explore nossa ampla variedade de cursos para expandir os teus horizontes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <h2>Todos os nossos cursos de formação disponíveis</h2>
        <div class="row">
            <?php
            // SQL para ir buscar todos os cursos na base de dados
            $sql = "SELECT nome, data_inicio, data_fim, vagas, preco, imagem FROM cursos WHERE estado = 1 AND vagas > 0";

            // Executar a consulta
            $result = mysqli_query($conn, $sql);

            // Verificar se há resultados e exibi-los como cards
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="./<?php echo $row['imagem'] ?>" class="card-img-top" alt="Imagem do Curso">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $row['nome']; ?></h5>
                                <p class="card-text"><strong>Data de Início:</strong> <?php echo $row['data_inicio']; ?></p>
                                <p class="card-text"><strong>Data de Fim:</strong> <?php echo $row['data_fim']; ?></p>
                                <p class="card-text"><strong>Vagas:</strong> <?php echo $row['vagas']; ?></p>
                                <p class="card-text"><strong>Preço:</strong> <?php echo $row['preco']; ?>€</p>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='col'><p>Nenhum curso disponível.</p></div>";
            }
            ?>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>