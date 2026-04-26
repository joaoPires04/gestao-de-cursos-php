-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 16-Jun-2024 às 23:41
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `tp1_lpi`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `alunosinscritos`
--

CREATE TABLE `alunosinscritos` (
  `aluno` varchar(50) NOT NULL,
  `curso` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `aulas`
--

CREATE TABLE `aulas` (
  `id` int(11) NOT NULL,
  `curso` int(11) NOT NULL,
  `hora` varchar(5) NOT NULL,
  `dia` int(11) NOT NULL,
  `sala` int(11) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `aulas`
--

INSERT INTO `aulas` (`id`, `curso`, `hora`, `dia`, `sala`, `estado`) VALUES
(1, 4, '10:00', 3, 1, 0),
(2, 4, '12:00', 1, 2, 1),
(3, 4, '11:00', 2, 2, 1),
(7, 5, '14:00', 2, 1, 1),
(8, 5, '9:00', 1, 4, 1),
(9, 5, '8:00', 3, 3, 1),
(13, 3, '14:00', 5, 1, 1),
(14, 3, '12:00', 2, 6, 1),
(15, 3, '11:00', 3, 4, 1),
(16, 2, '14:00', 4, 5, 1),
(17, 2, '10:00', 4, 2, 1),
(18, 2, '12:00', 1, 5, 1),
(19, 6, '8:00', 4, 4, 1),
(20, 6, '17:00', 3, 5, 1),
(21, 6, '10:00', 3, 1, 1),
(28, 1, '8:00', 1, 1, 1),
(29, 1, '9:00', 2, 2, 1),
(30, 1, '11:00', 3, 2, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `cursos`
--

CREATE TABLE `cursos` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL,
  `docente` varchar(50) NOT NULL,
  `data_inicio` date NOT NULL,
  `data_fim` date NOT NULL,
  `vagas` int(11) NOT NULL,
  `preco` float NOT NULL,
  `imagem` text NOT NULL,
  `estado` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `cursos`
--

INSERT INTO `cursos` (`id`, `nome`, `docente`, `data_inicio`, `data_fim`, `vagas`, `preco`, `imagem`, `estado`) VALUES
(1, 'Curso de Carpintaria', 'docente', '2024-04-09', '2024-05-25', 9, 75, 'carpintaria.jpg', 1),
(2, 'Curso de Mecanica (Basico)', 'docente', '2024-04-05', '2024-04-25', 7, 100, 'mecanica.jpeg', 1),
(3, 'Curso de Informática (Avançado)', 'docente', '2024-04-30', '2024-06-10', 143, 350, 'informatica.jpg', 1),
(4, 'Curso de Canalizador (Avançado)', 'docente', '2024-06-01', '2024-07-30', 16, 200, 'canalizador.jpg', 1),
(5, 'Curso Cozinha (Intermedio)', 'docente', '2024-04-16', '2024-06-01', 30, 80, 'cozinha.jpg', 1),
(6, 'Curso de PHP (Avançado)', 'docente', '2024-04-25', '2024-06-10', 47, 100, 'php.png', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `inscricoes`
--

CREATE TABLE `inscricoes` (
  `id` int(11) NOT NULL,
  `aluno` varchar(50) NOT NULL,
  `curso` int(11) NOT NULL,
  `estado` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizadores`
--

CREATE TABLE `utilizadores` (
  `mail` varchar(50) NOT NULL,
  `nomeUtilizador` varchar(50) NOT NULL,
  `telemovel` int(11) NOT NULL,
  `morada` text NOT NULL,
  `idade` int(11) NOT NULL,
  `password` varchar(50) NOT NULL,
  `acesso` int(11) NOT NULL,
  `validacao` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `utilizadores`
--

INSERT INTO `utilizadores` (`mail`, `nomeUtilizador`, `telemovel`, `morada`, `idade`, `password`, `acesso`, `validacao`) VALUES
('admin', 'admin', 999999994, 'Morada B', 0, 'admin', 1, 1),
('aluno', 'aluno', 123123124, 'rua Q', 41, 'aluno', 3, 1),
('docente', 'docente', 999999999, 'Rua Se', 1, 'docente', 2, 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `alunosinscritos`
--
ALTER TABLE `alunosinscritos`
  ADD KEY `tb_alunosInscritos_fk_aluno` (`aluno`),
  ADD KEY `tb_alunosInscritos_fk_curso` (`curso`);

--
-- Índices para tabela `aulas`
--
ALTER TABLE `aulas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tb_aulas_fk` (`curso`);

--
-- Índices para tabela `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tb_cursos_fk` (`docente`);

--
-- Índices para tabela `inscricoes`
--
ALTER TABLE `inscricoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tb_inscricoes_fk_curso` (`curso`),
  ADD KEY `tb_inscricoes_fk_aluno` (`aluno`);

--
-- Índices para tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`mail`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `aulas`
--
ALTER TABLE `aulas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de tabela `cursos`
--
ALTER TABLE `cursos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `inscricoes`
--
ALTER TABLE `inscricoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `alunosinscritos`
--
ALTER TABLE `alunosinscritos`
  ADD CONSTRAINT `tb_alunosInscritos_fk_aluno` FOREIGN KEY (`aluno`) REFERENCES `utilizadores` (`mail`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_alunosInscritos_fk_curso` FOREIGN KEY (`curso`) REFERENCES `cursos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `aulas`
--
ALTER TABLE `aulas`
  ADD CONSTRAINT `tb_aulas_fk` FOREIGN KEY (`curso`) REFERENCES `cursos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `cursos`
--
ALTER TABLE `cursos`
  ADD CONSTRAINT `tb_cursos_fk` FOREIGN KEY (`docente`) REFERENCES `utilizadores` (`mail`);

--
-- Limitadores para a tabela `inscricoes`
--
ALTER TABLE `inscricoes`
  ADD CONSTRAINT `tb_inscricoes_fk_aluno` FOREIGN KEY (`aluno`) REFERENCES `utilizadores` (`mail`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_inscricoes_fk_curso` FOREIGN KEY (`curso`) REFERENCES `cursos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
