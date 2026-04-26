<?php
session_start();

include("./ConstantesUsers.php");
include("../basedados/basedados.h");


if($_SESSION['acesso'] != ADMINISTRADOR){
    header("Location: voltar.php");
    exit();
}

$acesso = $_POST['role'];
$email = $_POST['email'];

$sql = "UPDATE utilizadores SET acesso = " . $acesso . ", validacao = 1 WHERE mail = '" . $email . "'";


echo $sql;

$resultado = mysqli_query($conn, $sql);

if($resultado < 0){
    echo "Ocorreu um erro";
}else{
    header("Location: admin.php");
}

?>