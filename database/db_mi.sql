-- ================================================================
-- SISTEMA BASE DE DADOS MINISTÉRIO DO INTERIOR (DB_MI)
-- REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE (RDTL)
-- Converted from Microsoft Access (MI_2.accdb) to MySQL
-- Date: November 2026
-- Charset: utf8mb4 / Collation: utf8mb4_unicode_ci
-- ================================================================

SET FOREIGN_KEY_CHECKS=0;
DROP DATABASE IF EXISTS `db_mi`;
CREATE DATABASE `db_mi` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_mi`;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL UNIQUE,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','admin','user') NOT NULL DEFAULT 'user',
  `employee_id` varchar(50) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Ativu',
  `avatar` varchar(255) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `employee_id`, `status`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 'Super Administrador MI', 'superadmin', 'superadmin@mi.gov.tl', '$2y$10$dzmjTaLza51/FYLQg1tKDOaTv2hocmk98DEwmCzzBKCXfsXogPleK', 'superadmin', NULL, 'Ativu', NOW(), NOW(), NOW()),
(2, 'Benjamin Pereira Gama (Admin DNRH)', 'admin', 'admin@mi.gov.tl', '$2y$10$dzmjTaLza51/FYLQg1tKDOaTv2hocmk98DEwmCzzBKCXfsXogPleK', 'admin', '910-5', 'Ativu', NOW(), NOW(), NOW()),
(3, 'DNRH Staff (Utilizador Konsulta)', 'user', 'user@mi.gov.tl', '$2y$10$Gp3uqfgnD6vvrHgtqrl5X.BthUlqKDrb0zdx1zSGqYvatjR7wQ3ii', 'user', '000004776', 'Ativu', NOW(), NOW(), NOW()),
(4, 'Ernania da Costa Ximenes', 'ernania', 'ernania@mi.gov.tl', '$2y$10$Gp3uqfgnD6vvrHgtqrl5X.BthUlqKDrb0zdx1zSGqYvatjR7wQ3ii', 'user', '27124-1', 'Ativu', NULL, NOW(), NOW()),
(5, 'Cecilia dos Santos Martins', 'cecilia', 'cecilia@mi.gov.tl', '$2y$10$Gp3uqfgnD6vvrHgtqrl5X.BthUlqKDrb0zdx1zSGqYvatjR7wQ3ii', 'user', '00009828', 'Ativu', NULL, NOW(), NOW());

-- --------------------------------------------------------
-- Table: funcionarios (derived from CENTRO_DATA)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `funcionarios`;
CREATE TABLE `funcionarios` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `numero_id` varchar(50) NOT NULL UNIQUE,
  `titlu` varchar(50) DEFAULT NULL,
  `naran_kompletu` varchar(255) NOT NULL,
  `sexo` enum('MANE','FETO') NOT NULL DEFAULT 'MANE',
  `data_moris` date DEFAULT NULL,
  `idade` int(11) DEFAULT NULL,
  `fatin_moris` varchar(150) DEFAULT NULL,
  `municipio_moris` varchar(100) DEFAULT NULL,
  `posto_moris` varchar(100) DEFAULT NULL,
  `suco_moris` varchar(100) DEFAULT NULL,
  `aldeia_moris` varchar(100) DEFAULT NULL,
  `hela_fatin` varchar(255) DEFAULT NULL,
  `municipio_hela` varchar(100) DEFAULT NULL,
  `posto_hela` varchar(100) DEFAULT NULL,
  `suco_hela` varchar(100) DEFAULT NULL,
  `aldeia_hela` varchar(100) DEFAULT NULL,
  `nacionalidade` varchar(100) DEFAULT 'Timorense',
  `religiao` varchar(50) DEFAULT 'Katolika',
  `estado_civil` varchar(50) DEFAULT 'Kazadu',
  `oan_mane` int(11) DEFAULT 0,
  `oan_feto` int(11) DEFAULT 0,
  `total_oan` int(11) DEFAULT 0,
  `status_servisu` varchar(50) NOT NULL DEFAULT 'Ativu',
  `fatin_servisu` varchar(150) DEFAULT 'Díli',
  `distrito_servisu` varchar(100) DEFAULT 'Díli',
  `data_nomeacao` date DEFAULT NULL,
  `data_comesa_servisu` date DEFAULT NULL,
  `data_remata_servisu` date DEFAULT NULL,
  `estrutura` varchar(150) DEFAULT NULL,
  `diresaun_geral` varchar(150) DEFAULT NULL,
  `diresaun_nacional` varchar(150) DEFAULT NULL,
  `departamento` varchar(150) DEFAULT NULL,
  `seksaun` varchar(150) DEFAULT NULL,
  `cargo` varchar(150) DEFAULT NULL,
  `categoria` varchar(100) DEFAULT NULL,
  `relasaun_juridiku` varchar(100) DEFAULT 'Permanente',
  `nivel` varchar(50) DEFAULT NULL,
  `grau` varchar(50) DEFAULT NULL,
  `escalao` varchar(50) DEFAULT NULL,
  `vencimento_salario` decimal(10,2) DEFAULT 0.00,
  `vencimento_cargo` decimal(10,2) DEFAULT 0.00,
  `habilitacao_literaria` varchar(150) DEFAULT NULL,
  `espesialidade` varchar(150) DEFAULT NULL,
  `numero_mobile` varchar(50) DEFAULT NULL,
  `numero_telefone` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `grupo_sanguineo` varchar(10) DEFAULT 'O',
  `banco` varchar(100) DEFAULT 'BNU Timor',
  `numero_rekening_banco` varchar(100) DEFAULT NULL,
  `no_cartao_eleitoral` varchar(100) DEFAULT NULL,
  `no_bilhete_identidade` varchar(100) DEFAULT NULL,
  `no_unique_id` varchar(100) DEFAULT NULL,
  `no_payroll` varchar(100) DEFAULT NULL,
  `fotografia` varchar(255) DEFAULT NULL,
  `observacao` text DEFAULT NULL,
  `operador_mudanca` varchar(100) DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_numero_id` (`numero_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `funcionarios` (`numero_id`, `titlu`, `naran_kompletu`, `sexo`, `data_moris`, `idade`, `fatin_moris`, `municipio_moris`, `hela_fatin`, `municipio_hela`, `posto_hela`, `suco_hela`, `estado_civil`, `religiao`, `cargo`, `diresaun_nacional`, `relasaun_juridiku`, `grau`, `escalao`, `vencimento_salario`, `habilitacao_literaria`, `espesialidade`, `numero_mobile`, `email`, `status_servisu`, `banco`, `numero_rekening_banco`, `created_at`, `updated_at`) VALUES
('000000006', 'Sra.', 'Paulina Mendonça Soares', 'FETO', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Oficial de Arquivo e Documentação', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'B', '2°', 510, 'Licenciatura', 'Administração Geral', '+670 77587136', 'paulina.soares@mi.gov.tl', 'Ativu', '', '120-284833-01', NOW(), NOW()),
('000000021', 'Sra.', 'Saturnina Ribeiro Freitas', 'FETO', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Técnica de Apoio Jurídico', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'B', '1°', 480, 'Licenciatura', 'Administração Geral', '+670 77123223', 'saturnina.freitas@mi.gov.tl', 'Ativu', '', '120-475391-01', NOW(), NOW()),
('00003522', 'Sr.', 'Grinaldo da Silva Pinto', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Chefe de Secção de Logística', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'C', '4°', 424, 'Licenciatura', 'Administração Geral', '+670 77112028', 'grinaldo.pinto@mi.gov.tl', 'Ativu', '', '120-266374-01', NOW(), NOW()),
('000004776', 'Bach.', 'Mariana Baptista Guterres', 'FETO', '1982-08-20', 38, 'Viqueque', 'Viqueque', 'Bidau, Dili', 'Dili', 'Nain Feto', 'Bidau Santana', 'Kazadu', 'Katolika', 'Oficial de Recursos Humanos', 'Direcção Nacional de Recursos Humanos', 'Permanente', 'C', '3°', 450, 'Bacharelato em Gestão', 'Administração', '+670 77319328', 'mariana.guterres@mi.gov.tl', 'Ativu', '', '120-004776-02', NOW(), NOW()),
('00008470', 'Sr.', 'Avelino da Conceição', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Oficial de Transportes e Património', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'D', '2°', 340, 'Licenciatura', 'Administração Geral', '+670 77730347', 'avelino.conceição@mi.gov.tl', 'Ativu', '', '120-510261-01', NOW(), NOW()),
('00009760', 'Sr.', 'Januário Alves Moreira', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Técnico de Informática e Sistemas', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'B', '3°', 580, 'Licenciatura', 'Administração Geral', '+670 77757909', 'januário.moreira@mi.gov.tl', 'Ativu', '', '120-674056-01', NOW(), NOW()),
('00009828', 'Lic.', 'Cecilia dos Santos Martins', 'FETO', '1988-11-03', 38, 'Maliana', 'Bobonaro', 'Delta 1, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Solteiru', 'Katolika', 'Técnica de Finanças e Contabilidade', 'Direcção-Geral de Administração e Finanças', 'Permanente', 'B', '1°', 550, 'Licenciatura em Finanças', 'Finanças Públicas', '+670 77260374', 'cecilia.martins@mi.gov.tl', 'Ativu', '', '01-009828-03', NOW(), NOW()),
('00010453', 'Sr.', 'José Maria dos Reis', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Motorista Oficial de Protocolo', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'E', '1°', 260, 'Licenciatura', 'Administração Geral', '+670 77857750', 'josé.reis@mi.gov.tl', 'Ativu', '', '120-435542-01', NOW(), NOW()),
('00011553', 'Sr.', 'António Francisco Belo', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Agente de Segurança e Portaria', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'E', '2°', 275, 'Licenciatura', 'Administração Geral', '+670 77274064', 'antónio.belo@mi.gov.tl', 'Ativu', '', '120-669930-01', NOW(), NOW()),
('00011556', 'Sra.', 'Francisca da Costa Neves', 'FETO', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Secretária Executiva do Gabinete', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'C', '2°', 390, 'Licenciatura', 'Administração Geral', '+670 77833210', 'francisca.neves@mi.gov.tl', 'Ativu', '', '120-840842-01', NOW(), NOW()),
('00011557', 'Sra.', 'Meliana de Jesus Pires', 'FETO', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Oficial de Recursos Humanos Adjunta', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'C', '1°', 365, 'Licenciatura', 'Administração Geral', '+670 77414361', 'meliana.pires@mi.gov.tl', 'Ativu', '', '120-535401-01', NOW(), NOW()),
('00011561', 'Sr.', 'Atoy Lim da Silva', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Técnico de Planeamento e Estatística', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'B', '2°', 520, 'Licenciatura', 'Administração Geral', '+670 77752270', 'atoy.silva@mi.gov.tl', 'Ativu', '', '120-659454-01', NOW(), NOW()),
('00011562', 'Sra.', 'Judith Amaral de Oliveira', 'FETO', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Oficial de Atendimento ao Público', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'D', '3°', 360, 'Licenciatura', 'Administração Geral', '+670 77106183', 'judith.oliveira@mi.gov.tl', 'Ativu', '', '120-423076-01', NOW(), NOW()),
('00011563', 'Sr.', 'Ananias Caunan da Cruz', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Oficial de Vistorias e Segurança', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'C', '3°', 410, 'Licenciatura', 'Administração Geral', '+670 77625888', 'ananias.cruz@mi.gov.tl', 'Ativu', '', '120-351597-01', NOW(), NOW()),
('00011571', 'Sr.', 'Anoman Bana Tilman', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Técnico de Auditoria Interna', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'B', '1°', 490, 'Licenciatura', 'Administração Geral', '+670 77605941', 'anoman.tilman@mi.gov.tl', 'Ativu', '', '120-908371-01', NOW(), NOW()),
('00011573', 'Sra.', 'Ave Maria da Conceição', 'FETO', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Tesoureira do Ministério', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'C', '4°', 435, 'Licenciatura', 'Administração Geral', '+670 77160775', 'ave.conceição@mi.gov.tl', 'Ativu', '', '120-650110-01', NOW(), NOW()),
('00011576', 'Sr.', 'Domingos Savio Ferreira', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Chefe de Secção de Pessoal', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'C', '3°', 424, 'Licenciatura', 'Administração Geral', '+670 77168575', 'domingos.ferreira@mi.gov.tl', 'Ativu', '', '120-183580-01', NOW(), NOW()),
('00011577', 'Sra.', 'Filomena de Jesus Carvalho', 'FETO', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Técnica de Formação Contínua', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'B', '2°', 510, 'Licenciatura', 'Administração Geral', '+670 77359544', 'filomena.carvalho@mi.gov.tl', 'Ativu', '', '120-697060-01', NOW(), NOW()),
('00011579', 'Sr.', 'Gaspar Fernandes da Silva', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Técnico de Apoio a Vítimas e Emergência', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'C', '1°', 380, 'Licenciatura', 'Administração Geral', '+670 77970389', 'gaspar.silva@mi.gov.tl', 'Ativu', '', '120-405151-01', NOW(), NOW()),
('00011612', 'Sra.', 'Helena Maria Soares', 'FETO', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Oficial de Relações Públicas e Mídia', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'B', '1°', 485, 'Licenciatura', 'Administração Geral', '+670 77432512', 'helena.soares@mi.gov.tl', 'Ativu', '', '120-964066-01', NOW(), NOW()),
('000011877', 'Sr.', 'Funsionáriu MI 000011877', 'MANE', '1988-01-01', 38, 'Dili', 'Dili', 'Dili', 'Dili', 'Vera Cruz', 'Caicoli', 'Kazadu', 'Katolika', 'Técnico Administrativo', 'Direcção Nacional de Recursos Humanos', 'Permanente', 'C', '1°', 360, 'Ensino Secundário', 'Administração', '+670 77444086', 'staff.000011877@mi.gov.tl', 'Ativu', '', '120-895891-01', NOW(), NOW()),
('27124-1', 'Lic.', 'Ernania da Costa Ximenes', 'FETO', '1986-04-12', 38, 'Baucau', 'Baucau', 'Becora, Dili', 'Dili', 'Cristo Rei', 'Becora', 'Kazadu', 'Katolika', 'Técnico Administrativo Sénior', 'Gabinete de Inspecção e Auditoria', 'Permanente', 'B', '2°', 634, 'Licenciatura em Administração Pública', 'Administração e Logística', '+670 77319328', 'ernania.ximenes@mi.gov.tl', 'Ativu', '', '135-0027124-01', NOW(), NOW()),
('32924-0', 'Sr.', 'Inácio da Costa Pereira', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Técnico de Infraestruturas e Obras', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'B', '4°', 610, 'Licenciatura', 'Administração Geral', '+670 77607963', 'inácio.pereira@mi.gov.tl', 'Ativu', '', '120-999833-01', NOW(), NOW()),
('33121-0', 'Sr.', 'Jacinto dos Santos Ribeiro', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Oficial de Telecomunicações', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'C', '2°', 400, 'Licenciatura', 'Administração Geral', '+670 77706004', 'jacinto.ribeiro@mi.gov.tl', 'Ativu', '', '120-986324-01', NOW(), NOW()),
('910-5', 'Lic.', 'Benjamin Pereira Gama', 'MANE', '1975-06-15', 38, 'Lospalos', 'Lautem', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Chefe Departamento de Recursos Humanos', 'Direcção Nacional de Recursos Humanos', 'Permanente', 'A', '4°', 955, 'Mestrado em Gestão Pública', 'Recursos Humanos', '+670 77260374', 'benjamin.gama@mi.gov.tl', 'Ativu', '', '120-009105-01', NOW(), NOW()),
('SES-193-2011', 'Sr.', 'Lourenço de Sousa Borges', 'MANE', '1985-05-10', 38, 'Dili', 'Dili', 'Comoro, Dili', 'Dili', 'Dom Aleixo', 'Comoro', 'Kazadu', 'Katolika', 'Director Nacional Adjunto de Segurança', 'Direcção-Geral da Administração e Finanças', 'Permanente', 'A', '3°', 755, 'Licenciatura', 'Administração Geral', '+670 77365734', 'lourenço.borges@mi.gov.tl', 'Ativu', '', '120-701078-01', NOW(), NOW());

-- --------------------------------------------------------
-- Table: colocacoes (from TABELA_COLOCACAO)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `colocacoes`;
CREATE TABLE `colocacoes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `funcionario_id` varchar(50) NOT NULL,
  `numero` varchar(50) DEFAULT NULL,
  `modifikasaun` varchar(100) DEFAULT NULL,
  `ministerio` varchar(150) DEFAULT NULL,
  `diresaun_geral` varchar(150) DEFAULT NULL,
  `diresaun_nacional` varchar(150) DEFAULT NULL,
  `departamento` varchar(150) DEFAULT NULL,
  `seksaun` varchar(150) DEFAULT NULL,
  `municipio_servisu` varchar(100) DEFAULT NULL,
  `data_ministerio` date DEFAULT NULL,
  `data_diresaun_geral` date DEFAULT NULL,
  `data_diresaun_nacional` date DEFAULT NULL,
  `data_departamento` date DEFAULT NULL,
  `obs` text DEFAULT NULL,
  `operador_mudanca` varchar(100) DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_colocacao_func` (`funcionario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `colocacoes` (`funcionario_id`, `numero`, `modifikasaun`, `ministerio`, `diresaun_geral`, `diresaun_nacional`, `departamento`, `municipio_servisu`, `data_ministerio`, `data_diresaun_geral`, `data_diresaun_nacional`, `data_departamento`, `obs`, `operador_mudanca`, `created_at`, `updated_at`) VALUES
('27124-1', '220730-0001', '-', 'MINISTERIO DEFESA E SEGURANCA', 'GABINETE DE INSPEÇÃO E AUDITORIA', 'GABINETE DE INSPEÇÃO E AUDITORIA', '', 'DILI', '2009-12-01', '2009-12-01', '2009-12-01', NULL, '', 'bgama', NOW(), NOW()),
('27124-1', '220730-0002', '-', 'MINISTERIO DO INTERIOR', 'GABINETE DE INSPEÇÃO E AUDITORIA', 'DN-SES-GIS', '', 'DILI', '2009-12-01', '2015-03-11', '2015-03-11', NULL, '', 'bgama', NOW(), NOW()),
('27124-1', '220730-0003', '-', 'MINISTERIO DO INTERIOR', 'GABINETE DE INSPEÇÃO E AUDITORIA', 'GABINETE DE INSPEÇÃO E AUDITORIA', 'DEPARTAMENTO DE APOIO ADMINISTRATIVO E LOGISTIKA', 'DILI', '2015-03-11', '2019-07-10', '2019-07-10', '2019-07-10', '', 'bgama', NOW(), NOW()),
('27124-1', '220730-0004', 'CONCURSO', 'MINISTERIO DO PLANO E ORDENAMENTO', 'GABINETE DE INSPEÇÃO E AUDITORIA INTERNA', 'GABINETE DE INSPEÇÃO E AUDITORIA INTERNA', '', 'DILI', '2020-12-17', '2022-07-29', '2022-07-29', NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-0001', '-', 'Secretaria de Estado da Segurança', 'Gabinete Director Geral', 'Direcção Nacional Segurança Edificios Públicos - Dili', '', 'DILI', '2002-05-20', '2002-05-20', '2002-05-20', NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-0002', '-', 'Secretaria de Estado da Segurança', 'Gabinete Director Geral', 'Direcção Nacional da Administração', 'Departamento de Recursos Humanos', 'DILI', '2002-05-20', '2002-05-20', '2009-06-16', '2009-06-16', '', 'bgama', NOW(), NOW()),
('910-5', '220801-0003', '-', '-MI', 'GABINETE DIRECTOR GERAL - 2015', 'Direcção Nacional Aprovisionamento', 'Direcção Nacional Aprovisionamento', 'DILI', '2002-05-20', '2015-11-03', '2015-11-03', '2015-11-03', '', 'bgama', NOW(), NOW()),
('910-5', '220801-0004', '-', '-MI', 'Direção-Geral da Administração e Finanças', 'Direção Nacional de Recursos Humanos', 'Departamento de Formação', 'DILI', '2015-11-03', '2019-10-07', '2019-10-07', '2019-10-07', '', 'bgama', NOW(), NOW()),
('910-5', '220801-0005', '-', '-MPO', 'Direção Geral de Administração e Finanças', 'Direção Nacional de Aprovisionamento e Logística', '', 'DILI', '2020-07-12', '2020-12-17', '2020-12-17', '2020-12-17', '', 'bgama', NOW(), NOW()),
('910-5', '220801-0006', '-', 'MI', 'Gabinete de Planeamento Estratégico e Assessoria', 'GPEA', '', 'DILI', '2021-06-01', '2021-06-01', '2021-06-01', NULL, '', 'bgama', NOW(), NOW());

-- --------------------------------------------------------
-- Table: funcoes (from TABELA_FUNCAO)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `funcoes`;
CREATE TABLE `funcoes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `funcionario_id` varchar(50) NOT NULL,
  `numero` varchar(50) DEFAULT NULL,
  `alteracao` varchar(100) DEFAULT NULL,
  `categoria_alteracao` varchar(50) DEFAULT NULL,
  `no_acto` varchar(50) DEFAULT NULL,
  `categoria_acto` varchar(50) DEFAULT NULL,
  `relasaun_juridiko` varchar(100) DEFAULT NULL,
  `grau` varchar(100) DEFAULT NULL,
  `eskalaun` varchar(50) DEFAULT NULL,
  `indice` varchar(50) DEFAULT NULL,
  `suplementu` decimal(10,2) DEFAULT 0.00,
  `data_hahu` date DEFAULT NULL,
  `data_remata` date DEFAULT NULL,
  `obs` text DEFAULT NULL,
  `operador_mudanca` varchar(100) DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_funcao_func` (`funcionario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `funcoes` (`funcionario_id`, `numero`, `alteracao`, `categoria_alteracao`, `no_acto`, `categoria_acto`, `relasaun_juridiko`, `grau`, `eskalaun`, `indice`, `suplementu`, `data_hahu`, `data_remata`, `obs`, `operador_mudanca`, `created_at`, `updated_at`) VALUES
('27124-1', '220730-070', 'CONTRATACAO', '1', '', '3', 'CONTRATO DE TRABALHO', 'TECNICO ADMINISTRATIVO GRAU E', '1°', '166', 0, '2009-12-01', '2009-12-31', '', 'bgama', NOW(), NOW()),
('27124-1', '220730-071', 'CONTRATACAO', '1', '', '3', 'CONTRATO DE TRABALHO', 'TECNICO ADMINISTRATIVO GRAU E', '1°', '166', 0, '2010-01-01', '2010-12-31', '', 'bgama', NOW(), NOW()),
('27124-1', '220730-072', 'PROGRESAUN', '1', '', '1', 'PERMANENTE', 'TECNICO ADMINISTRATIVO GRAU E', '2°', '174', 0, '2011-07-01', '2014-07-01', '', 'bgama', NOW(), NOW()),
('27124-1', '220730-073', 'CONTRATACAO', '1', '', '3', 'CONTRATO DE TRABALHO', 'TECNICO ADMINISTRATIVO GRAU E', '1°', '166', 0, '2010-07-01', '2010-12-31', '', 'bgama', NOW(), NOW()),
('27124-1', '220730-074', 'MUDANSA VALOR ESCALAO', '1', '', '1', 'PERMANENTE', 'TECNICO ADMINISTRATIVO GRAU E', '2°', '210', 0, '2014-07-01', '2017-01-01', '', 'bgama', NOW(), NOW()),
('27124-1', '220730-075', 'CONTRATACAO', '1', '', '3', 'CONTRATO DE TRABALHO', 'TECNICO ADMINISTRATIVO GRAU E', '1°', '166', 0, '2011-01-01', '2011-06-30', '', 'bgama', NOW(), NOW()),
('27124-1', '220730-076', 'PROGRESAUN', '1', '', '1', 'PERMANENTE', 'TECNICO ADMINISTRATIVO GRAU E', '3°', '216', 0, '2011-07-01', '2017-07-01', '', 'bgama', NOW(), NOW()),
('27124-1', '220730-077', 'CONTRATACAO', '1', '', '3', 'CONTRATO DE TRABALHO', 'TECNICO ADMINISTRATIVO GRAU E', '1°', '166', 0, '2011-07-01', '2011-12-31', '', 'bgama', NOW(), NOW()),
('27124-1', '220730-078', 'PROGRESAUN', '1', '', '1', 'PERMANENTE', 'TECNICO ADMINISTRATIVO GRAU E', '4°', '223', 0, '2011-07-01', '2020-07-01', '', 'bgama', NOW(), NOW()),
('27124-1', '220730-079', 'PROMOSAUN', '1', '', '1', 'PERMANENTE', 'TECNICO PROFESIONAL GRAU D', '1°', '272', 0, '2022-01-01', '2022-01-01', '', 'bgama', NOW(), NOW()),
('27124-1', '220730-080', 'PROMOSAUN', '1', '', '1', 'PERMANENTE', 'TECNICO PROFESIONAL GRAU C', '1°', '343', 0, '2022-07-29', '2022-07-29', '', 'bgama', NOW(), NOW()),
('910-5', '220801-001', 'ADMISSAO OU INGRESSO', '1', '', '1', 'PERMANENTE', 'ASSISTENTE GRAU G', '3°', '123', 0, '2002-05-20', '2002-05-20', '', 'bgama', NOW(), NOW()),
('910-5', '220801-002', 'RECONVERSAO OU RECLASSIFICACAO', '1', '', '1', 'PERMANENTE', 'TECNICO PROFESIONAL GRAU C', '1°', '298', 0, '2002-05-20', '2009-01-01', '', 'bgama', NOW(), NOW()),
('910-5', '220801-003', 'NOMEASAUN CARGO', '1', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'CHEFE DE DEPARTAMENTO', '1°', '425', 0, '2002-05-20', '2010-12-16', '', 'bgama', NOW(), NOW()),
('910-5', '220801-004', 'NOMEASAUN CARGO', '1', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'CHEFE DE DEPARTAMENTO', '1°', '425', 0, '2002-05-20', '2012-12-13', '', 'bgama', NOW(), NOW()),
('910-5', '220801-005', 'NOMEASAUN CARGO', '1', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'CHEFE DE DEPARTAMENTO', '2°', '510', 0, '2002-05-20', '2012-12-13', '', 'bgama', NOW(), NOW()),
('910-5', '220801-006', 'REGRESSO A SITUACAO', '1', '', '1', 'PERMANENTE', 'TECNICO PROFESIONAL GRAU C', '2°', '310', 0, '2009-01-01', '2012-01-01', '', 'bgama', NOW(), NOW()),
('910-5', '220801-007', 'NOMEASAUN CARGO', '1', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'CHEFE DE DEPARTAMENTO', '2°', '510', 0, '2012-12-09', '2014-07-29', '', 'bgama', NOW(), NOW()),
('910-5', '220801-008', 'REGRESSO A SITUACAO', '1', '', '1', 'PERMANENTE', 'TECNICO PROFESIONAL GRAU C', '2°', '310', 0, '2009-01-01', '2012-01-01', '', 'bgama', NOW(), NOW()),
('910-5', '220801-009', 'NAO EXERCICIO', '1', '', '1', 'PERMANENTE', 'TECNICO PROFESIONAL GRAU C', '2°', '310', 0, '2009-01-01', '2012-01-01', '', 'bgama', NOW(), NOW()),
('910-5', '220801-010', 'PROGRESAUN', '1', '', '1', 'PERMANENTE', 'TECNICO PROFESIONAL GRAU C', '3°', '323', 0, '2009-01-01', '2014-01-01', '', 'bgama', NOW(), NOW()),
('910-5', '220801-011', 'NOMEASAUN CARGO', '1', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'DIRETOR (A) NACIONAL', '2°', '725', 0, '2016-02-26', '2016-08-26', '', 'bgama', NOW(), NOW()),
('910-5', '220801-012', 'REGRESSO A SITUACAO', '1', '', '1', 'PERMANENTE', 'TECNICO PROFESIONAL GRAU C', '3°', '323', 0, '2009-01-01', '2014-01-01', '', 'bgama', NOW(), NOW()),
('910-5', '220801-013', 'NOMEASAUN CARGO', '1', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'DIRETOR (A) NACIONAL', '2°', '725', 0, '2016-09-06', '2017-03-06', '', 'bgama', NOW(), NOW()),
('910-5', '220801-014', 'PROGRESAUN', '1', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'DIRETOR (A) NACIONAL', '2°', '380', 0, '2016-09-06', '2016-09-06', '', 'bgama', NOW(), NOW()),
('910-5', '220801-015', 'NOMEASAUN CARGO', '1', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'DIRETOR (A) NACIONAL', '2°', '375', 380, '2017-02-24', '2018-02-24', '', 'bgama', NOW(), NOW()),
('910-5', '220801-016', 'REGRESSO A SITUACAO', '1', '', '1', 'PERMANENTE', 'TECNICO PROFESIONAL GRAU C', '4°', '375', 0, '2009-01-01', '2017-01-01', '', 'bgama', NOW(), NOW()),
('910-5', '220801-017', 'PROMOSAUN', '1', '', '1', 'PERMANENTE', 'TECNICO SUPERIOR GRAU B', '1°', '430', 0, '2018-06-18', '2018-06-18', '', 'bgama', NOW(), NOW()),
('910-5', '220801-018', 'PROGRESAUN', '1', '', '1', 'PERMANENTE', 'TECNICO SUPERIOR GRAU B', '2°', '443', 0, '2018-06-18', '2020-06-01', '', 'bgama', NOW(), NOW()),
('910-5', '220801-019', 'NOMEASAUN CARGO', '2', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'DIRETOR (A) NACIONAL', '2°', '443', 380, '2021-01-06', '2021-06-30', '', 'bgama', NOW(), NOW()),
('910-5', '220801-020', 'NOMEASAUN CARGO', '2', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'DIRETOR (A) NACIONAL', '2°', '443', 380, '2021-07-01', '2021-12-31', '', 'bgama', NOW(), NOW()),
('910-5', '220801-021', 'NOMEASAUN CARGO', '2', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'DIRETOR (A) NACIONAL', '2°', '443', 380, '2022-01-01', '2022-06-30', '', 'bgama', NOW(), NOW()),
('910-5', '220801-022', 'NOMEASAUN CARGO', '2', '', '1', 'NOMEACAO EM COMISSAO DE SERVISU', 'DIRETOR (A) NACIONAL', '2°', '443', 380, '2022-07-01', '2022-12-31', '', 'bgama', NOW(), NOW());

-- --------------------------------------------------------
-- Table: escaloes_avaliacoes (from TABELA SCALAO)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `escaloes_avaliacoes`;
CREATE TABLE `escaloes_avaliacoes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `funcionario_id` varchar(50) NOT NULL,
  `numero` varchar(50) DEFAULT NULL,
  `nivel_actual` varchar(50) DEFAULT NULL,
  `tipo_avaliasaun` varchar(100) DEFAULT NULL,
  `periodu_hahu` date DEFAULT NULL,
  `periodu_remata` date DEFAULT NULL,
  `homologacao` date DEFAULT NULL,
  `categoria` varchar(100) DEFAULT NULL,
  `ministerio` varchar(100) DEFAULT NULL,
  `ano_avaliasaun` varchar(50) DEFAULT NULL,
  `scalao_actual` varchar(50) DEFAULT NULL,
  `ano_actual` varchar(50) DEFAULT NULL,
  `pontos` int(11) DEFAULT NULL,
  `kualidade` varchar(100) DEFAULT NULL,
  `status_actual` varchar(50) DEFAULT NULL,
  `avaliacao` varchar(100) DEFAULT NULL,
  `visto` tinyint(1) DEFAULT 0,
  `data_progresaun` date DEFAULT NULL,
  `obs` text DEFAULT NULL,
  `operador_mudanca` varchar(100) DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_escalao_func` (`funcionario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `escaloes_avaliacoes` (`funcionario_id`, `numero`, `nivel_actual`, `tipo_avaliasaun`, `periodu_hahu`, `periodu_remata`, `homologacao`, `categoria`, `ministerio`, `ano_avaliasaun`, `scalao_actual`, `ano_actual`, `pontos`, `kualidade`, `status_actual`, `avaliacao`, `visto`, `data_progresaun`, `obs`, `operador_mudanca`, `created_at`, `updated_at`) VALUES
('27124-1', '220801-1001', '3', 'ORDINARIO', '2010-01-01', '2010-12-31', '2011-02-20', 'TECNICO ADMINISTRATIVO GRAU E', 'MDS', '2010', '1°', '2010', 31, '', '', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('27124-1', '220801-1002', '3', 'ORDINARIO', '2011-01-01', '2011-12-31', '2012-05-26', 'TECNICO ADMINISTRATIVO GRAU E', 'MDS', '2011', '1°', '2011', 29, '', '', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('27124-1', '220801-1003', '3', 'ORDINARIO', '2012-01-01', '2012-12-31', '2013-03-14', 'TECNICO ADMINISTRATIVO GRAU E', 'MDS', '2012', '1°', '2012', 26, '', 'SAE', '', 0, NULL, 'PROGRESSÃO', 'bgama', NOW(), NOW()),
('27124-1', '220801-1004', '3', 'ORDINARIO', '2013-01-01', '2013-12-31', '2014-03-14', 'TECNICO ADMINISTRATIVO GRAU E', 'MDS', '2013', '2°', '2013', 27, '', 'NAFATIN', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('27124-1', '220801-1005', '3', 'ORDINARIO', '2014-01-01', '2014-12-31', '2015-03-14', 'TECNICO ADMINISTRATIVO GRAU E', 'MDS', '2014', '2°', '2014', 27, '', 'NAFATIN', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('27124-1', '220801-1006', '3', 'ORDINARIO', '2015-01-01', '2015-12-31', '2016-01-13', 'TECNICO ADMINISTRATIVO GRAU E', 'MI', '2015', '2°', '2015', 27, '', 'SAE', '', 0, NULL, 'PROGRESSÃO', 'bgama', NOW(), NOW()),
('27124-1', '220801-1007', '3', 'ORDINARIO', '2016-01-01', '2016-12-31', '2017-02-20', 'TECNICO ADMINISTRATIVO GRAU E', 'MI', '2016', '3°', '2016', 28, '', 'NAFATIN', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('27124-1', '220801-1008', '3', 'ORDINARIO', '2017-01-01', '2017-12-31', '2018-01-10', 'TECNICO ADMINISTRATIVO GRAU E', 'MI', '2017', '3°', '2017', 30, '', 'NAFATIN', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('27124-1', '220801-1009', '3', 'ORDINARIO', '2018-01-01', '2018-12-31', '2019-06-07', 'TECNICO ADMINISTRATIVO GRAU E', 'MI', '2018', '3°', '2018', 31, '', 'SAE', '', 0, NULL, 'PROGRESSÃO', 'bgama', NOW(), NOW()),
('27124-1', '220801-1010', '3', 'ORDINARIO', '2019-01-01', '2019-12-31', '2020-03-25', 'TECNICO ADMINISTRATIVO GRAU E', 'MI', '2019', '4°', '2019', 32, '', 'NAFATIN', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('27124-1', '220801-1011', '3', 'ORDINARIO', '2020-01-01', '2020-12-31', '2021-08-11', 'TECNICO PROFESIONAL GRAU D', 'MI', '2020', '1°', '2020', 33, '', 'NAFATIN', '', 0, NULL, 'PROMOÇÃO', 'bgama', NOW(), NOW()),
('27124-1', '220801-1012', '4', 'ORDINARIO', '2021-01-01', '2021-12-31', '2022-03-12', 'TECNICO PROFESIONAL GRAU D', 'MI', '2021', '1°', '2021', 33, '', 'SAE', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-2001', '2', 'ORDINARIO', '2008-01-01', '2008-12-31', '2011-01-14', 'ASSISTENTE GRAU G', 'MSD', '2008', '3°', '2008', 31, '', '', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-2002', '5', 'ORDINARIO', '2009-01-01', '2009-12-31', '2010-02-04', 'CHEFE DE DEPARTAMENTO', 'MDS', '2009', '1°', '2009', 29, '', '', '', 0, NULL, '', 'nama', NOW(), NOW()),
('910-5', '220801-2003', '5', 'ORDINARIO', '2010-01-01', '2010-12-31', '2011-01-23', 'CHEFE DE DEPARTAMENTO', 'MDS', '2010', '1°', '2010', 31, '', '', '', 0, NULL, '', 'nama', NOW(), NOW()),
('910-5', '220801-2004', '5', 'ORDINARIO', '2011-01-01', '2011-12-31', '2012-03-10', 'CHEFE DE DEPARTAMENTO', 'MDS', '2011', '1°', '2011', 33, '', '', '', 0, NULL, '', 'nama', NOW(), NOW()),
('910-5', '220801-2005', '5', 'ORDINARIO', '2012-01-01', '2012-12-31', '2013-03-14', 'TECNICO PROFESIONAL GRAU C', 'MDS', '2012', '2°', '2012', 33, '', '', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-2006', '5', 'ORDINARIO', '2013-01-01', '2013-12-31', '2014-03-14', 'CHEFE DE DEPARTAMENTO', 'MDS', '2013', '2°', '2013', 33, '', '', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-2007', '5', 'ORDINARIO', '2015-01-01', '2015-12-31', '2016-01-13', 'TECNICO PROFESIONAL GRAU C', 'MI', '2015', '3°', '2015', 33, '', '', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-2008', '5', 'ORDINARIO', '2016-01-01', '2016-12-31', '2017-02-02', 'DIRETOR (A) NACIONAL', 'MI', '2016', '3°', '2016', 34, '', 'SAE', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-2009', '5', 'ORDINARIO', '2017-01-01', '2017-12-31', '2018-01-10', 'DIRETOR (A) NACIONAL', 'MI', '2017', '4°', '2017', 35, '', 'NAFATIN', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-2010', '6', 'ORDINARIO', '2018-01-01', '2018-12-31', '2019-06-07', 'TECNICO SUPERIOR GRAU B', 'MI', '2018', '1°', '2018', 35, '', 'SAE', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-2011', '6', 'ORDINARIO', '2019-01-01', '2019-12-31', '2020-04-08', 'TECNICO SUPERIOR GRAU B', 'MI', '2019', '1°', '2019', 35, '', 'NAFATIN', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-2012', '6', 'ORDINARIO', '2020-01-01', '2020-12-31', '2021-08-10', 'TECNICO SUPERIOR GRAU B', 'MPO', '2020', '2°', '2020', 35, '', 'SAE', '', 0, NULL, '', 'bgama', NOW(), NOW()),
('910-5', '220801-2013', '6', 'ORDINARIO', '2021-01-01', '2021-12-31', '2022-03-29', 'DIRETOR (A) NACIONAL', 'MPO', '2021', '2°', '2021', 36, '', 'NAFATIN', '', 0, NULL, '', 'bgama', NOW(), NOW());

-- --------------------------------------------------------
-- Table: cursos_formacoes (from 1CURSOS)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cursos_formacoes`;
CREATE TABLE `cursos_formacoes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `funcionario_id` varchar(50) NOT NULL,
  `tipo_treino` varchar(255) NOT NULL,
  `data_hahu` date DEFAULT NULL,
  `data_ikus` date DEFAULT NULL,
  `durante` varchar(100) DEFAULT NULL,
  `fatin_treino` varchar(150) DEFAULT NULL,
  `sertifikadu` tinyint(1) DEFAULT 0,
  `participantes` int(11) DEFAULT 0,
  `no_curso` varchar(50) DEFAULT NULL,
  `obs` text DEFAULT NULL,
  `operador_mudanca` varchar(100) DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_curso_func` (`funcionario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cursos_formacoes` (`funcionario_id`, `tipo_treino`, `data_hahu`, `data_ikus`, `durante`, `fatin_treino`, `sertifikadu`, `participantes`, `no_curso`, `obs`, `operador_mudanca`, `created_at`, `updated_at`) VALUES
('910-5', 'MULTY CULTURAL NATION IHA MALAYASIA', NULL, NULL, '', '', 0, 0, '', '', 'bgama', NOW(), NOW()),
('910-5', 'SECURITY OFFICIERS', '2000-06-06', '2000-06-10', '5 DIAS', 'INAP,DILI', 1, 0, '', 'CERTIFICADO', 'bgama', NOW(), NOW()),
('910-5', 'LINGUA PORTUGUÊS', '2000-07-11', '2000-09-08', '29 DIAS', 'ST.PETRUS COMORO', 1, 0, '', 'CERTIFICADO', 'bgama', NOW(), NOW()),
('910-5', 'COMPUTADOR', '2001-09-03', '2000-09-07', '5 DIAS', 'INAP,DILI', 1, 0, '', 'CERTIFICADO', 'bgama', NOW(), NOW()),
('910-5', 'LINGUA INGLES', '2002-05-27', '2002-07-05', '2 MES', 'INAP,DILI', 1, 0, '', 'CERTIFICADO', 'bgama', NOW(), NOW()),
('910-5', 'MONTANHISMO', '2003-09-29', '2003-09-17', '17 DIAS', 'CORPO BOMBEIROS,DILI', 1, 0, '', 'CERTIFICADO', 'bgama', NOW(), NOW()),
('910-5', 'COMPUTADOR', '2005-07-19', '2005-07-11', '24 DIAS', 'ACADEMIA DA POLICIA', 1, 0, '', 'CERTIFICADO', 'bgama', NOW(), NOW()),
('910-5', 'DESIMINAÇÃO LEI FUNÇÃO PÚBLICO', '2006-01-17', '2006-01-18', '2 DIAS', 'INAP,DILI', 1, 0, '', 'CERTIFICADO', 'bgama', NOW(), NOW()),
('910-5', 'GESTÃO ESCRITORIO', '2007-01-22', '2007-01-26', '5 DIAS', 'INAP,DILI', 1, 0, '', 'CERTIFICADO', 'bgama', NOW(), NOW()),
('910-5', 'LEVEL MANAGER', '2007-10-15', '2007-10-26', '12 DIAS', 'IOB,DILI', 1, 0, '', '', 'bgama', NOW(), NOW()),
('910-5', 'LIVING VALUES', '2009-07-17', '2009-07-19', '3 DIAS', 'JOÃO PAULO II', 1, 30, '', 'FIDELIS WARURU', 'bgama', NOW(), NOW()),
('910-5', 'EIGLISH COURSE FOR PRE-INTERMEDIATE', '2010-02-23', '2010-05-27', '3 MES', 'INAP,DILI', 1, 0, '', '', 'bgama', NOW(), NOW()),
('910-5', 'ENGLISH STRATER LEVEL', '2011-10-03', '2011-12-22', '48 HORAS', 'SALAO DNAP', 1, 0, '', 'CERTIFICADO', 'bgama', NOW(), NOW()),
('910-5', 'LINGUA INGLES', '2011-10-03', NULL, '48 ORAS', 'SES', 1, 0, '', 'CERTIFICADO', 'bgama', NOW(), NOW()),
('910-5', 'PAPEL REKURSU UMANU,REKRUTAMENTO,MAPA PESSOAL,LISENSAS AND FALTAS NO REJIME KARREIRA', '2011-11-25', '2011-11-25', '1 DIAS', 'C.F.P', 1, 0, '', 'CERTIFICADO', 'bgama', NOW(), NOW()),
('27124-1', 'PROGRAMME ASSET DECENTRALIZATION', '2010-09-28', '2010-09-30', '4 DIAS', 'DILI', 1, 0, '', '', 'bgama', NOW(), NOW()),
('27124-1', 'ENGLISH STARTER LEVEL', '2011-10-03', '2011-12-22', 'FULAN 3', 'SES', 1, 0, '', '', 'bgama', NOW(), NOW()),
('27124-1', 'VIOLENCIA BAZEIA BA JENERU (PAN-VBJ)', '2013-07-23', '2013-07-24', '2 DIAS', 'DILI', 1, 0, '', '', 'bgama', NOW(), NOW()),
('27124-1', 'FORMACAO DE FISCALICAZAO E AUDITORIA', '2014-07-07', '2014-07-18', 'SEMANA 2', 'DILI', 1, 0, '', '', 'bgama', NOW(), NOW()),
('27124-1', 'GESTAO DOS PROCESSOS E PROSIDMENTOS ADMINISTRATIVOS', '2014-07-22', '2014-07-26', '5 DIAS', 'DILI', 1, 0, '', '', 'bgama', NOW(), NOW()),
('27124-1', 'FORMCAO DE FORMADORES DISCIPLINARES', '2014-12-01', '2014-12-09', '9 DIAS', 'CFP, DILI', 1, 0, '', '', 'bgama', NOW(), NOW()),
('27124-1', 'FORMACAO EM FINANCAS PUBLICAS', '2015-06-22', '2015-06-26', '5 DIAS', 'DILI', 1, 0, '', '', 'bgama', NOW(), NOW());

-- --------------------------------------------------------
-- Table: dados_familias (from 1DADUS FAMILIA)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `dados_familias`;
CREATE TABLE `dados_familias` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `funcionario_id` varchar(50) NOT NULL,
  `nome_familia` varchar(255) NOT NULL,
  `data_moris` date DEFAULT NULL,
  `sexo` varchar(50) DEFAULT NULL,
  `idade` int(11) DEFAULT NULL,
  `relasaun_familia` varchar(100) NOT NULL,
  `tipo_documentos` varchar(100) DEFAULT NULL,
  `numero_identidade` varchar(100) DEFAULT NULL,
  `emetido` date DEFAULT NULL,
  `obs` text DEFAULT NULL,
  `operador_mudanca` varchar(100) DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_familia_func` (`funcionario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `dados_familias` (`funcionario_id`, `nome_familia`, `data_moris`, `sexo`, `idade`, `relasaun_familia`, `tipo_documentos`, `numero_identidade`, `emetido`, `obs`, `operador_mudanca`, `created_at`, `updated_at`) VALUES
('910-5', 'CLEMENTINA FERNANDES', '1984-07-20', 'FETO', 0, 'FEN', 'CERTIDAO DA RDTL', '21/2010/9', '2010-11-15', '', 'bgama', NOW(), NOW()),
('910-5', 'VANESSA CLARISTA FERNANDES', '2004-09-08', 'FETO', 0, 'OAN FETO', 'CERTIDAO DA RDTL', '87//2009/27', '2009-11-16', '', 'bgama', NOW(), NOW()),
('910-5', 'DIFONIO EFRANNIUS FERNANDES', '2006-03-18', 'MANE', 0, 'OAN MANE', 'CERTIDAO DA RDTL', '87/2009/26', '2009-11-16', '', 'bgama', NOW(), NOW()),
('910-5', 'JUVENIO GABRIEL FERNANDES', '2011-06-28', 'MANE', 0, 'OAN MANE', 'CERTIDAO DA RDTL', '102/2015/10', '2016-04-06', '', 'bgama', NOW(), NOW()),
('27124-1', 'BENJAMIN PEREIRA GAMA', '1978-09-26', 'MANE', 0, 'LAEN', 'CERTIDAO DA RDTL', '15/2004/53', '2004-11-15', '', 'bgama', NOW(), NOW()),
('27124-1', 'FÁVIO NESTA DO EOSARIO GAMA', '2003-09-10', 'MANE', 0, 'OAN MANE', 'CERTIDAO DA RDTL', '03/2008/07', '2008-01-07', '', 'bgama', NOW(), NOW()),
('27124-1', 'BENJIANA TERESA DO ROSÁRIO GAMA', '2007-09-16', 'FETO', 0, 'OAN FETO', 'CERTIDAO DA RDTL', '03/2008/08', '2008-01-07', '', 'bgama', NOW(), NOW()),
('27124-1', 'JUNINHO BENJAMIN DO ROSÁRIO GAMA', '2011-06-04', 'MANE', 0, 'OAN MANE', 'CERTIDAO DA RDTL', '65/2013/11', '2013-08-26', '', 'bgama', NOW(), NOW());

-- --------------------------------------------------------
-- Table: arquivos_eletronicos (from ARQUIVO ELECTRONIC)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `arquivos_eletronicos`;
CREATE TABLE `arquivos_eletronicos` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `funcionario_id` varchar(50) NOT NULL,
  `numero` varchar(50) DEFAULT NULL,
  `arquivo_path` varchar(255) NOT NULL,
  `grupo` varchar(100) DEFAULT NULL,
  `sub_grupo` varchar(100) DEFAULT NULL,
  `emissao` date DEFAULT NULL,
  `validade` date DEFAULT NULL,
  `no_identificacao` varchar(100) DEFAULT NULL,
  `obs` text DEFAULT NULL,
  `operador_mudanca` varchar(100) DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_arquivo_func` (`funcionario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `arquivos_eletronicos` (`funcionario_id`, `numero`, `arquivo_path`, `grupo`, `sub_grupo`, `emissao`, `validade`, `no_identificacao`, `obs`, `operador_mudanca`, `created_at`, `updated_at`) VALUES
('27124-1', '220805-00001', '#C:\\BASE DE DADUS\\AE\\27124-1\\1.IDENTIDADE\\BILITE _IDENTIDADE.PDF#', 'IDENTIDADE', 'BILHETE DE IDENTIDADE', '2022-07-26', '2022-07-26', '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00002', '#C:\\BASE DE DADUS\\AE\\27124-1\\1.IDENTIDADE\\CARTAO_ELEITORAL.PDF#', 'IDENTIDADE', 'CARTAO ELEITORAL', '2021-09-06', NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00003', '#C:\\BASE DE DADUS\\AE\\27124-1\\1.IDENTIDADE\\CARTAO_CONDUCAO_A2.PDF#', 'CARTAO CONDUCAO', 'CARTAO CONDUCAO', '2021-10-20', '2026-10-20', '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00004', '#C:\\BASE DE DADUS\\AE\\27124-1\\1.IDENTIDADE\\ID_CARD_GRAU_D.PDF#', 'IDENTIDADE', 'ID CARD GRAU D', '2009-12-01', '2027-06-09', '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00005', '#C:\\BASE DE DADUS\\AE\\27124-1\\1.IDENTIDADE\\CERTIDAO_NASCIMENTO.PDF#', 'IDENTIDADE', 'CERTIDAO RTDL', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00006', '#C:\\BASE DE DADUS\\AE\\27124-1\\1.IDENTIDADE\\CONTA_BANCARIA_BNCTL.PDF#', 'CONTA BANCARIA', 'CONTA BANCARIA', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00007', '#C:\\BASE DE DADUS\\AE\\27124-1\\2.CIENCIA\\HABILITACAO_ACADEMICA_D3.PDF#', 'FORMACAO PROFESSIONAL', 'HABILITACOES LITERARIAS', '2017-04-25', NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00008', '#C:\\BASE DE DADUS\\AE\\27124-1\\2.CIENCIA\\HABILTACAO_ACEDEMICA_S1.PDF#', 'FORMACAO PROFESSIONAL', 'HABILITACOES LITERARIAS', '2022-12-21', NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00009', '#C:\\BASE DE DADUS\\AE\\27124-1\\2.CIENCIA\\FORMACAO_RAI_LARAN.PDF#', 'FORMACAO PROFESSIONAL', 'CURSOS DE FORAMACAO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00010', '#C:\\BASE DE DADUS\\AE\\27124-1\\2.CIENCIA\\FORMACA0_RAI_LIUR.PDF', 'FORMACAO PROFESSIONAL', 'CURSOS DE FORAMACAO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00011', '#C:\\BASE DE DADUS\\AE\\27124-1\\4.NOMEACAO\\FIXA_FUNCIONARIOS_TEMPORARIO.PDF#', 'DESPACHO DO PRESIDENTE DAC CFP', 'TERMO DE POSSE', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00012', '#C:\\BASE DE DADUS\\AE\\27124-1\\4.NOMEACAO\\TERMO_DE_POSSE_GRAU_E.PDF#', 'DECISAO DA CFP', 'DESPACHO DE NOMEACAO POR PROMOCAO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00013', '#C:\\BASE DE DADUS\\AE\\27124-1\\4.NOMEACAO\\FIXA_SALARIAL_GRAU_D.PDF#', 'DESPACHO DO PRESIDENTE DAC CFP', 'FIXA DE SALARIO-GRAU D', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00014', '#C:\\BASE DE DADUS\\AE\\27124-1\\4.NOMEACAO\\TERMO_DE_POSSE_GRAU_C#', 'DESPACHO DO PRESIDENTE DAC CFP', 'DESPACHO DE NOMEACAO POR PROMOCAO-GAU C', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00015', '#C:\\BASE DE DADUS\\AE\\27124-1\\6.OUTROS\\REGISTO_CRIMINAL.PDF#', 'REGISTO CRIMINAL', 'REGISTO CRIMINAL', '2022-07-22', NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00016', '#C:\\BASE DE DADUS\\AE\\27124-1\\4.NOMEACAO\\CONTRATO_2009.PDF#', 'CONTRATO', 'CONTRATO', '2009-01-01', '2009-12-31', '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00017', '#C:\\BASE DE DADUS\\AE\\27124-1\\4.NOMEACAO\\CONTRATO_2010.PDF#', 'CONTRATO', 'CONTRATO', '2010-01-01', '2010-12-31', '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00018', '#C:\\BASE DE DADUS\\AE\\27124-1\\4.NOMEACAO\\CONTRATO_2011.PDF#', 'CONTRATO', 'CONTRATO', '2011-01-01', '2011-12-31', '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00019', '#C:\\BASE DE DADUS\\AE\\27124-1\\3.AVALIACAO\\AVALIACAO_2010.PDF#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00020', '#C:\\BASE DE DADUS\\AE\\27124-1\\3.AVALIACAO\\AVALIACAO_2015.PDF#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00021', '#C:\\BASE DE DADUS\\AE\\27124-1\\3.AVALIACAO\\AVALIACAO_2016.PDF#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00022', '#C:\\BASE DE DADUS\\AE\\27124-1\\3.AVALIACAO\\AVALIACAO_2017.PDF#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00023', '#C:\\BASE DE DADUS\\AE\\27124-1\\3.AVALIACAO\\AVALIACAO_2018.PDF#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00024', '#C:\\BASE DE DADUS\\AE\\27124-1\\3.AVALIACAO\\AVALIACAO_2019.PDF#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00025', '#C:\\BASE DE DADUS\\AE\\27124-1\\3.AVALIACAO\\AVALIACAO_2020.PDF#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('27124-1', '220805-00026', '#C:\\BASE DE DADUS\\AE\\27124-1\\3.AVALIACAO\\AVALIACAO_2021.PDF#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00001', '#C:\\Base de dadus\\AE\\910-5\\1.IDENTIDADE\\ELEITORAL_BI_ID CARD_PASSPORT.pdf#', 'IDENTIDADE', 'BILHETE DE IDENTIDADE', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00002', '#C:\\Base de dadus\\AE\\910-5\\1.IDENTIDADE\\CERTIDAUN_RDTL.pdf#', 'IDENTIDADE', 'CERTIDAO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00003', '#C:\\Base de dadus\\AE\\910-5\\1.IDENTIDADE\\KONTA_BANKARIA.pdf#', 'CONTA BANCARIA', 'CONTA BANCARIA', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00004', '#C:\\Base de dadus\\AE\\910-5\\2.CIENCIA\\DIPLOMA.pdf#', 'FORMACAO PROFESSIONAL', 'HABILITACOES LITERARIAS', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00005', '#C:\\Base de dadus\\AE\\910-5\\2.CIENCIA\\CERTIFIKADO_GERAL.pdf#', 'FORMACAO PROFESSIONAL', 'CURSOS DE FORAMACAO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00006', '#C:\\Base de dadus\\AE\\910-5\\3.AVALIACAO\\AVALIASAUN_DEZEMPENHO_2008.pdf#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00007', '#C:\\Base de dadus\\AE\\910-5\\3.AVALIACAO\\AVALIASAUN_DEZEMPENHO_2009.pdf#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00008', '#C:\\Base de dadus\\AE\\910-5\\3.AVALIACAO\\AVALIASAUN_DEZEMPENHO_2010.pdf#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00009', '#C:\\Base de dadus\\AE\\910-5\\3.AVALIACAO\\AVALIASAUN_DEZEMPENHO_2011.pdf#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00010', '#C:\\Base de dadus\\AE\\910-5\\3.AVALIACAO\\AVALIASAUN_DEZEMPENHO_2012.pdf#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00011', '#C:\\Base de dadus\\AE\\910-5\\3.AVALIACAO\\AVALIASAUN_DEZEMPENHO_2013.pdf#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00012', '#C:\\Base de dadus\\AE\\910-5\\3.AVALIACAO\\AVALIASAUN_DEZEMPENHO_2015.pdf#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00013', '#C:\\Base de dadus\\AE\\910-5\\3.AVALIACAO\\AVALIASAUN_DEZEMPENHO_2019.pdf#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00014', '#C:\\Base de dadus\\AE\\910-5\\3.AVALIACAO\\AVALIASAUN_DEZEMPENHO_2021.pdf#', 'AVALIACAO', 'AVALIACAO DEZEMPENHO', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00015', '#C:\\Base de dadus\\AE\\910-5\\4.NOMEACAO\\TERMO_DE_POSSE_2002.pdf#', 'DECISAO DA CFP', 'TERMO DE POSSE', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00016', '#C:\\Base de dadus\\AE\\910-5\\4.NOMEACAO\\TERMO_DE_POSSE_2002.pdf#', 'DECISAO DA CFP', 'TERMO DE POSSE', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00017', '#C:\\Base de dadus\\AE\\910-5\\4.NOMEACAO\\TERMO_DE_POSSE_2002.pdf#', 'DECISAO DA CFP', 'TERMO DE POSSE', NULL, NULL, '', '', 'bgama', NOW(), NOW()),
('910-5', '220807-00018', '#C:\\Base de dadus\\AE\\910-5\\4.NOMEACAO\\TERMO_DE_POSSE_2016.pdf#', 'DECISAO DA CFP', 'TERMO DE POSSE', NULL, NULL, '', '', 'bgama', NOW(), NOW());

-- --------------------------------------------------------
-- Table: informacoes_legais (from TABELA_INFORMASAUN)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `informacoes_legais`;
CREATE TABLE `informacoes_legais` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_registo` varchar(50) DEFAULT NULL,
  `caption` text NOT NULL,
  `arquivo_path` varchar(255) DEFAULT NULL,
  `arquivo_pdf` varchar(255) DEFAULT NULL,
  `obs` text DEFAULT NULL,
  `data_registo` date DEFAULT NULL,
  `utilizador` varchar(100) DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `informacoes_legais` (`no_registo`, `caption`, `arquivo_path`, `arquivo_pdf`, `obs`, `data_registo`, `utilizador`, `created_at`, `updated_at`) VALUES
('1', 'DECRETO-LEI  No.45/2022 de 7 de Outubro ORGANICA DO MINISTERIO DO PLANO E ORDENAMENTO', 'C:\\Base de dadus\\Informasaun\\001.jpg', '#C:\\BASE DE DADUS\\Informasaun\\1.ORGANICA_MINISTERIO.pdf#', '', NULL, 'admin', NOW(), NOW()),
('2', 'DIPLOMA MINISTERIAL NO. 19/MPO/2021 de 21 de Abril Estrutura Organica da Diresaun-Geral da Administrasaun e Finansas', 'C:\\Base de dadus\\Informasaun\\002.jpg', '#C:\\BASE DE DADUS\\Informasaun\\2.DIPLOMA_MINISTERIAL (DGAF).pdf#', '', NULL, 'admin', NOW(), NOW()),
('3', 'DIPLOMA MINISTERIAL NO. 20/MPO/2021 de 21 de Abril Estrutura Organica da Diresaun-Geral de Ordenamento do Terriotrio', 'C:\\Base de dadus\\Informasaun\\003.jpg', '#C:\\BASE DE DADUS\\Informasaun\\3.DIPLOMA_MINISTERIAL (DGOT).pdf#', '', NULL, 'admin', NOW(), NOW()),
('4', 'LEI NO. 8/2004, de 16 de Junho (Aprova Estatutu ba Funsaun Publika)', 'C:\\Base de dadus\\Informasaun\\004.jpg', '#C:\\BASE DE DADUS\\Informasaun\\4.APROVA ESTATUTU FUNSAUN PUBLIKA_2004.pdf#', '', NULL, 'admin', NOW(), NOW()),
('5', 'LEI NO.5/2009 de 15 de Julho Primeira Alterasaun Lei No. 8/2004 de 16 de Junho (Aprova Estatutu ba Funsaun Publika)', 'C:\\Base de dadus\\Informasaun\\005.jpg', '#C:\\BASE DE DADUS\\Informasaun\\5.APROVA ESTATUTU BA FUNSAUN PUBLIKA_2009.pdf#', '', NULL, 'admin', NOW(), NOW()),
('6', 'LEI NO. 7/2009 de 15 de Julho Hari\'I Komisaun ba Funsaun Publika', 'C:\\BASE DE DADUS\\Informasaun\\006.jpg', '#C:\\BASE DE DADUS\\Informasaun\\6.HARII KOMISAUN BA FUNSAUN PUBLIKA.pdf#', '', NULL, 'admin', NOW(), NOW()),
('7', 'DECRETO-LEI NO. 14/2008 de 7 de Maio de 2008 Rejime Avaliasaun Dezempenu ba Traballador sira iha Administrasaun Publika nian. No
SEGUNDO ALTERASAUN DECRETO-LEI NO. 19/2011 de 8 de Junho', 'C:\\BASE DE DADUS\\Informasaun\\007.jpg', '#C:\\BASE DE DADUS\\Informasaun\\7.REJIME AVALIASAUN DEZEMPENU BA TRABALLADOR SIRA.pdf#', '', NULL, 'admin', NOW(), NOW()),
('8', 'DECRETO-LEI NO.34/2008 de 27 de Agosto Rejime ba Konkursu, Rekrutamentu, Selesaun no Promosaun Pesaol iha Administrasaun Publika. No Primeira Alterasaun DECRETO-LEI NO. 22/2011 de 8 de Junho', 'C:\\BASE DE DADUS\\Informasaun\\008.jpg', '#C:\\BASE DE DADUS\\Informasaun\\8.REJIME BA KONKURSU REKRUTAMENTO SELESAUN NO PROMOSAUN PESOAL IHA ADMINISTRASAUN PUBLIKA.pdf#', '', NULL, 'admin', NOW(), NOW()),
('9', 'DECRET-LEI NO. 27/2008 de 11 de Agosto Rejime Kareira ba Kargu Diresaun no Xefia iha Administrasaun Publika', 'C:\\BASE DE DADUS\\Informasaun\\009.jpg', '#C:\\BASE DE DADUS\\Informasaun\\9.REJIME KAREIRA BA KARGU DIRESAUN NO XEFIA.pdf#', '', NULL, 'admin', NOW(), NOW()),
('10', 'DECRETO-LEI NO. 40/2008 de 29 de Outubro Rejime Lisensa no Falta sira iha Traballador sira iha Administrasaun Publika', 'C:\\BASE DE DADUS\\Informasaun\\010.jpg', '#C:\\BASE DE DADUS\\Informasaun\\10.REJIME LISENSA NO FALTA SIRA BA TRABALLADOR SIRA.pdf#', '', NULL, 'admin', NOW(), NOW()),
('11', 'DECRETO-LEI NO. 38/2012 de 1 de Agosto Rejime ba Formasaun no Dezenvolvimentu iha Funsaun Publika', 'C:\\BASE DE DADUS\\Informasaun\\011.jpg', '#C:\\BASE DE DADUS\\Informasaun\\11.REGIME BA FORMASAUN  NO DEZEMVOLVIMENTU IHA FUNSAUN PUBLIKA.pdf#', '', NULL, 'admin', NOW(), NOW()),
('12', 'DECRETO-LEI NO. 12/2009 de 18 de Favereiro Rejime Kapasitasaun ba Rekursus Umanus iha Funsaun Publika', 'C:\\BASE DE DADUS\\Informasaun\\012.jpg', '#C:\\BASE DE DADUS\\Informasaun\\12.REJIME KAPASITASAUN BA REKURSUA UMANUS IHA FUNSAUN PUBLIKA.pdf#', '', NULL, 'admin', NOW(), NOW()),
('13', 'DECRETO-LEI NO. 20/2010 de 1 de Dezembro Rejime ba Suplementu Remuneratorio sira iha Administrasaun Publika', 'C:\\BASE DE DADUS\\Informasaun\\013.jpg', '#C:\\BASE DE DADUS\\Informasaun\\13.REJIME BA SUPLEMENTU REMUNERATORIO SIRA IHA ADMINISTRASAUN PUBLIKA.pdf#', '', NULL, 'admin', NOW(), NOW()),
('14', 'LEI NO. 12/2016 de 14 de Novembro Lei Kriasaun Rejime Kontributivu Seguransa Sosial nian', 'C:\\BASE DE DADUS\\Informasaun\\014.jpg', '#C:\\BASE DE DADUS\\Informasaun\\14.REJIME KONTRIBUTIVU SEGURANCA SOSIAL NIAN.pdf#', '', NULL, 'admin', NOW(), NOW()),
('15', 'DECRETO-LEI NO.17/2017 de 24 de Maio Rejime Kona ba Pensoins Invalides no Velhise', 'C:\\BASE DE DADUS\\Informasaun\\015.jpg', '#C:\\BASE DE DADUS\\Informasaun\\15.REGULAMENTO KONA BA PENSOINS INVALIDES NO VELHISE.pdf#', '', NULL, 'admin', NOW(), NOW()),
('16', 'DECRETO-LEI NO.18/2017 de 24 de Maio Rejime Kona ba Protesaun Maternidade Paternidade no Adosaun', 'C:\\BASE DE DADUS\\Informasaun\\016.jpg', '#C:\\BASE DE DADUS\\Informasaun\\16.REGULAMENTO KONA BA PROTESAUN MATERNIDADE PATERNIDADE NO ADOSAUN.pdf#', '', NULL, 'admin', NOW(), NOW()),
('17', 'DECRETO-LEI NO.19/2017 de 24 de Maio Rejime Kona ba Prestasaun Mate nian', 'C:\\BASE DE DADUS\\Informasaun\\017.jpg', '#C:\\BASE DE DADUS\\Informasaun\\17.REGULAMENTO KONA BA PRESTASAUN MATE NIAN.pdf#', '', NULL, 'admin', NOW(), NOW()),
('18', 'DECRETO-LEI NO.20/2017 de 24 de Maio Rejime Kona ba Inskrisaun no Obrigasaun Kontributivu', 'C:\\BASE DE DADUS\\Informasaun\\018.jpg', '#C:\\BASE DE DADUS\\Informasaun\\18.REGULAMENTO KONA BA INSKRISAUN NO OBRIGASAUN KONTRIBUTIVU.pdf#', '', NULL, 'admin', NOW(), NOW()),
('19', 'DECRETO-LEI NO.6/2015 de 18 de Novembro Rejime Juridiku Kontratu ba Traballador Termo Certo iha Administrasaun Publika', 'C:\\BASE DE DADUS\\Informasaun\\019.jpg', '#C:\\BASE DE DADUS\\Informasaun\\19.REJIME BA TRABALHO CONTRATO TERMO CERTO.pdf#', '', NULL, 'admin', NOW(), NOW()),
('20', 'DECRETO-LEI NO.1/2018 de 25 de Janeiro Rejime de Promocao de Pessoal Das Carreiras da Administracao Publica', 'C:\\Base de dadus\\Informasaun\\020.jpg', '#C:\\BASE DE DADUS\\Informasaun\\20.Regime-da-Promoção-de-Pessoal.pdf#', '', NULL, 'admin', NOW(), NOW()),
('21', 'DECRETO-LEI NO.27/2016 de 29 de Junho Rejime Juridico Dos Gabinetes Ministerias', 'C:\\Base de dadus\\Informasaun\\021.jpg', '#C:\\BASE DE DADUS\\Informasaun\\21.NOMECAO POLITIC.pdf#', '', NULL, 'admin', NOW(), NOW()),
('22', 'MANUAL JESTAUN REKUSUS UMANUS HUSI CFP', 'C:\\BASE DE DADUS\\Informasaun\\022.jpg', '#C:\\BASE DE DADUS\\Informasaun\\22.MANUAL RECUSOS HUMANOS.pdf#', '', NULL, 'admin', NOW(), NOW());

-- --------------------------------------------------------
-- Table: tabela_salarios_escaloes (from VENCIMETO HO ESCALOES)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tabela_salarios_escaloes`;
CREATE TABLE `tabela_salarios_escaloes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `grau` varchar(100) NOT NULL,
  `escalao` varchar(100) NOT NULL,
  `vencimento` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tabela_salarios_escaloes` (`grau`, `escalao`, `vencimento`) VALUES
('-', '-', 0),
('DIRECÇÃO', 'DIRECTOR GERAL (VENCIMENTO)', 1261),
('DIRECÇÃO', 'DIRECTOR NACIONAL (VENCIMENTO)', 955),
('DIRECÇÃO', 'DIRECTOR MUNICIPAL (VENCIMENTO)', 755),
('CHEFIA', 'CHEFE DE DEPARTEMENTO (VENCIMENTO)', 634),
('CHEFIA', 'CHEFE DE SECÇÃO (VENCIMENTO', 424),
('-', '-', 0),
('A', '1°', 571),
('A', '2°', 589),
('A', '3°', 606),
('A', '4°', 624),
('A', '5°', 642),
('A', '6°', 661),
('A', '7°', 680),
('A', '8°', 700),
('A', '9', 721),
('A', '10°', 742),
('B', '1°', 430),
('B', '2°', 443),
('B', '3°', 456),
('B', '4°', 470),
('B', '5°', 484),
('B', '6°', 499),
('B', '7°', 514),
('B', '8°', 529),
('B', '9°', 545),
('B', '10°', 561),
('C', '1°', 343),
('C', '2°', 353),
('C', '3°', 364),
('C', '4°', 375),
('C', '5°', 386),
('C', '6°', 397),
('C', '7°', 409),
('D', '1°', 272),
('D', '2°', 280),
('D', '3°', 288),
('D', '4°', 297),
('D', '5°', 306),
('D', '6°', 315),
('D', '7°', 324),
('E', '1°', 204),
('E', '2°', 210),
('E', '3°', 216),
('E', '4°', 223),
('E', '5°', 230),
('E', '6°', 237),
('E', '7°', 244),
('F', '1°', 171),
('F', '2°', 176),
('F', '3°', 181),
('F', '4°', 186),
('F', '5°', 192),
('F', '6°', 198),
('F', '7°', 204),
('G', '1°', 115),
('G', '2°', 150),
('G', '3°', 155),
('G', '4°', 160),
('G', '5°', 165),
('G', '6°', 170),
('G', '7°', 175),
('NL', '-', 2500),
('NL', '-', 500),
('NL', '-', 1700),
('NL', '-', 1000),
('NL', '-', 750),
('A', '-', 510),
('B', '-', 374),
('C', '-', 298),
('D', '-', 221),
('E', '-', 166),
('F', '-', 136),
('G', '-', 115),
('DG(A)', '-', 1262),
('DN(B)', '-', 955),
('A-2', '-', 742),
('B-2', '-', 561),
('C-2', '-', 409),
('D-2', '-', 324),
('E-2', '-', 244),
('500', '500', 500),
('750', '750', 750),
('1000', '1000', 1000),
('1500', '1500', 1500),
('2000', '2000', 2000),
('2500', '2500', 2500),
('3000', '3000', 3000),
('3500', '3500', 3500),
('4000', '4000', 4000),
('4500', '4500', 4500),
('5000', '5000', 5000),
('7500', '7500', 7500),
('10000', '10000', 10000),
('A-P', '1°', 456.8),
('B-P', '1°', 344),
('C-P', '1°', 274.4),
('D-P', '1°', 217.6),
('E-P', '1°', 163.2),
('F-P', '1°', 136.8),
('G-P', '1°', 92);

-- --------------------------------------------------------
-- Table: contactos_emergencia (from 1EMERCENCIA1)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `contactos_emergencia`;
CREATE TABLE `contactos_emergencia` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `funcionario_id` varchar(50) NOT NULL,
  `naran_kontaktu` varchar(255) NOT NULL,
  `numero_mobile` varchar(50) DEFAULT NULL,
  `relasaun` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_emerg_func` (`funcionario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `contactos_emergencia` (`funcionario_id`, `naran_kontaktu`, `numero_mobile`, `relasaun`, `created_at`, `updated_at`) VALUES
('000004776', 'MARIANA BAPTISTA GUTERRES', '77319328', 'FEN', NOW(), NOW()),
('00009828', 'BENJAMIN PEREIRA GAMA', '7260374', 'LAEN', NOW(), NOW()),
('000011877', 'Kontaktu', '0', '', NOW(), NOW()),
('00011579', 'MATILDE SOARES LEITE', '7786240', 'ALIN', NOW(), NOW()),
('00011556', 'ALFREDO SOARES CARMONA', '7537524', 'ALIN', NOW(), NOW()),
('00011563', 'IRENIA DOS SANTOS', '7727288', 'FEN', NOW(), NOW()),
('00011573', 'ANDRÉ DO CARMO', '7576303', 'LAEN', NOW(), NOW()),
('00011562', 'ENG. LATINO JERÓNIMO', '7365674', 'PRIMU', NOW(), NOW()),
('00008470', 'MARIA HELENA DOS SANTOS', '7542932', 'FEN', NOW(), NOW()),
('000000006', 'DOMINGAS PEREIRA', '7340435', 'ALIN', NOW(), NOW()),
('000000021', 'DOMINGAS PEREIRA', '7340325', 'ALIN', NOW(), NOW()),
('00003522', 'MARIA HELENA DE OLIVEIRA ALVES', '7401397', 'FEN', NOW(), NOW()),
('00011557', 'BENANCIA SOARES', '7402552', 'SUBRINA', NOW(), NOW()),
('00011561', 'ABELINA MÓNICA LOPES', '7376990', 'ALIN', NOW(), NOW()),
('00011577', 'BRIJIDA MARIA JUDÍT', '7419516', 'ALIN', NOW(), NOW()),
('00011553', 'MARIA LAFU COLO', '7390278', 'ALIN', NOW(), NOW()),
('00011576', 'DUARTE DOS SANTOS', '7245466', 'MAUN', NOW(), NOW()),
('00011571', 'MANUEL BAIS', '7587484', 'MAUN', NOW(), NOW()),
('00009760', 'ESPERANSA DOS SANTOS MENDONÇA', '7863855', 'FEN', NOW(), NOW()),
('00010453', 'IVONIA MARIA DA C. GUTERRES', '7305194', 'BIN', NOW(), NOW()),
('00011612', 'FÁTIMA FERREIRA SALSINHA', '0', 'FEN', NOW(), NOW()),
('32924-0', 'FILOMENA DE ARAUJO BARROS', '77144876', 'FEN', NOW(), NOW()),
('33121-0', 'LUIZINHA DOUTEL SARMENTO', '77470398', 'FEN', NOW(), NOW()),
('SES-193-2011', 'FELISMINA F.F TILMAN', '77188242', 'FEN', NOW(), NOW());

-- --------------------------------------------------------
-- Table: promocoes_gerais (from TABELA_PROMOSAUN_GERAL)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `promocoes_gerais`;
CREATE TABLE `promocoes_gerais` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `funcionario_id` varchar(50) NOT NULL,
  `grau` varchar(50) DEFAULT NULL,
  `habilitacao_academica` varchar(150) DEFAULT NULL,
  `pontos_ha` int(11) DEFAULT 0,
  `cargo_chefias` varchar(100) DEFAULT NULL,
  `durante` varchar(50) DEFAULT NULL,
  `pontos_cc` int(11) DEFAULT 0,
  `lugar` varchar(100) DEFAULT NULL,
  `pontos_l` int(11) DEFAULT 0,
  `area_remotas` varchar(100) DEFAULT NULL,
  `pontos_ar` int(11) DEFAULT 0,
  `promosaun_ikus` varchar(50) DEFAULT NULL,
  `plano_promosaun` varchar(50) DEFAULT NULL,
  `status_promocao_geral` varchar(50) DEFAULT NULL,
  `obs` text DEFAULT NULL,
  `operador_mudanca` varchar(100) DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_promocao_func` (`funcionario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `promocoes_gerais` (`funcionario_id`, `grau`, `habilitacao_academica`, `pontos_ha`, `cargo_chefias`, `durante`, `pontos_cc`, `lugar`, `pontos_l`, `area_remotas`, `pontos_ar`, `promosaun_ikus`, `plano_promosaun`, `status_promocao_geral`, `obs`, `operador_mudanca`, `created_at`, `updated_at`) VALUES
('910-5', 'A', '5. MESTRADO', 20, '3. DIRECAO', '2 ANOS', 10, 'DILI', 0, '1. LA IHA', 0, '2018', '2023', 'PROMOCAO', '', 'bgama', NOW(), NOW()),
('27124-1', 'B', '4. LICENCIATURA', 15, '', '', 0, 'DILI', 0, '1. LA IHA', 0, '2022', '2026', 'SIDAUK', '', 'nama', NOW(), NOW());

SET FOREIGN_KEY_CHECKS=1;
