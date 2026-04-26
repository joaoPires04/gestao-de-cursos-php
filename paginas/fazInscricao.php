<?php
session_start();
include ("../basedados/basedados.h");
include ("./ConstantesUsers.php");


if (!($_SESSION['acesso'] == ADMINISTRADOR || $_SESSION['acesso'] == DOCENTE)) {
    header("Location: voltar.php");
    exit();
}

if (isset($_GET["mail"])) {
    $mail = $_GET["mail"];
} else {
    header("Location: voltar.php");
    exit();
}

if (isset($_POST["curso"])) {
    $curso = $_POST["curso"];
} else {
    header("Location: voltar.php");
    exit();
}

$sql = "SELECT * FROM alunosInscritos WHERE aluno = '$mail' AND curso = '$curso'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    header("Location: voltar.php");
    exit();
}

$sqlInscricoes = "SELECT * FROM inscricoes WHERE aluno = '$mail' AND curso = '$curso' AND estado != -1";
$resultadoInscricoes = mysqli_query($conn, $sqlInscricoes);

if (mysqli_num_rows($resultadoInscricoes) > 0) {
    header("Location: voltar.php");
    exit();
}

// Inserir nova inscrição
$sqlInscreve = "INSERT INTO alunosInscritos (aluno, curso) VALUES ('$mail', '$curso')";
$resultadoInsertInscricao = mysqli_query($conn, $sqlInscreve);


if ($resultadoInsertInscricao > 0) {
    header("Location: voltar.php");
} else {
    echo "Erro ao inscrever o aluno.";
}