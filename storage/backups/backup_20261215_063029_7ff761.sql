/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: wd_erp_oficina
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `accounts`
--

DROP TABLE IF EXISTS `accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `accounts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(10) NOT NULL,
  `description` varchar(200) NOT NULL,
  `category_id` int(10) unsigned DEFAULT NULL,
  `cost_center_id` int(10) unsigned DEFAULT NULL,
  `client_id` int(10) unsigned DEFAULT NULL,
  `supplier_id` int(10) unsigned DEFAULT NULL,
  `work_order_id` int(10) unsigned DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `due_date` date NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'aberto',
  `payment_method` varchar(30) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `paid_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_acc_type` (`type`),
  KEY `idx_acc_status` (`status`),
  KEY `idx_acc_due` (`due_date`),
  KEY `fk_acc_cat` (`category_id`),
  KEY `fk_acc_cc` (`cost_center_id`),
  KEY `fk_acc_client` (`client_id`),
  KEY `fk_acc_supplier` (`supplier_id`),
  KEY `fk_acc_wo` (`work_order_id`),
  CONSTRAINT `fk_acc_cat` FOREIGN KEY (`category_id`) REFERENCES `financial_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_acc_cc` FOREIGN KEY (`cost_center_id`) REFERENCES `cost_centers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_acc_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_acc_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_acc_wo` FOREIGN KEY (`work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts`
--

LOCK TABLES `accounts` WRITE;
/*!40000 ALTER TABLE `accounts` DISABLE KEYS */;
INSERT INTO `accounts` VALUES
(12,'receber','OS OS2026-0001 — Problemas com freios',1,NULL,1,NULL,7,120.00,0.00,'2026-12-14','aberto',NULL,NULL,3,'2026-12-14 14:05:49',NULL);
/*!40000 ALTER TABLE `accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `appointments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `whatsapp` varchar(25) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `vehicle_type` varchar(20) NOT NULL DEFAULT 'automovel',
  `brand` varchar(80) DEFAULT NULL,
  `model` varchar(120) DEFAULT NULL,
  `service` varchar(150) DEFAULT NULL,
  `desired_date` date NOT NULL,
  `desired_time` varchar(10) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pendente',
  `admin_notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_app_date` (`desired_date`),
  KEY `idx_app_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointments`
--

LOCK TABLES `appointments` WRITE;
/*!40000 ALTER TABLE `appointments` DISABLE KEYS */;
/*!40000 ALTER TABLE `appointments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `action` varchar(60) NOT NULL,
  `module` varchar(60) DEFAULT NULL,
  `record_id` int(10) unsigned DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_audit_user` (`user_id`),
  KEY `idx_audit_created` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=169 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES
(1,1,'login','auth',1,'Login realizado','::1','2026-12-13 08:37:08'),
(2,1,'login','auth',1,'Login realizado','::1','2026-12-13 11:44:37'),
(3,1,'login','auth',1,'Login realizado','::1','2026-12-13 11:46:13'),
(4,1,'login','auth',1,'Login realizado','::1','2026-12-13 11:46:40'),
(5,1,'login','auth',1,'Login realizado','::1','2026-12-13 11:46:55'),
(6,1,'login','auth',1,'Login realizado','::1','2026-12-13 11:47:09'),
(7,1,'criar','clients',1,'Novo registro em Clientes','::1','2026-12-13 11:47:09'),
(8,1,'login','auth',1,'Login realizado','::1','2026-12-13 11:47:20'),
(9,1,'criar','vehicles',1,'Novo registro em Veículos e Motocicletas','::1','2026-12-13 11:47:20'),
(10,1,'criar','vehicles',2,'Novo registro em Veículos e Motocicletas','::1','2026-12-13 11:47:20'),
(11,1,'criar','services',20,'Novo registro em Catálogo de Serviços','::1','2026-12-13 11:47:20'),
(12,1,'criar','services',21,'Novo registro em Catálogo de Serviços','::1','2026-12-13 11:47:20'),
(13,1,'criar','inventory',1,'Novo registro em Estoque de Peças','::1','2026-12-13 11:47:20'),
(14,1,'criar','inventory',2,'Novo registro em Estoque de Peças','::1','2026-12-13 11:47:20'),
(15,1,'criar','employees',1,'Novo registro em Funcionários','::1','2026-12-13 11:47:20'),
(16,1,'criar','users',2,'Usuário criado: atendente@teste.com','::1','2026-12-13 11:47:21'),
(17,1,'login','auth',1,'Login realizado','::1','2026-12-13 11:47:29'),
(18,1,'criar','work_orders',1,'OS criada','::1','2026-12-13 11:47:29'),
(19,1,'item','work_orders',1,'Item adicionado: Troca de óleo','::1','2026-12-13 11:47:29'),
(20,1,'item','work_orders',1,'Item adicionado: Óleo motor 5W30','::1','2026-12-13 11:47:29'),
(21,1,'item','work_orders',1,'Item adicionado: Filtro de óleo','::1','2026-12-13 11:47:29'),
(22,1,'item','work_orders',1,'Item adicionado: Lavagem simples','::1','2026-12-13 11:47:29'),
(23,1,'login','auth',1,'Login realizado','::1','2026-12-13 11:47:38'),
(24,1,'ajuste','work_orders',1,'Desconto/acréscimo atualizado','::1','2026-12-13 11:47:39'),
(25,1,'assinatura','work_orders',1,'Assinaturas atualizadas','::1','2026-12-13 11:47:39'),
(26,1,'checklist','work_orders',1,'Checklist de entrada/saída salvo','::1','2026-12-13 11:47:39'),
(27,1,'login','auth',1,'Login realizado','::1','2026-12-13 11:47:56'),
(28,1,'status','work_orders',1,'Status alterado de aguardando_avaliacao para concluida','::1','2026-12-13 11:47:56'),
(29,1,'login','auth',1,'Login realizado','::1','2026-12-13 11:48:04'),
(30,1,'login','auth',1,'Login realizado','::1','2026-12-13 11:54:58'),
(31,1,'editar','services',13,'Registro editado em Catálogo de Serviços','::1','2026-12-13 11:57:17'),
(32,1,'editar','employees',1,'Registro editado em Funcionários','::1','2026-12-13 11:58:00'),
(33,1,'criar','users',3,'Usuário criado: prwilliannascimento@hotmail.com','::1','2026-12-13 12:00:04'),
(34,1,'editar','users',1,'Usuário atualizado: nwillian533@gmail.com','::1','2026-12-13 12:00:51'),
(35,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:43:20'),
(36,4,'abrir','cash',1,'Caixa aberto com R$ 200,00','::1','2026-12-13 12:43:20'),
(37,4,'criar','financial',2,'Conta receber criada: Recebimento teste automatizado','::1','2026-12-13 12:43:20'),
(38,4,'criar','financial',3,'Conta pagar criada: Pagamento teste automatizado','::1','2026-12-13 12:43:20'),
(39,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:43:32'),
(40,4,'baixa_financeira','financial',2,'Recebimento de R$ 100,00 (parcial)','::1','2026-12-13 12:43:32'),
(41,4,'baixa','financial',2,'Baixa de R$ 100,00','::1','2026-12-13 12:43:32'),
(42,4,'baixa_financeira','financial',2,'Recebimento de R$ 200,00 (pago)','::1','2026-12-13 12:43:32'),
(43,4,'baixa','financial',2,'Baixa de R$ 200,00','::1','2026-12-13 12:43:32'),
(44,4,'baixa_financeira','financial',3,'Pagamento de R$ 120,00 (pago)','::1','2026-12-13 12:43:32'),
(45,4,'baixa','financial',3,'Baixa de R$ 120,00','::1','2026-12-13 12:43:32'),
(46,4,'movimento','cash',1,'saida: Sangria teste R$ 30,00','::1','2026-12-13 12:43:32'),
(47,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:43:40'),
(48,4,'fechar','cash',1,'Caixa fechado com saldo R$ 350,00','::1','2026-12-13 12:43:40'),
(49,4,'criar','budgets',1,'Orçamento criado','::1','2026-12-13 12:43:40'),
(50,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:43:56'),
(51,4,'item','budgets',1,'Item adicionado: Troca de óleo','::1','2026-12-13 12:43:56'),
(52,4,'item','budgets',1,'Item adicionado: Óleo motor 5W30','::1','2026-12-13 12:43:56'),
(53,4,'status','budgets',1,'Status alterado para aprovado','::1','2026-12-13 12:43:56'),
(54,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:44:04'),
(55,4,'converter','budgets',1,'Orçamento convertido na OS #2','::1','2026-12-13 12:44:04'),
(56,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:44:35'),
(57,4,'status','appointments',1,'Agendamento pendente → confirmado','::1','2026-12-13 12:44:35'),
(58,4,'converter','appointments',1,'Agendamento convertido na OS #3','::1','2026-12-13 12:44:35'),
(59,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:49:56'),
(60,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:50:12'),
(61,4,'criar','purchases',1,'Compra criada','::1','2026-12-13 12:50:12'),
(62,4,'item','purchases',1,'Item adicionado: Filtro de óleo','::1','2026-12-13 12:50:12'),
(63,4,'item','purchases',1,'Item adicionado: Serviço externo de retífica','::1','2026-12-13 12:50:12'),
(64,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:50:22'),
(65,4,'receber','purchases',1,'Compra recebida: CMP00001','::1','2026-12-13 12:50:22'),
(66,4,'criar','purchases',2,'Compra criada','::1','2026-12-13 12:50:22'),
(67,4,'item','purchases',2,'Item adicionado: Óleo motor 5W30','::1','2026-12-13 12:50:22'),
(68,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:50:31'),
(69,4,'cancelar','purchases',2,'Compra cancelada: CMP00002','::1','2026-12-13 12:50:31'),
(70,4,'excluir','purchases',2,'Compra excluída: CMP00002','::1','2026-12-13 12:50:31'),
(71,4,'status','work_orders',2,'Status alterado de aguardando_execucao para concluida','::1','2026-12-13 12:50:31'),
(72,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:50:44'),
(73,4,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 12:50:44'),
(74,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:50:57'),
(75,4,'pagar_lote','commissions',NULL,'Comissões pagas em lote: R$ 24,00','::1','2026-12-13 12:50:57'),
(76,4,'login','auth',4,'Login realizado','::1','2026-12-13 12:51:13'),
(77,4,'criar','site',1,'Depoimento adicionado','::1','2026-12-13 12:51:13'),
(78,4,'excluir','site',1,'Depoimento removido','::1','2026-12-13 12:51:13'),
(79,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 12:56:40'),
(80,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 12:57:41'),
(81,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 12:58:35'),
(82,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 12:58:56'),
(83,1,'criar','site',1,'Foto adicionada à galeria','::1','2026-12-13 12:59:59'),
(84,1,'excluir','site',1,'Foto removida da galeria','::1','2026-12-13 13:00:47'),
(85,1,'criar','site',2,'Foto adicionada à galeria','::1','2026-12-13 13:01:00'),
(86,1,'criar','site',2,'Depoimento adicionado','::1','2026-12-13 13:01:57'),
(87,4,'login','auth',4,'Login realizado','::1','2026-12-13 13:55:30'),
(88,4,'criar','site',3,'Depoimento adicionado','::1','2026-12-13 13:55:30'),
(89,4,'criar','site',4,'Depoimento adicionado','::1','2026-12-13 13:55:30'),
(90,4,'login','auth',4,'Login realizado','::1','2026-12-13 13:55:40'),
(91,4,'login','auth',4,'Login realizado','::1','2026-12-13 13:55:52'),
(92,4,'login','auth',4,'Login realizado','::1','2026-12-13 13:59:30'),
(93,4,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 13:59:30'),
(94,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 14:02:31'),
(95,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 14:02:39'),
(96,4,'login','auth',4,'Login realizado','::1','2026-12-13 14:07:10'),
(97,4,'login','auth',4,'Login realizado','::1','2026-12-13 14:07:17'),
(98,4,'login','auth',4,'Login realizado','::1','2026-12-13 14:08:16'),
(99,4,'login','auth',4,'Login realizado','::1','2026-12-13 14:08:23'),
(100,4,'login','auth',4,'Login realizado','::1','2026-12-13 14:10:40'),
(101,4,'login','auth',4,'Login realizado','::1','2026-12-13 14:10:53'),
(102,4,'login','auth',4,'Login realizado','::1','2026-12-13 14:11:17'),
(103,4,'login','auth',4,'Login realizado','::1','2026-12-13 14:16:27'),
(104,4,'login','auth',4,'Login realizado','::1','2026-12-13 14:16:39'),
(105,4,'excluir','settings',4,'Imagem do banner removida','::1','2026-12-13 14:16:39'),
(106,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 17:41:30'),
(107,1,'excluir','settings',3,'Imagem do banner removida','::1','2026-12-13 17:41:52'),
(108,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 17:43:13'),
(109,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 17:43:39'),
(110,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 18:14:00'),
(111,5,'login','auth',5,'Login realizado','::1','2026-12-13 18:21:00'),
(112,5,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 18:21:01'),
(113,5,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 18:21:03'),
(114,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 18:23:37'),
(115,1,'excluir','settings',2,'Imagem do banner removida','::1','2026-12-13 18:27:32'),
(116,1,'excluir','settings',5,'Imagem do banner removida','::1','2026-12-13 18:27:38'),
(117,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 18:27:46'),
(118,1,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-13 18:30:17'),
(119,6,'login','auth',6,'Login realizado','::1','2026-12-13 18:37:37'),
(120,6,'editar','users',6,'Usuário atualizado: qa-admin@example.test','::1','2026-12-13 18:37:38'),
(121,6,'editar','users',6,'Usuário atualizado: qa-admin@example.test','::1','2026-12-13 18:37:39'),
(122,1,'editar','users',1,'Usuário atualizado: nwillian533@gmail.com','::1','2026-12-13 18:39:17'),
(123,1,'editar','users',3,'Usuário atualizado: prwilliannascimento@hotmail.com','::1','2026-12-13 18:39:29'),
(124,3,'login','auth',3,'Login realizado','::1','2026-12-14 05:53:39'),
(125,3,'foto','vehicles',3,'Foto adicionada ao veículo','::1','2026-12-14 06:29:53'),
(126,3,'foto','vehicles',2,'Foto adicionada ao veículo','::1','2026-12-14 06:30:58'),
(127,3,'foto','vehicles',1,'Foto adicionada ao veículo','::1','2026-12-14 06:37:08'),
(128,3,'editar','employees',1,'Registro editado em Funcionários','::1','2026-12-14 06:43:06'),
(129,3,'excluir','site',6,'Foto removida da galeria','::1','2026-12-14 06:53:34'),
(130,3,'criar','employees',2,'Novo registro em Funcionários','::1','2026-12-14 06:58:40'),
(131,3,'editar','site',2,'Depoimento editado','::1','2026-12-14 07:03:32'),
(132,3,'editar','site',3,'Depoimento editado','::1','2026-12-14 07:03:46'),
(133,3,'editar','site',4,'Depoimento editado','::1','2026-12-14 07:03:55'),
(134,3,'excluir','work_orders',3,'OS excluída: OS2026-0003','::1','2026-12-14 08:39:19'),
(135,3,'excluir','financial',5,'Conta excluída','::1','2026-12-14 08:41:43'),
(136,3,'excluir','financial',1,'Conta excluída','::1','2026-12-14 08:41:46'),
(137,3,'excluir','work_orders',2,'OS excluída: OS2026-0002','::1','2026-12-14 08:51:24'),
(138,3,'excluir','work_orders',1,'OS excluída: OS2026-0001','::1','2026-12-14 08:51:26'),
(139,3,'excluir','financial',2,'Conta excluída com R$ 300,00 já movimentado (2 movimento(s) de caixa removido(s))','::1','2026-12-14 08:58:31'),
(140,3,'excluir','inventory',2,'Registro excluído: {\"id\":2,\"code\":\"PEC0002\",\"barcode\":\"\",\"name\":\"Filtro de óleo\",\"category\":\"Filtros\",\"brand\":\"Tecfil\",\"manufacturer\":\"\",\"supplier_id\":null,\"cost\":\"12.00\",\"price\":\"28.00\",\"stock_qty\":\"9.00\",\"min_stock\":\"5.00\",\"location\":\"\",\"active\":1,\"created_at\":\"2026-12-13 11:47:20\"}','::1','2026-12-14 08:58:47'),
(141,3,'excluir','inventory',1,'Registro excluído: {\"id\":1,\"code\":\"PEC0001\",\"barcode\":\"\",\"name\":\"Óleo motor 5W30\",\"category\":\"Lubrificantes\",\"brand\":\"Mobil\",\"manufacturer\":\"\",\"supplier_id\":null,\"cost\":\"25.00\",\"price\":\"45.00\",\"stock_qty\":\"10.00\",\"min_stock\":\"4.00\",\"location\":\"\",\"active\":1,\"created_at\":\"2026-12-13 11:47:20\"}','::1','2026-12-14 08:58:49'),
(142,3,'excluir','financial',3,'Conta excluída com R$ 120,00 já movimentado (1 movimento(s) de caixa removido(s))','::1','2026-12-14 08:59:08'),
(143,3,'excluir','financial',4,'Conta excluída','::1','2026-12-14 08:59:11'),
(144,3,'excluir','appointments',1,'Agendamento excluído: Cliente Agendamento QA (2026-12-14)','::1','2026-12-14 09:07:17'),
(145,3,'excluir','budgets',1,'Orçamento excluído (já convertido em OS; a OS foi mantida)','::1','2026-12-14 11:22:33'),
(146,3,'excluir','cash',1,'Caixa #1 excluído com suas movimentações','::1','2026-12-14 11:51:24'),
(147,3,'excluir','purchases',1,'Compra recebida excluída com estorno: CMP00001','::1','2026-12-14 12:36:03'),
(148,3,'editar','employees',1,'Registro editado em Funcionários','::1','2026-12-14 12:41:04'),
(149,3,'criar','financial',11,'Conta receber criada: Troca de óleo','::1','2026-12-14 13:30:37'),
(150,3,'editar','employees_mechanics',2,'Registro editado em Mecânicos','::1','2026-12-14 13:52:27'),
(151,3,'excluir','commissions',6,'Comissão excluída (paga): R$ 36,00','::1','2026-12-14 13:52:54'),
(152,3,'editar','employees_mechanics',1,'Registro editado em Mecânicos','::1','2026-12-14 13:53:38'),
(153,3,'excluir','commissions',7,'Comissão excluída (paga): R$ 36,00','::1','2026-12-14 13:57:03'),
(154,3,'editar','financial',11,'Conta editada: Troca de óleo','::1','2026-12-14 13:57:52'),
(155,3,'excluir','financial',11,'Conta excluída','::1','2026-12-14 13:58:43'),
(156,3,'editar','employees_mechanics',1,'Registro editado em Mecânicos','::1','2026-12-14 13:59:09'),
(157,3,'criar','work_orders',7,'OS criada','::1','2026-12-14 14:01:34'),
(158,3,'ajuste','work_orders',7,'Desconto/acréscimo atualizado','::1','2026-12-14 14:03:12'),
(159,3,'criar','services',22,'Novo registro em Catálogo de Serviços','::1','2026-12-14 14:04:06'),
(160,3,'item','work_orders',7,'Item adicionado: Troca de pastilhas de freios','::1','2026-12-14 14:04:49'),
(161,3,'status','work_orders',7,'Status alterado de aguardando_avaliacao para concluida','::1','2026-12-14 14:05:49'),
(162,3,'editar','employees_mechanics',1,'Registro editado em Mecânicos','::1','2026-12-14 14:06:30'),
(163,3,'editar','employees_mechanics',1,'Registro editado em Mecânicos','::1','2026-12-14 14:07:09'),
(164,3,'pagar_lote','commissions',NULL,'Comissões pagas em lote: R$ 35,99','::1','2026-12-14 14:08:03'),
(165,3,'editar','commissions',8,'Comissão editada: R$ 35,99 (pendente)','::1','2026-12-14 14:18:16'),
(166,3,'logout','auth',3,'Logout','::1','2026-12-14 14:18:45'),
(167,3,'login','auth',3,'Login realizado','::1','2026-12-15 05:16:50'),
(168,3,'editar','settings',NULL,'Configurações atualizadas','::1','2026-12-15 05:17:12');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `backups`
--

DROP TABLE IF EXISTS `backups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `backups` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `filename` varchar(180) NOT NULL,
  `size_bytes` bigint(20) unsigned NOT NULL DEFAULT 0,
  `user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `backups`
--

LOCK TABLES `backups` WRITE;
/*!40000 ALTER TABLE `backups` DISABLE KEYS */;
/*!40000 ALTER TABLE `backups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `budget_items`
--

DROP TABLE IF EXISTS `budget_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `budget_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `budget_id` int(10) unsigned NOT NULL,
  `type` varchar(10) NOT NULL DEFAULT 'servico',
  `ref_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(200) NOT NULL,
  `qty` decimal(12,2) NOT NULL DEFAULT 1.00,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `fk_bi_budget` (`budget_id`),
  CONSTRAINT `fk_bi_budget` FOREIGN KEY (`budget_id`) REFERENCES `budgets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `budget_items`
--

LOCK TABLES `budget_items` WRITE;
/*!40000 ALTER TABLE `budget_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `budget_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `budgets`
--

DROP TABLE IF EXISTS `budgets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `budgets` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(20) NOT NULL,
  `client_id` int(10) unsigned NOT NULL,
  `vehicle_id` int(10) unsigned NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'aberto',
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `surcharge` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valid_until` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `number` (`number`),
  KEY `idx_budgets_client` (`client_id`),
  KEY `fk_budgets_vehicle` (`vehicle_id`),
  CONSTRAINT `fk_budgets_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  CONSTRAINT `fk_budgets_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `budgets`
--

LOCK TABLES `budgets` WRITE;
/*!40000 ALTER TABLE `budgets` DISABLE KEYS */;
/*!40000 ALTER TABLE `budgets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cash_movements`
--

DROP TABLE IF EXISTS `cash_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cash_movements` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `cash_register_id` int(10) unsigned NOT NULL,
  `type` varchar(10) NOT NULL,
  `description` varchar(200) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` varchar(30) DEFAULT NULL,
  `ref_type` varchar(30) DEFAULT NULL,
  `ref_id` int(10) unsigned DEFAULT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_cm_reg` (`cash_register_id`),
  CONSTRAINT `fk_cm_reg` FOREIGN KEY (`cash_register_id`) REFERENCES `cash_registers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cash_movements`
--

LOCK TABLES `cash_movements` WRITE;
/*!40000 ALTER TABLE `cash_movements` DISABLE KEYS */;
/*!40000 ALTER TABLE `cash_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cash_registers`
--

DROP TABLE IF EXISTS `cash_registers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cash_registers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `opened_by` int(10) unsigned DEFAULT NULL,
  `opened_at` datetime NOT NULL DEFAULT current_timestamp(),
  `opening_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `closed_by` int(10) unsigned DEFAULT NULL,
  `closed_at` datetime DEFAULT NULL,
  `closing_balance` decimal(12,2) DEFAULT NULL,
  `status` varchar(15) NOT NULL DEFAULT 'aberto',
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cash_registers`
--

LOCK TABLES `cash_registers` WRITE;
/*!40000 ALTER TABLE `cash_registers` DISABLE KEYS */;
/*!40000 ALTER TABLE `cash_registers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(180) NOT NULL,
  `person_type` varchar(10) NOT NULL DEFAULT 'PF',
  `document` varchar(20) DEFAULT NULL,
  `rg_ie` varchar(30) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `whatsapp` varchar(25) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `zip` varchar(10) DEFAULT NULL,
  `address` varchar(180) DEFAULT NULL,
  `number` varchar(20) DEFAULT NULL,
  `complement` varchar(80) DEFAULT NULL,
  `neighborhood` varchar(80) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` char(2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_clients_name` (`name`),
  KEY `idx_clients_document` (`document`),
  KEY `idx_clients_phone` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES
(1,'CLI0001','Cliente Teste','PF','123.456.789-00','',NULL,'11999990000','11999990000','cliente@teste.com','','','','','','Sao Paulo','SP','','2026-12-13 11:47:09'),
(2,'CLI0002','Cliente Agendamento QA','PF',NULL,NULL,NULL,'(11) 98888-7777','11988887777','agenda.qa@teste.com',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Cliente criado a partir do agendamento #1','2026-12-13 12:44:35');
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `commissions`
--

DROP TABLE IF EXISTS `commissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `commissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `mechanic_id` int(10) unsigned NOT NULL,
  `work_order_id` int(10) unsigned DEFAULT NULL,
  `base_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `pct` decimal(5,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(15) NOT NULL DEFAULT 'pendente',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `paid_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_comm_mech` (`mechanic_id`),
  KEY `fk_comm_wo` (`work_order_id`),
  CONSTRAINT `fk_comm_mech` FOREIGN KEY (`mechanic_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_comm_wo` FOREIGN KEY (`work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commissions`
--

LOCK TABLES `commissions` WRITE;
/*!40000 ALTER TABLE `commissions` DISABLE KEYS */;
INSERT INTO `commissions` VALUES
(8,1,7,120.00,29.99,35.99,'pendente','2026-12-14 14:05:49',NULL);
/*!40000 ALTER TABLE `commissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cost_centers`
--

DROP TABLE IF EXISTS `cost_centers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cost_centers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cost_centers`
--

LOCK TABLES `cost_centers` WRITE;
/*!40000 ALTER TABLE `cost_centers` DISABLE KEYS */;
INSERT INTO `cost_centers` VALUES
(1,'Oficina'),
(2,'Administrativo'),
(3,'Comercial');
/*!40000 ALTER TABLE `cost_centers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `employees` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `cpf` varchar(20) DEFAULT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `position` varchar(80) DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'ativo',
  `specialty` varchar(80) DEFAULT NULL,
  `is_mechanic` tinyint(1) NOT NULL DEFAULT 0,
  `commission_pct` decimal(5,2) NOT NULL DEFAULT 0.00,
  `user_id` int(10) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_emp_mechanic` (`is_mechanic`),
  KEY `fk_emp_user` (`user_id`),
  CONSTRAINT `fk_emp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
INSERT INTO `employees` VALUES
(1,'William Nascimento','employees/20261214_064306_89fd9be279ee.jpg','','11888887777','prwilliannascimento@hotmail.com','Rua Dardo Lote, 0','Mecânico',NULL,'ativo','Mecânica automotiva',1,29.99,2,'','2026-12-13 11:47:20'),
(2,'Samsão','employees/20261214_065840_14154ba9871e.webp','','21966525167','prwilliannascimento@hotmail.com','Rua Dardo Lote, 0','','1967-10-28','ativo','Elétrica automotiva',1,50.00,2,'Nenhuma','2026-12-14 06:58:40');
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `financial_categories`
--

DROP TABLE IF EXISTS `financial_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `financial_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `type` varchar(10) NOT NULL DEFAULT 'despesa',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `financial_categories`
--

LOCK TABLES `financial_categories` WRITE;
/*!40000 ALTER TABLE `financial_categories` DISABLE KEYS */;
INSERT INTO `financial_categories` VALUES
(1,'Serviços prestados','receita'),
(2,'Vendas de peças','receita'),
(3,'Outras receitas','receita'),
(4,'Salários e comissões','despesa'),
(5,'Fornecedores e peças','despesa'),
(6,'Aluguel','despesa'),
(7,'Água e energia','despesa'),
(8,'Impostos e taxas','despesa'),
(9,'Marketing','despesa'),
(10,'Manutenção e equipamentos','despesa'),
(11,'Despesas diversas','despesa');
/*!40000 ALTER TABLE `financial_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery`
--

DROP TABLE IF EXISTS `gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `gallery` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery`
--

LOCK TABLES `gallery` WRITE;
/*!40000 ALTER TABLE `gallery` DISABLE KEYS */;
/*!40000 ALTER TABLE `gallery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `license_history`
--

DROP TABLE IF EXISTS `license_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `license_history` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `license_id` int(10) unsigned DEFAULT NULL,
  `action` varchar(40) NOT NULL,
  `details` text DEFAULT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_lh_lic` (`license_id`),
  CONSTRAINT `fk_lh_lic` FOREIGN KEY (`license_id`) REFERENCES `licenses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `license_history`
--

LOCK TABLES `license_history` WRITE;
/*!40000 ALTER TABLE `license_history` DISABLE KEYS */;
INSERT INTO `license_history` VALUES
(1,1,'instalacao','Período de avaliação de 30 dias iniciado.',1,'2026-12-13 08:36:16');
/*!40000 ALTER TABLE `license_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `licenses`
--

DROP TABLE IF EXISTS `licenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `licenses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `license_type` varchar(20) NOT NULL,
  `install_id` varchar(80) NOT NULL,
  `key_hash` char(64) NOT NULL,
  `starts_at` datetime NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `signature` varchar(255) NOT NULL,
  `status` varchar(15) NOT NULL DEFAULT 'ativa',
  `activated_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_lic_status` (`status`),
  KEY `fk_lic_user` (`activated_by`),
  CONSTRAINT `fk_lic_user` FOREIGN KEY (`activated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `licenses`
--

LOCK TABLES `licenses` WRITE;
/*!40000 ALTER TABLE `licenses` DISABLE KEYS */;
INSERT INTO `licenses` VALUES
(1,'trial','WD-9FC80EE39A2EA5FD','deee98b5c648890f317b9312c96826e6208b18e7794142c481cd050648053fc0','2026-12-13 12:36:16','2027-01-12 12:36:16','1a2fbce1c4dda703688e86a983ea78c2e6ecee5c4903e0a72e4b71ab1c4ad46c','ativa',1,'2026-12-13 08:36:16');
/*!40000 ALTER TABLE `licenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parts`
--

DROP TABLE IF EXISTS `parts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `parts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) NOT NULL,
  `barcode` varchar(50) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(80) DEFAULT NULL,
  `brand` varchar(80) DEFAULT NULL,
  `manufacturer` varchar(80) DEFAULT NULL,
  `supplier_id` int(10) unsigned DEFAULT NULL,
  `cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stock_qty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `min_stock` decimal(12,2) NOT NULL DEFAULT 0.00,
  `location` varchar(60) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_parts_name` (`name`),
  KEY `idx_parts_code` (`code`),
  KEY `fk_parts_supplier` (`supplier_id`),
  CONSTRAINT `fk_parts_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parts`
--

LOCK TABLES `parts` WRITE;
/*!40000 ALTER TABLE `parts` DISABLE KEYS */;
/*!40000 ALTER TABLE `parts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_items`
--

DROP TABLE IF EXISTS `purchase_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_id` int(10) unsigned NOT NULL,
  `part_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(200) NOT NULL,
  `qty` decimal(12,2) NOT NULL DEFAULT 1.00,
  `unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `fk_pi_purchase` (`purchase_id`),
  KEY `fk_pi_part` (`part_id`),
  CONSTRAINT `fk_pi_part` FOREIGN KEY (`part_id`) REFERENCES `parts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_pi_purchase` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_items`
--

LOCK TABLES `purchase_items` WRITE;
/*!40000 ALTER TABLE `purchase_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchase_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchases` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `supplier_id` int(10) unsigned DEFAULT NULL,
  `number` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'solicitado',
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `received_at` datetime DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_pur_supplier` (`supplier_id`),
  CONSTRAINT `fk_pur_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchases`
--

LOCK TABLES `purchases` WRITE;
/*!40000 ALTER TABLE `purchases` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `category` varchar(80) NOT NULL DEFAULT 'Geral',
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `duration_min` int(11) NOT NULL DEFAULT 60,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_services_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES
(1,'Troca de óleo','Manutenção preventiva','Troca de óleo e filtro',120.00,45,1,'2026-12-13 08:36:16'),
(2,'Troca de filtros','Manutenção preventiva','Filtro de ar, combustível e cabine',90.00,30,1,'2026-12-13 08:36:16'),
(3,'Revisão preventiva','Revisão','Revisão completa conforme manual',320.00,120,1,'2026-12-13 08:36:16'),
(4,'Revisão corretiva','Revisão','Correção de falhas identificadas',350.00,120,1,'2026-12-13 08:36:16'),
(5,'Manutenção de freios','Freios','Pastilhas, discos, lonas e fluidos',280.00,90,1,'2026-12-13 08:36:16'),
(6,'Suspensão','Suspensão','Amortecedores, molas e batentes',400.00,120,1,'2026-12-13 08:36:16'),
(7,'Direção','Direção','Alinhamento e reparos de direção',250.00,90,1,'2026-12-13 08:36:16'),
(8,'Embreagem','Transmissão','Troca e regulagem de embreagem',650.00,180,1,'2026-12-13 08:36:16'),
(9,'Câmbio','Transmissão','Manutenção de câmbio manual e automático',800.00,240,1,'2026-12-13 08:36:16'),
(10,'Motor','Motor','Reparos e retífica de motor',1500.00,480,1,'2026-12-13 08:36:16'),
(11,'Sistema elétrico','Elétrica','Diagnóstico e reparos elétricos',180.00,60,1,'2026-12-13 08:36:16'),
(12,'Injeção eletrônica','Injeção','Diagnóstico e limpeza de bicos',220.00,90,1,'2026-12-13 08:36:16'),
(13,'Ar-condicionado automotivo','Climatização','Higienização e recarga de gás',280.00,90,1,'2026-12-13 08:36:16'),
(14,'Alinhamento','Pneus e rodas','Alinhamento de direção',120.00,40,1,'2026-12-13 08:36:16'),
(15,'Balanceamento','Pneus e rodas','Balanceamento de rodas',80.00,30,1,'2026-12-13 08:36:16'),
(16,'Pneus','Pneus e rodas','Montagem e troca de pneus',60.00,30,1,'2026-12-13 08:36:16'),
(17,'Manutenção de motocicletas','Motocicletas','Revisão e manutenção geral de motos',200.00,90,1,'2026-12-13 08:36:16'),
(18,'Diagnóstico eletrônico','Diagnóstico','Leitura de códigos e análise de sensores',150.00,45,1,'2026-12-13 08:36:16'),
(19,'Serviços especializados','Especializados','Serviços sob consulta',0.00,60,1,'2026-12-13 08:36:16'),
(20,'Troca de óleo','Manutenção','Troca de óleo e filtro',120.00,40,1,'2026-12-13 11:47:20'),
(21,'Alinhamento e balanceamento','Suspensão','',90.00,60,1,'2026-12-13 11:47:20'),
(22,'Troca de pastilhas de freios','Geral','',120.00,60,1,'2026-12-14 14:04:06');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `skey` varchar(80) NOT NULL,
  `svalue` longtext DEFAULT NULL,
  PRIMARY KEY (`skey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
('appointment_capacity','1'),
('appointment_slots','[\"08:00\",\"09:00\",\"10:00\",\"11:00\",\"13:00\",\"14:00\",\"15:00\",\"16:00\",\"17:00\"]'),
('app_name','W&D Oficina Mecânica'),
('backup_auto','0'),
('backup_retention',''),
('checklist_items','[\"Pintura\",\"Lataria\",\"Vidros\",\"Retrovisores\",\"Pneus\",\"Rodas\",\"Far\\u00f3is\",\"Lanternas\",\"Painel\",\"Bancos\",\"Acess\\u00f3rios\",\"Ferramentas\",\"Documentos\"]'),
('facebook',''),
('favicon_path','favicon/20261213_182337_95aa9177a35c.png'),
('financial_default_due_days',''),
('instagram',''),
('installed_at','2026-12-13 12:36:16'),
('install_id','WD-9FC80EE39A2EA5FD'),
('license_warning_days',''),
('logo_path','logo/20261213_181400_5afcf57ceea0.png'),
('print_footer',''),
('shop_about','Somos a W&D Oficina Mecânica: cuidamos de automóveis e motocicletas com equipe técnica qualificada, equipamentos modernos de diagnóstico e peças de procedência. Explicamos cada problema com clareza, aprovamos o orçamento junto com você e entregamos no prazo combinado.'),
('shop_address','Rua Dardo'),
('shop_city','São João de Meriti'),
('shop_cnpj',''),
('shop_email','prwilliannascimento@hotmail.com'),
('shop_hours','Seg a Sex 8h-18h'),
('shop_mission','Oferecer manutenção e reparos de automóveis e motocicletas com qualidade técnica, transparência e agilidade, garantindo a segurança e a tranquilidade de cada cliente.'),
('shop_name','W&D Oficina Mecânica QA'),
('shop_phone','21966525167'),
('shop_state','RJ'),
('shop_values','Transparência no orçamento, qualidade em cada serviço, segurança em primeiro lugar, respeito ao cliente e compromisso com o prazo.'),
('shop_whatsapp','21966525167'),
('shop_zip','25576-260'),
('site_banner_subtitle',''),
('site_banner_title',''),
('site_gallery_enabled','1'),
('site_hero_image','site/20261213_183017_ab4ec0b67964.jpg'),
('small_stock_alert','0'),
('testimonials_enabled','1');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_movements`
--

DROP TABLE IF EXISTS `stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_movements` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `part_id` int(10) unsigned NOT NULL,
  `type` varchar(10) NOT NULL,
  `qty` decimal(12,2) NOT NULL,
  `unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `reason` varchar(150) DEFAULT NULL,
  `ref_type` varchar(30) DEFAULT NULL,
  `ref_id` int(10) unsigned DEFAULT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_sm_part` (`part_id`),
  CONSTRAINT `fk_sm_part` FOREIGN KEY (`part_id`) REFERENCES `parts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_movements`
--

LOCK TABLES `stock_movements` WRITE;
/*!40000 ALTER TABLE `stock_movements` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `suppliers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `document` varchar(20) DEFAULT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `whatsapp` varchar(25) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `zip` varchar(10) DEFAULT NULL,
  `address` varchar(180) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` char(2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_sup_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `vehicle` varchar(120) DEFAULT NULL,
  `message` text NOT NULL,
  `rating` tinyint(4) NOT NULL DEFAULT 5,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES
(2,'William Nascimento','testimonials/20261214_070332_2875034dd52b.webp','','Gostei do serviço desta oficina e indico a todos. Parabens...',5,1,'2026-12-13 13:01:57'),
(3,'Cliente Teste 1','testimonials/20261214_070346_04a1176a2619.webp','Fiat Cronos','Serviço rápido e eficiente.',4,1,'2026-12-13 13:55:30'),
(4,'Cliente Teste 2','testimonials/20261214_070355_371aa37920bb.webp','VW Gol','Atendimento satisfatório.',3,1,'2026-12-13 13:55:30');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_modules`
--

DROP TABLE IF EXISTS `user_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_modules` (
  `user_id` int(10) unsigned NOT NULL,
  `module` varchar(50) NOT NULL,
  PRIMARY KEY (`user_id`,`module`),
  CONSTRAINT `fk_um_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_modules`
--

LOCK TABLES `user_modules` WRITE;
/*!40000 ALTER TABLE `user_modules` DISABLE KEYS */;
INSERT INTO `user_modules` VALUES
(1,'appointments'),
(1,'audit'),
(1,'backup'),
(1,'budgets'),
(1,'clients'),
(1,'commissions'),
(1,'dashboard'),
(1,'employees'),
(1,'employees_mechanics'),
(1,'financial'),
(1,'inventory'),
(1,'license'),
(1,'purchases'),
(1,'reports'),
(1,'services'),
(1,'settings'),
(1,'site'),
(1,'suppliers'),
(1,'users'),
(1,'vehicles'),
(1,'work_orders'),
(3,'appointments'),
(3,'audit'),
(3,'backup'),
(3,'budgets'),
(3,'clients'),
(3,'commissions'),
(3,'dashboard'),
(3,'employees'),
(3,'employees_mechanics'),
(3,'financial'),
(3,'inventory'),
(3,'license'),
(3,'purchases'),
(3,'reports'),
(3,'services'),
(3,'settings'),
(3,'site'),
(3,'suppliers'),
(3,'users'),
(3,'vehicles'),
(3,'work_orders'),
(4,'appointments'),
(4,'audit'),
(4,'backup'),
(4,'budgets'),
(4,'clients'),
(4,'commissions'),
(4,'dashboard'),
(4,'employees'),
(4,'employees_mechanics'),
(4,'financial'),
(4,'inventory'),
(4,'license'),
(4,'purchases'),
(4,'reports'),
(4,'services'),
(4,'settings'),
(4,'suppliers'),
(4,'users'),
(4,'vehicles'),
(4,'work_orders');
/*!40000 ALTER TABLE `user_modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'atendente',
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `photo_path` varchar(255) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'William Nascimento','nwillian533@gmail.com','$2y$12$QiS2nh32gqVXJgkf2frd0eEJTnndX3kiR2M7ol5tT8uBd1GWlhYyS','admin',1,'users/20261213_183917_130ccd4784db.jpg','2026-12-13 11:54:58','2026-12-13 08:36:16'),
(2,'Atendente Teste','atendente@teste.com','$2y$12$ahT6vFRtXIPJ84FVHxf22ePVz9JEHMq4j5q5T7EJQoLnsqo5krlGe','atendente',1,NULL,NULL,'2026-12-13 11:47:21'),
(3,'EVANEI FREITAS','prwilliannascimento@hotmail.com','$2y$12$2hSCpaZzB1eEJX.9nVTUw.jGeIEinxEXzSyvPZ.zVlTDw8j3tGIxS','admin',1,'users/20261213_183929_9994e7763d2d.jpg','2026-12-15 05:16:50','2026-12-13 12:00:04'),
(4,'QA Automatizado','qa@wdoficina.local','$2y$12$fJ/R1c4rzMY9gSHxeuzu1uXJhMX0FeyzD/9YiTuiPQrHrmIF.roRe','gerente',1,NULL,'2026-12-13 14:16:39','2026-12-13 12:43:12');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicle_photos`
--

DROP TABLE IF EXISTS `vehicle_photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicle_photos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(10) unsigned NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vp_vehicle` (`vehicle_id`),
  CONSTRAINT `fk_vp_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicle_photos`
--

LOCK TABLES `vehicle_photos` WRITE;
/*!40000 ALTER TABLE `vehicle_photos` DISABLE KEYS */;
INSERT INTO `vehicle_photos` VALUES
(2,3,'vehicles/3/20261214_062953_6d0e019f52cd.webp','2026-12-14 06:29:53'),
(3,2,'vehicles/2/20261214_063058_aa1ebc7b6689.jpg','2026-12-14 06:30:58'),
(4,1,'vehicles/1/20261214_063708_6d11f67329dd.jpg','2026-12-14 06:37:08');
/*!40000 ALTER TABLE `vehicle_photos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicles`
--

DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` int(10) unsigned NOT NULL,
  `category` varchar(15) NOT NULL DEFAULT 'automovel',
  `brand` varchar(80) NOT NULL,
  `model` varchar(120) NOT NULL,
  `year_manuf` smallint(6) DEFAULT NULL,
  `year_model` smallint(6) DEFAULT NULL,
  `plate` varchar(10) DEFAULT NULL,
  `renavam` varchar(20) DEFAULT NULL,
  `chassis` varchar(30) DEFAULT NULL,
  `color` varchar(40) DEFAULT NULL,
  `fuel` varchar(30) DEFAULT NULL,
  `mileage` int(11) DEFAULT NULL,
  `engine_number` varchar(40) DEFAULT NULL,
  `doors` tinyint(4) DEFAULT NULL,
  `transmission` varchar(40) DEFAULT NULL,
  `engine_size` varchar(30) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vehicles_client` (`client_id`),
  KEY `idx_vehicles_plate` (`plate`),
  CONSTRAINT `fk_vehicles_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicles`
--

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;
INSERT INTO `vehicles` VALUES
(1,1,'automovel','Fiat','Uno',NULL,2020,'ABC1D23','','','Branco','Flex',50120,'',NULL,'','','',0,'2026-12-13 11:47:20'),
(2,1,'motocicleta','Honda','CG 160',NULL,2022,'XYZ9A87','','','Vermelho','',NULL,'',NULL,'','160cc','',0,'2026-12-13 11:47:20'),
(3,2,'motocicleta','Honda','Biz 125',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Veículo criado a partir do agendamento #1',1,'2026-12-13 12:44:35');
/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `work_order_items`
--

DROP TABLE IF EXISTS `work_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `work_order_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `work_order_id` int(10) unsigned NOT NULL,
  `type` varchar(10) NOT NULL DEFAULT 'servico',
  `ref_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(200) NOT NULL,
  `qty` decimal(12,2) NOT NULL DEFAULT 1.00,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `fk_woi_wo` (`work_order_id`),
  CONSTRAINT `fk_woi_wo` FOREIGN KEY (`work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `work_order_items`
--

LOCK TABLES `work_order_items` WRITE;
/*!40000 ALTER TABLE `work_order_items` DISABLE KEYS */;
INSERT INTO `work_order_items` VALUES
(9,7,'servico',22,'Troca de pastilhas de freios',1.00,120.00,120.00);
/*!40000 ALTER TABLE `work_order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `work_order_photos`
--

DROP TABLE IF EXISTS `work_order_photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `work_order_photos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `work_order_id` int(10) unsigned NOT NULL,
  `phase` varchar(20) NOT NULL DEFAULT 'entrada',
  `file_path` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_wop_wo` (`work_order_id`),
  CONSTRAINT `fk_wop_wo` FOREIGN KEY (`work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `work_order_photos`
--

LOCK TABLES `work_order_photos` WRITE;
/*!40000 ALTER TABLE `work_order_photos` DISABLE KEYS */;
/*!40000 ALTER TABLE `work_order_photos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `work_orders`
--

DROP TABLE IF EXISTS `work_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `work_orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(20) NOT NULL,
  `client_id` int(10) unsigned NOT NULL,
  `vehicle_id` int(10) unsigned NOT NULL,
  `mechanic_id` int(10) unsigned DEFAULT NULL,
  `budget_id` int(10) unsigned DEFAULT NULL,
  `status` varchar(40) NOT NULL DEFAULT 'aguardando_avaliacao',
  `entry_at` datetime NOT NULL DEFAULT current_timestamp(),
  `mileage_in` int(11) DEFAULT NULL,
  `fuel_level` varchar(20) DEFAULT NULL,
  `complaint` text DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `surcharge` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `expected_delivery` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `checklist_entry` longtext DEFAULT NULL,
  `checklist_exit` longtext DEFAULT NULL,
  `signature_customer` longtext DEFAULT NULL,
  `signature_tech` longtext DEFAULT NULL,
  `stock_applied` tinyint(1) NOT NULL DEFAULT 0,
  `finance_applied` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `finished_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `number` (`number`),
  KEY `idx_wo_client` (`client_id`),
  KEY `idx_wo_vehicle` (`vehicle_id`),
  KEY `idx_wo_status` (`status`),
  KEY `fk_wo_mechanic` (`mechanic_id`),
  KEY `fk_wo_budget` (`budget_id`),
  CONSTRAINT `fk_wo_budget` FOREIGN KEY (`budget_id`) REFERENCES `budgets` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_wo_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  CONSTRAINT `fk_wo_mechanic` FOREIGN KEY (`mechanic_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_wo_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `work_orders`
--

LOCK TABLES `work_orders` WRITE;
/*!40000 ALTER TABLE `work_orders` DISABLE KEYS */;
INSERT INTO `work_orders` VALUES
(7,'OS2026-0001',1,1,1,NULL,'concluida','2026-12-14 14:01:34',NULL,'cheio','Problemas com freios','Troca da Opastilha de freios',120.00,0.00,0.00,120.00,'2026-12-15','',NULL,NULL,NULL,NULL,1,1,3,'2026-12-14 14:01:34','2026-12-14 14:05:49',NULL);
/*!40000 ALTER TABLE `work_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'wd_erp_oficina'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-15  6:30:29
