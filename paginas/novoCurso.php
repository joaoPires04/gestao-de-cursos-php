<?php
session_start();
include ("./ConstantesUsers.php");
include ("../basedados/basedados.h");

if ($_SESSION['acesso'] != ADMINISTRADOR) {
    header("Location: voltar.php");
    exit();
}

$nome = $_POST['nome'];
$docente = $_POST['docente'];
$data_inicio = $_POST['data_inicio'];
$data_fim = $_POST['data_fim'];
$vagas = $_POST['vagas'];
$preco = $_POST['preco'];
$imagem = $_POST['imagem'];

$sql = "INSERT INTO cursos (nome, docente, data_inicio, data_fim, vagas, preco, imagem, estado)
        VALUES ('$nome', '$docente', '$data_inicio', '$data_fim', '$vagas', '$preco', '$imagem', 1)";

$resultado = mysqli_query($conn, $sql);

if ($resultado < 0) {
    header("Location: gestaoCurso.php?mensagem=ErroCriar");
    exit();
} else {
    header("Location: gestaoCursos.php");
}

echo $sql;


