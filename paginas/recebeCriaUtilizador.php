<?php
include ("../basedados/basedados.h");
include ("./ConstantesUsers.php");

session_start();

if ($_SESSION["acesso"] != ADMINISTRADOR) {
    header("Location: voltar.jsp");
    exit;
}

$mail = $_POST["mail"];
$utilizador = $_POST["utilizador"];
$password = $_POST["password"];
$telemovel = $_POST["telemovel"];
$morada = $_POST["morada"];
$idade = $_POST["idade"];
$acesso = $_POST["acesso"];
$validacao = 1;

$sql = "INSERT INTO utilizadores (mail, nomeUtilizador, telemovel, morada, idade, password, acesso, validacao) 
        VALUES ('$mail', '$utilizador' ,'$telemovel','$morada', '$idade', '$password', '$acesso', 1)";
mysqli_query($conn, $sql);

if ($resultado < 1) {
    echo "Erro!";
}

header("Location: voltar.php");
exit;
