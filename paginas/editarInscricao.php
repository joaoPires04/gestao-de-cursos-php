<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if ($_SESSION['acesso'] != ADMINISTRADOR && $_SESSION['acesso'] != DOCENTE) {
    header("Location: voltar.php");
    exit();
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];
} else {
    header("Location: voltar.php");
}

if (isset($_POST["curso"])) {
    $curso = $_POST["curso"];
} else {
    header("Location: voltar.php");
}

if (isset($_POST["aluno"])) {
    $aluno = $_POST["aluno"];
} else {
    header("Location: voltar.php");
}

$sql = "UPDATE inscricoes SET aluno = '$aluno', curso = '$curso' WHERE id = '$id'";

$resultado = mysqli_query($conn, $sql);
if ($resultado < 0) {
    header("Location: voltar.php");
    exit();
} else {
    header("Location: gerirInscricoes.php");
    exit();
}




