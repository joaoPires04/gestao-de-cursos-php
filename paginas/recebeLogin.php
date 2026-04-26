<?php
session_start();
include ("../basedados/basedados.h");
include ("./ConstantesUsers.php");

if (isset($_SESSION['acesso'])) {
    header("Location: voltar.php");
    exit();
}


$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM utilizadores WHERE 
                mail = '$email' 
                AND password = '$password'
                AND acesso != " . UTILIZADOR_APAGADO . "
                AND validacao != -1;";

$resultado = mysqli_query($conn, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $user = mysqli_fetch_assoc($resultado);

    // Caso ainda não seja validado retorna para o inicio e mostra um aviso
    if ($user['validacao'] == 0) {
        header("Location: inicio.php?mensagem=UserNaoValidado");
        exit();
    }

    // Armazenar informações do usuário em variáveis de sessão
    $_SESSION['mail'] = $user['mail'];
    $_SESSION['nome'] = $user['nomeUtilizador'];
    $_SESSION['telemovel'] = $user['telemovel'];
    $_SESSION['morada'] = $user['morada'];
    $_SESSION['acesso'] = $user['acesso'];

    // Redirecionar para a página adequada com base no tipo de acesso
    switch ($user['acesso']) {
        case ADMINISTRADOR:
            header("Location: admin.php");
            break;
        case DOCENTE:
            header("Location: docente.php");
            break;
        case ALUNO:
            header("Location: aluno.php");
            break;
    }
    exit();

} else {
    header("Location: inicio.php?mensagem=UserNaoEncontrado");
    exit();
}
