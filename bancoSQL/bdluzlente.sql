-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 11/06/2025 às 02:06
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `bdluzlente`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `nome` varchar(80) NOT NULL,
  `sobrenome` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `telefone` varchar(15) NOT NULL,
  `pacote` varchar(11) NOT NULL,
  `periodo1` date NOT NULL,
  `periodo2` date NOT NULL,
  `datapedido` date NOT NULL,
  `situacao` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pedidos`
--

INSERT INTO `pedidos` (`id`, `nome`, `sobrenome`, `email`, `telefone`, `pacote`, `periodo1`, `periodo2`, `datapedido`, `situacao`) VALUES
(1, 'Lucas', 'Morais', 'lucas.roberto.gma@gmail.com', '(11) 97266-9938', 'Premium', '2025-06-11', '2025-06-18', '2025-06-11', 'Aguardando'),
(2, 'Lucas', 'Morais', 'lucas.gma@gmail.com', '11972669938', 'Exclusivo', '2025-06-17', '2025-06-24', '2025-06-11', 'Aguardando'),
(3, 'Lucas', 'Martins', 'lucas.martins@gmail.com', '(11) 91234-5678', 'Essencial', '2025-01-05', '2025-01-10', '2025-01-01', 'Aguardando'),
(4, 'Beatriz', 'Ramos', 'beatriz.ramos@hotmail.com', '(21) 92345-6789', 'Premium', '2025-03-12', '2025-03-17', '2025-03-01', 'Confirmado'),
(5, 'Thiago', 'Lopes', 'thiago.lopes@outlook.com', '(31) 93456-7890', 'Exclusivo', '2025-04-20', '2025-04-25', '2025-04-15', 'Cancelado'),
(6, 'Camila', 'Azevedo', 'camila.azevedo@yahoo.com', '(41) 94567-8901', 'Essencial', '2025-05-10', '2025-05-15', '2025-05-05', 'Atendido'),
(7, 'Fernando', 'Teixeira', 'fernando.teixeira@msn.com', '(51) 95678-9012', 'Premium', '2025-06-01', '2025-06-06', '2025-05-28', 'Recusado'),
(8, 'Juliana', 'Gomes', 'juliana.gomes@gmail.com', '(61) 96789-0123', 'Exclusivo', '2025-07-22', '2025-07-27', '2025-07-15', 'Confirmado'),
(9, 'Daniel', 'Alves', 'daniel.alves@hotmail.com', '(71) 97890-1234', 'Essencial', '2025-08-14', '2025-08-19', '2025-08-10', 'Aguardando'),
(10, 'Larissa', 'Ferreira', 'larissa.ferreira@outlook.com', '(81) 98901-2345', 'Premium', '2025-09-05', '2025-09-10', '2025-08-30', 'Cancelado'),
(11, 'André', 'Moura', 'andre.moura@yahoo.com', '(91) 99012-3456', 'Exclusivo', '2026-01-18', '2026-01-23', '2026-01-10', 'Atendido'),
(12, 'Patrícia', 'Nunes', 'patricia.nunes@msn.com', '(31) 90123-4567', 'Essencial', '2026-02-09', '2026-02-14', '2026-02-01', 'Recusado');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
