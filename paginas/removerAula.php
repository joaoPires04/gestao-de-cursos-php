<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if (!($_SESSION['acesso'] == ADMINISTRADOR || $_SESSION['acesso'] == DOCENTE)) {
    header("Location: voltar.php");
    exit();
}

if (isset($_GET["idCurso"])) {
    $idCurso = $_GET["idCurso"];
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];
}


$sql = "UPDATE aulas SET estado = 0 WHERE id = $id";
mysqli_query($conn, $sql);
header("Location: gerirAulas.php?id=$idCurso");
exit();

