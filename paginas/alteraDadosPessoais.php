<?php
session_start();

include("./ConstantesUsers.php");
include("../basedados/basedados.h");

if($_SESSION['acesso'] == UTILIZADOR_APAGADO){
    exit();
    header("Location: inicio.php?mensagem=UserNaoValidado");
}

$mailAntigo = $_GET['mailAntigo'];

$mail = $_POST['mail'];
$nome = $_POST['nome'];
$telemovel = $_POST['telemovel'];
$morada = $_POST['morada'];
$password = $_POST['password'];
$idade = $_POST['idade'];

$sql = "UPDATE utilizadores
        SET 
            mail = '$mail',
            nomeUtilizador = '$nome',
            telemovel = '$telemovel',
            morada = '$morada',
            idade = '$idade',
            password = '$password'
        WHERE mail = '$mailAntigo'";

$_SESSION['mail'] = $mail;
$_SESSION['nome'] = $nome;
$_SESSION['telemovel'] = $telemovel;
$_SESSION['morada'] = $morada;

$resultado = mysqli_query($conn, $sql);

if(!$resultado){
    // Volta para o ecrã incial de cada role aparendo um aviso
    switch($_SESSION['acesso']){
        case ADMINISTRADOR:
            header("Location: admin.php?mensagem=ErroEditar");
            break;
        case DOCENTE:
            header("Location: docente.php?mensagem=ErroEditar");
            break;
        case ALUNO:
            header("Location: aluno.php?mensagem=ErroEditar");
            break;
        default:
            echo "inicio.php";
            break;
       }
}else{
    // Volta para o ecrã incial de cada role sem aviso
    switch($_SESSION['acesso']){
        case ADMINISTRADOR:
            header("Location: admin.php");
            break;
        case DOCENTE:
            header("Location: docente.php");
            break;
        case ALUNO:
            header("Location: aluno.php");
            break;
        default:
            echo "inicio.php";
            break;
       }
}

?>
