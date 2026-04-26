<?php
session_start();

include("./ConstantesUsers.php");
include("../basedados/basedados.h");

if($_SESSION['acesso'] != ADMINISTRADOR){
    exit();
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
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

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

<div class="container mt-5">
<form action="recebeValidacao.php" method="post">
    <div class="form-group">
        <label for="email">Email do Utilizador:</label>
        <input type="text" class="form-control" id="email" name="email" value="<?php echo $_GET['mail']?>" readonly>
    </div>
    <div class="form-group">
        <label for="role">Validar como:</label>
        <select class="form-control" id="role" name="role">
            <option value= <?php echo ADMINISTRADOR?> > Administrador </option>
            <option value= <?php echo ALUNO ?> > Aluno </option>
            <option value= <?php echo DOCENTE ?> > Docente </option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Validar Utilizador</button>
</form>
</div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
