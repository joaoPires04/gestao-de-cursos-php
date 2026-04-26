<?php
include ("../basedados/basedados.h");
session_start();
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre nós</title>
    <!-- Incluindo o CSS do Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <!-- Estilos personalizados -->
    <style>
        body {
            font-family: 'Raleway', sans-serif;
            background-color: whitesmoke;
            color: #333;
        }

        .navbar {
            background-color: #212A31;
        }

        .navbar-brand {
            font-size: 1.5rem;
        }

        h1,
        h2 {
            color: #393E46;
        }

        p {
            font-size: 1.1rem;
        }

        ul {
            list-style-type: disc;
            margin-left: 20px;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 20px;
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

    <div class="container mt-4">
        <div class="card">
            <h1 class="mt-1"><strong>Sobre nós</strong></h1>
            <p>Bem-vindo ao nosso site de gestão de cursos! Aqui você encontrará uma variedade de cursos para atender às
                suas necessidades de aprendizado.</p>
        </div>

        <div class="card">
            <h2 class="mt-1"><strong>Horário</strong></h2>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Dia</th>
                            <th>Abertura - Fecho</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Segunda-feira</td>
                            <td>9:00 - 17:00</td>
                        </tr>
                        <tr>
                            <td>Terça-feira</td>
                            <td>9:00 - 17:00</td>
                        </tr>
                        <tr>
                            <td>Quarta-feira</td>
                            <td>9:00 - 17:00</td>
                        </tr>
                        <tr>
                            <td>Quinta-feira</td>
                            <td>9:00 - 17:00</td>
                        </tr>
                        <tr>
                            <td>Sexta-feira</td>
                            <td>9:00 - 17:00</td>
                        </tr>
                        <tr>
                            <td>Sábado</td>
                            <td>9:00 - 12:00</td>
                        </tr>
                        <tr>
                            <td>Domingo</td>
                            <td>Fechado</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" style="width: 100%;">
            <h2 class="mt-1"><strong>Localização</strong></h2>
            <p>Nosso escritório está localizado no seguinte endereço: Rua C lt.50 em Castelo Branco. Venha nos fazer uma
                visita!</p>
            <div style="position: relative; width: 100%; height: 0; padding-bottom: 56.25%;">
                <iframe
                    src=https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12260.019401477479!2d-7.538114412841837!3d39.806882999999985!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd3d5eb17fbce141%3A0x2075ee5e33294f53!2sCentro%20de%20Forma%C3%A7%C3%A3o%20Profissional%20de%20Castelo%20Branco%20-%20IEFP!5e0!3m2!1spt-PT!2spt!4v1718498046012!5m2!1spt-PT!2spt"
                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>



        <div class="card">
            <h2 class="mt-1"><strong>Preços</strong></h2>
            <p>Oferecemos uma ampla gama de cursos com preços acessíveis.</p>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Preço</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Consulta SQL para recuperar os dados da tabela "cursos"
                        $sql = "SELECT nome, data_inicio, data_fim, vagas, preco FROM cursos";

                        // Executar a consulta
                        $result = mysqli_query($conn, $sql);

                        // Verificar se há resultados e exibi-los na tabela
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['nome'] . "</td>";
                                echo "<td>" . $row['preco'] . "€</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>Nenhum curso encontrado.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h2 class="mt-1"><strong>A nossa história</strong></h2>
            <p>Nossa empresa foi fundada em 2000 com o objetivo de fornecer educação de qualidade para todos. Ao longo
                dos anos, expandimos nossos serviços e nos tornamos líderes no setor de gestão de cursos.</p>
        </div>

        <div class="card">
            <h2 class="mt-1"><strong>Outras informações importantes</strong></h2>
            <ul>
                <li>Somos uma equipe de profissionais dedicados e experientes.</li>
                <li>Nossos instrutores são especialistas em suas áreas de atuação.</li>
                <li>Oferecemos certificados reconhecidos internacionalmente após a conclusão bem-sucedida dos cursos.
                </li>
            </ul>
        </div>
    </div>




    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>