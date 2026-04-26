<?php
session_start();
include("./ConstantesUsers.php");
include("../basedados/basedados.h");


if( $_SESSION['acesso'] != ADMINISTRADOR && $_SESSION['acesso'] != DOCENTE ) {
    header("Location: voltar.php");
    exit();
}

if(!isset($_GET['id']) && !isset($_GET['mail'])){
    exit();
    header("Location: gerirInscricoes.php?mensagem=ErroAceitar");
}

    $id = $_GET['id'];
    $mail = $_GET['mail'];


$sqlIDCurso = "SELECT curso FROM inscricoes WHERE id = $id";

$resultadoid = mysqli_query($conn, $sqlIDCurso);

if($resultadoid){
    if(mysqli_num_rows($resultadoid) > 0){
        $row = mysqli_fetch_assoc($resultadoid);
        $idCurso = $row['curso'];
    }
}

$sqlNumAlunos = "SELECT COUNT(*) FROM alunosInscritos WHERE curso = '$idCurso'";

$resultadoNumAlunos = mysqli_query($conn, $sqlNumAlunos);
if($resultadoNumAlunos){
    if(mysqli_num_rows($resultadoNumAlunos) > 0){
        $row = mysqli_fetch_assoc($resultadoNumAlunos);
        $numAlunos = $row['count(*)'];
    }
}

$sqlLimiteAlunos = "SELECT vagas FROM cursos WHERE id = $idCurso";
$resultadoLimiteAlunos = mysqli_query($conn, $sqlLimiteAlunos);

if($resultadoLimiteAlunos){
    if(mysqli_num_rows($resultadoLimiteAlunos) > 0){
        $row = mysqli_fetch_assoc($resultadoLimiteAlunos);
        $numVagas = $row['vagas'];
    }
}

if($numAlunos < $numVagas){

    $sqlAceitar = "UPDATE inscricoes SET estado = 1 WHERE id = $id;";

    $resultadoAceitar = mysqli_query($conn, $sqlAceitar);

    if(!$resultadoAceitar){
        header("Location: gerirInscricoes.php?mensagem=ErroAceitar");
        exit();
    }

    $sqlAdicionarAluno = "INSERT INTO alunosInscritos (aluno, curso) VALUES ('$mail', $idCurso)";

    $resultadoAdicionarAluno = mysqli_query($conn, $sqlAdicionarAluno);

    if(!$resultadoAdicionarAluno){
        header("Location: gerirInscricoes.php?mensagem=ErroAceitar");
        exit();
    }

    $sqlAtualizarVagas = "UPDATE cursos SET vagas = vagas -1 WHERE id = '$idCurso'";

    $resultadoAtualizarVagas = mysqli_query($conn, $sqlAtualizarVagas);

    if(!$resultadoAtualizarVagas){
        header("Location: gerirInscricoes.php?mensagem=ErroAceitar");
        exit();
    }

    header("Location: gerirInscricoes.php");
}
?>