<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if (!($_SESSION['acesso'] == ADMINISTRADOR || $_SESSION['acesso'] == DOCENTE)) {
    header("Location: voltar.php");
    exit();
}

if (isset($_GET["mail"])) {
    $mail = $_GET["mail"];
} else {
    header("Location: voltar.php");
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];
} else {
    header("Location: voltar.php");
}

$sqlRemoveInscritos = "DELETE FROM alunosInscritos
                       WHERE curso = $id 
                       AND aluno = $mail";

$sqlAdicionaVaga = "UPDATE cursos SET vagas = vagas + 1 WHERE id = $id";

$resultadoRemove = mysqli_query($conn, $sqlRemoveInscritos);
$resultadoAdiciona = mysqli_query($conn, $sqlAdicionaVaga);

header("Location: gerirAlunos.php");
