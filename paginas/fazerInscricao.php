<?php
session_start();

include("./ConstantesUsers.php");
include("../basedados/basedados.h");

if($_SESSION['acesso'] != ALUNO){
    header("Location: voltar.php");
    exit;
}

$id = $_GET['id'];
$mail = $_SESSION['mail'];

// Teste para ver se o aluno já está inscrito no curso
$sql = "SELECT * FROM alunosInscritos WHERE aluno = '$mail' AND curso = $id";
$resultado = mysqli_query($conn, $sql);

if(mysqli_num_rows($resultado) > 0){
    header("Location: aluno.php?mensagem=JaEAluno");
    exit;
}

$sql = "INSERT INTO `inscricoes` (`id`, `aluno`, `curso`, `estado`) VALUES (NULL, '$mail', '$id', '0');";

$resultado = mysqli_query($conn, $sql);

if($resultado){
    header("Location: aluno.php?mensagem=InscricaoBemSucedida");
    exit;
}else{
    header("Location: aluno.php?mensagem=ErroInscricao");
    exit;
}

?>

