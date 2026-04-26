<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if (!($_SESSION['acesso'] == ADMINISTRADOR || $_SESSION['acesso'] == DOCENTE)) {
    header("Location: voltar.php");
    exit();
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];
}

if (isset($_POST["curso"])) {
    $curso = $_POST["curso"];
}

if (isset($_POST["hora"])) {
    $hora = $_POST["hora"];
}

if (isset($_POST["dia"])) {
    $dia = $_POST["dia"];
}

if (isset($_POST["sala"])) {
    $sala = $_POST["sala"];
}

$sql = "UPDATE aulas SET hora = '$hora', dia = '$dia', sala = '$sala' WHERE id = '$id'";

$result = mysqli_query($conn, $sql);

header("Location: gerirAulas.php?id=$curso");
exit();