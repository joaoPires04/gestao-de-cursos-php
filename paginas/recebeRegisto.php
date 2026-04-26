<?php
include ("../basedados/basedados.h");

if (isset($_SESSION['acesso'])) {
        header("Location: voltar.php");
        exit();
}


$mail = $_POST['email'];
$utilizador = $_POST['utilizador'];
$password = $_POST['password'];
$telemovel = $_POST['telemovel'];
$morada = $_POST['morada'];
$idade = $_POST['idade'];


$sql = "INSERT INTO utilizadores (mail, nomeUtilizador, telemovel, morada, idade, password, acesso, validacao) 
        VALUES ('$mail', '$utilizador' ,'$telemovel','$morada', '$idade', '$password', 7, 0)";
mysqli_query($conn, $sql);
header("Location: registo.php");
?>