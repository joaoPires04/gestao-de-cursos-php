<?php
session_start();
include ("./ConstantesUsers.php");

if (!isset($_SESSION['acesso']) || $_SESSION['acesso'] == UTILIZADOR_APAGADO) {
    header("Location: inicio.php");

} else {
    // Redirecionar para a página adequada com base no tipo de acesso
    switch ($_SESSION['acesso']) {
        case ADMINISTRADOR:
            header("Location: admin.php");
            break;
        case DOCENTE:
            header("Location: docente.php");
            break;
        case ALUNO:
            header("Location: aluno.php");
            break;
        case ALUNO_NAO_VALIDADO:
            header("Location: alunoNaoValidado.php");
            break;
        default:
            // Caso o tipo de acesso não seja reconhecido, redirecionar para uma página padrão
            header("Location: inicio.php");
            break;
    }
    exit(); // Certifique-se de sair após o redirecionamento
}
?>