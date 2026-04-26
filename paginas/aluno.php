<?php
session_start();

include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if ($_SESSION['acesso'] != ALUNO) {
    header("Location: voltar.php");
    exit();
}

if (isset($_GET['mensagem'])) {

    if ($_GET['mensagem'] == 'ErroInscricao') {
        echo "<script>alert('Não foi possível realizar a inscrição, tente novamente mais tarde!');</script>";
    }

    if ($_GET['mensagem'] == 'ErroCurso') {
        echo "<script>alert('Não foi possível chegar ás informações do curso, tente novamente mais tarde!');</script>";
    }

    if ($_GET['mensagem'] == 'InscricaoBemSucedida') {
        echo "<script>alert('Fez a inscrição com sucesso, pode ver as suas inscrições em 'Ver Inscrições'!');</script>";
    }

    if ($_GET['mensagem'] == 'ErroInscricao') {
        echo "<script>alert('Não foi possível realizar a inscrição, tente novamente mais tarde!');</script>";
    }

    if ($_GET['mensagem'] == 'ErroInscricoes') {
        echo "<script>alert('Não foi possível ver as inscrições, tente novamente mais tarde!');</script>";
    }

    if ($_GET['mensagem'] == 'JaEAluno') {
        echo "<script>alert('Já está aprovado nesse curso!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo Aluno</title>
    <!-- Bootstrap e tipo de letra -->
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

        .mensagem-bemvindo {
            background-color: #f8f9fa;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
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
                        <a href="verInscricoes.php" class="nav-link">Ver Inscrições</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="mensagem-bemvindo">
            <h2>Bem-vindo, <?php echo $_SESSION['nome']; ?>!</h2>
            <!-- Altere 'nome' para o nome da variável de sessão que contém o nome do usuário -->
            <p>Obrigado por usar o ESTLearn. Esperamos que tenha uma excelente experiência!</p>
        </div>
    </div>

    <div class="container mt-4">
        <h2>Os seus cursos</h2>
        <div class="row">
            <?php
            // Aqui vamos buscar os cursos em que o aluno já está inscrito
            $mail = $_SESSION['mail'];

            $sql = "SELECT * FROM alunosInscritos
                INNER JOIN cursos 
                ON alunosInscritos.curso = cursos.id 
                WHERE alunosInscritos.aluno = '$mail';";

            $resultado = mysqli_query($conn, $sql);

            if (mysqli_num_rows($resultado) > 0) {

                while ($row = mysqli_fetch_assoc($resultado)) {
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
                                <div class="text-center mt-2">
                                    <a href="detalhesCurso.php?id=<?php echo $row['id']; ?>" class="btn btn-info">Ver
                                        Horários</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php
                }
            } else {
                echo "<div class='col'>
                            <p>Parece que ainda não está inscrito em nehum curso!</p><br>
                            <p>Pode se increver clicando no botão respetivo ao curso que deseja começar.</p>
                         </div>";
            }
            ?>
        </div>
    </div>

    <div class="container mt-4">
        <h2>Todos os nossos cursos de formação disponíveis</h2>
        <div class="row">
            <?php
            // SQL para ir buscar todos os cursos na base de dados
            $sql = "SELECT * 
                    FROM cursos 
                    WHERE estado = 1 
                    AND vagas > 0";

            // Executar a consulta
            $result = mysqli_query($conn, $sql);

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
                                <div class="text-center mt-2">
                                    <a href="detalhesCurso.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Ver
                                        Detalhes</a>
                                    <a href="enviaInscricao.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-success">Inscrever</a>
                                </div>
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
</body>
<html>