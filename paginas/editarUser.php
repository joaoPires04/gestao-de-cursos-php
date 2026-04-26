<?php
session_start();
include("./ConstantesUsers.php");
include("../basedados/basedados.h");

if($_SESSION['acesso'] != ADMINISTRADOR){
    header("Location: voltar.php");
    exit();
}

// Chave primária original antes da edição
$mailAntigo = $_GET['mailAntigo'];

// Dados a atualizar
$mail = $_POST['mail'];
$nomeUtilizador = $_POST['nomeUtilizador'];
$telemovel = $_POST['telemovel'];
$morada = $_POST['morada'];
$password = $_POST['password'];
$acesso = $_POST['acesso'];

$sql = "UPDATE utilizadores SET
         mail='$mail',
         nomeUtilizador='$nomeUtilizador',
         telemovel='$telemovel',
         morada ='$morada', 
         password='$password',
         acesso='$acesso'
        WHERE mail='$mailAntigo'";

$resultado = mysqli_query($conn, $sql);

if($resultado < 0){
    header("Location: admin.php?mensagem=ErroEditar");
}else{
    header("Location: admin.php");
}
?>