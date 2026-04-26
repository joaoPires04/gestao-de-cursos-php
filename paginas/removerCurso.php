<?php
session_start();
include("./ConstantesUsers.php");
include("../basedados/basedados.h");


if(!($_SESSION['acesso'] == ADMINISTRADOR)){
    header("Location: voltar.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
}else{
    header("Location: recebeEditarCurso?mensagem=ErroID.php");
}

$sql = "UPDATE cursos SET estado = 0 WHERE id = '$id'";
$resultado = mysqli_query($conn, $sql);

if($resultado){
    header("Location: gestaoCursos.php");
}else{
    header("Location: recebeEditarCurso?mensagem=ErroApagar.php");
}