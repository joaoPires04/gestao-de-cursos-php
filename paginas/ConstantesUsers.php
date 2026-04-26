<?php
define("ADMINISTRADOR", 1);
define("DOCENTE", 2);
define("ALUNO", 3);
define("UTILIZADOR_APAGADO", 6);
define("UTILIZADOR_PENDENTE", 7);

function traduzirAcesso($valor)
{
	switch ($valor) {
		case ADMINISTRADOR:
			return "Administrador";
		case DOCENTE:
			return "Docente";
		case ALUNO:
			return "Aluno";
		case UTILIZADOR_APAGADO:
			return "Utilizador Apagado";
		case UTILIZADOR_PENDENTE:
			return "Utilizador Pendente";
		default:
			return "Desconhecido";
	}
}

function traduzirDias($valor)
{
	switch ($valor) {
		case 1:
			return "Segunda-Feira";
		case 2:
			return "Terça-Feira";
		case 3:
			return "Quarta-Feira";
		case 4:
			return "Quinta-Feira";
		case 5:
			return "Sexta-Feira";
	}
}
?>