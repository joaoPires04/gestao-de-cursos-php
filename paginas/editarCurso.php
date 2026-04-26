<?php
session_start();
include("./ConstantesUsers.php");
include("../basedados/basedados.h");

if(!($_SESSION['acesso'] == ADMINISTRADOR  || $_SESSION['acesso'] == DOCENTE)){
    header("Location: voltar.php");
    exit();
}

$id = $_POST['id'];
$nome = $_POST['nome'];
$docente = $_POST['docente'];
$data_inicio = $_POST['data_inicio'];
$data_fim = $_POST['data_fim'];
$vagas = $_POST['vagas'];
$preco = $_POST['preco'];
$imagem = $_POST['imagem'];


$sql = "UPDATE cursos 
        SET 
            nome = '$nome',
            docente = '$docente',
            data_inicio = '$data_inicio',
            data_fim = '$data_fim',
            vagas = $vagas,
            preco = $preco,
            imagem = '$imagem'
        WHERE 
            id = $id";

mysqli_query($conn, $sql);

header("Location: gestaoCursos.php");

?>
