<?php
session_start();

include("./ConstantesUsers.php");
include("../basedados/basedados.h");

if( $_SESSION['acesso'] != ADMINISTRADOR && $_SESSION['acesso'] != DOCENTE ) {
    header("Location: voltar.php");
    exit();  
}

if(isset($_GET)){
    $id = $_GET['id'];
}else{
    header("Location: voltar.php");
}



$sqlReverte = "UPDATE inscricoes SET estado = 0 WHERE id = $id";
$resultado = mysqli_query($conn, $sqlReverte);

if(!$resultado){
    if($_SESSION['acesso'] == ADMINISTRADOR){
        header("Location: admin.php?mensagem=ErroReverter");
    }
    if($_SESSION['acesso'] == DOCENTE){
        header("Location: docente.php?mensagem=ErroReverter");
    }
}else{
    header("Location: gerirInscricoes.php");
}


?>