<?php
define("USER_BD", "root");
define("PASS_BD", "");
define("NOME_BD", "tp1_lpi");
$hostname_conn = "localhost";

// Conectamos ao nosso servidor MySQL
$conn = mysqli_connect($hostname_conn, USER_BD, PASS_BD, NOME_BD);
if (!$conn) {
    die("Erro ao conectar ao MySQL: " . mysqli_connect_error());
}


?>
