<?php
session_start();
include("../basedados/basedados.h");
include("./ConstantesUsers.php");

if($_SESSION['acesso'] == UTILIZADOR_APAGADO){
    header("Location: inicio.php?mensagem=AcessoInvalido");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
}else{
    header("Location: voltar.php");
    exit();
}

$sql = "UPDATE inscricoes 
        SET estado = '-1' 
        WHERE inscricoes.id = $id;";

$resultado = mysqli_query($conn, $sql);

if(!$resultado){
    header("Location: verInscricoes.php?mensgaem=ErroCancelar");
}else{
    header("Location: verInscricoes.php");
}

?>