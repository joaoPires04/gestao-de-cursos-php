<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if ($_SESSION['acesso'] != ADMINISTRADOR) {
    header("Location: voltar.php");
    exit();
}

$mail = $_GET['mail'];

$sql = "UPDATE utilizadores SET acesso = 6 WHERE mail = '$mail'";

$resultado = mysqli_query($conn, $sql);

if ($resultado < 0) {
    header("Location: admin.php?mensagem=ErroApagar");
} else {
    header("Location: admin.php");
}

?>