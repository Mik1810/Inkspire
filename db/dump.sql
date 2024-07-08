-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Creato il: Lug 08, 2024 alle 15:21
-- Versione del server: 10.4.32-MariaDB
-- Versione PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inkspire`
--

DELIMITER $$
--
-- Procedure
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `delete_indirizzo` (`id_indirizzo` INTEGER UNSIGNED, `id_utente` INTEGER UNSIGNED)   BEGIN
    DECLARE count_domicilio INT;
    -- conta quante entry in associato
    SELECT COUNT(*) INTO count_domicilio FROM domicilio WHERE indirizzo = id_indirizzo;
    
    IF count_domicilio > 1 THEN
        -- cancella solo l'entry con l'utente e l'indirizzo in input
        DELETE FROM domicilio WHERE indirizzo = id_indirizzo AND utente = id_utente;
    ELSE
        -- cancella il metodo di pagamento dalla tabella apposita
        DELETE FROM indirizzo WHERE id = id_indirizzo;
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `delete_metodo_di_pagamento` (`id_metodo` INTEGER UNSIGNED, `id_user` INTEGER UNSIGNED)   BEGIN
    DECLARE count_carta INT;
    -- conta quante entry in associato
    SELECT COUNT(*) INTO count_carta FROM associato WHERE id_metodo_di_pagamento = id_metodo;
    
    IF count_carta > 1 THEN
        -- cancella solo l'entry con l'utente e l'indirizzo in input
        DELETE FROM associato WHERE id_metodo_di_pagamento = id_metodo AND id_utente = id_user;
    ELSE
        -- cancella il metodo di pagamento dalla tabella apposita
        DELETE FROM metodo_di_pagamento WHERE id = id_metodo;
    END IF;
END$$

--
-- Funzioni
--
CREATE DEFINER=`root`@`localhost` FUNCTION `generate_codice` () RETURNS CHAR(10) CHARSET utf8mb4 COLLATE utf8mb4_general_ci DETERMINISTIC BEGIN
    DECLARE chars CHAR(62) DEFAULT 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    DECLARE result CHAR(10) DEFAULT '';
    DECLARE i INT DEFAULT 0;

    WHILE i < 10 DO
        SET result = CONCAT(result, SUBSTRING(chars, FLOOR(1 + RAND() * 62), 1));
        SET i = i + 1;
    END WHILE;

    RETURN result;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Struttura della tabella `associato`
--

CREATE TABLE `associato` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_utente` int(10) UNSIGNED NOT NULL,
  `id_metodo_di_pagamento` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `associato`
--

INSERT INTO `associato` (`id`, `id_utente`, `id_metodo_di_pagamento`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 3),
(4, 4, 3);

-- --------------------------------------------------------

--
-- Struttura della tabella `carrello`
--

CREATE TABLE `carrello` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_variante` int(10) UNSIGNED NOT NULL,
  `id_utente` int(10) UNSIGNED NOT NULL,
  `quantita` int(10) UNSIGNED NOT NULL,
  `is_regalo` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `categoria`
--

CREATE TABLE `categoria` (
  `nome` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `categoria`
--

INSERT INTO `categoria` (`nome`) VALUES
('Agenda'),
('Gomme'),
('Matite'),
('Penne'),
('Quaderni'),
('Righelli'),
('Zaino');

-- --------------------------------------------------------

--
-- Struttura della tabella `compone`
--

CREATE TABLE `compone` (
  `id` int(10) UNSIGNED NOT NULL,
  `ordine` int(10) UNSIGNED NOT NULL,
  `variante` int(10) UNSIGNED DEFAULT NULL,
  `quantita` int(10) UNSIGNED NOT NULL,
  `is_regalo` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `compone`
--

INSERT INTO `compone` (`id`, `ordine`, `variante`, `quantita`, `is_regalo`) VALUES
(1, 1, 1, 2, 0),
(2, 2, 2, 3, 0),
(3, 3, 3, 1, 1);

-- --------------------------------------------------------

--
-- Struttura della tabella `domicilio`
--

CREATE TABLE `domicilio` (
  `id` int(10) UNSIGNED NOT NULL,
  `utente` int(10) UNSIGNED NOT NULL,
  `indirizzo` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `domicilio`
--

INSERT INTO `domicilio` (`id`, `utente`, `indirizzo`) VALUES
(1, 2, 1),
(2, 3, 2),
(3, 4, 3);

-- --------------------------------------------------------

--
-- Struttura della tabella `gruppo`
--

CREATE TABLE `gruppo` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `gruppo`
--

INSERT INTO `gruppo` (`id`, `nome`) VALUES
(1, 'Amministratore'),
(2, 'Utente');

-- --------------------------------------------------------

--
-- Struttura della tabella `gruppo_con_servizio`
--

CREATE TABLE `gruppo_con_servizio` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_gruppo` int(10) UNSIGNED NOT NULL,
  `id_servizio` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `gruppo_con_servizio`
--

INSERT INTO `gruppo_con_servizio` (`id`, `id_gruppo`, `id_servizio`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 2, 3),
(4, 2, 4),
(5, 2, 5),
(6, 2, 6),
(7, 2, 7),
(8, 2, 8),
(9, 2, 9),
(10, 2, 10);

-- --------------------------------------------------------

--
-- Struttura della tabella `include`
--

CREATE TABLE `include` (
  `id` int(10) UNSIGNED NOT NULL,
  `richiesta` int(10) UNSIGNED NOT NULL,
  `variante` int(10) UNSIGNED NOT NULL,
  `quantita` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `include`
--

INSERT INTO `include` (`id`, `richiesta`, `variante`, `quantita`) VALUES
(1, 1, 1, 100),
(2, 2, 2, 200);

-- --------------------------------------------------------

--
-- Struttura della tabella `indirizzo`
--

CREATE TABLE `indirizzo` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cognome` varchar(100) NOT NULL,
  `via` varchar(256) NOT NULL,
  `civico` int(10) UNSIGNED NOT NULL,
  `citta` varchar(100) NOT NULL,
  `provincia` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `indirizzo`
--

INSERT INTO `indirizzo` (`id`, `nome`, `cognome`, `via`, `civico`, `citta`, `provincia`) VALUES
(1, 'Michael', 'Piccirilli', 'Via R. Borgognoni', 12, 'Teramo', 'TE'),
(2, 'Giulia', 'Di Flamminio', 'Via Garibaldi', 456, 'Roma', 'RM'),
(3, 'Gea', 'Viozzi', 'Corso Vittorio Emanuele', 789, 'Porto Sant\'Elpidio', 'FM');

-- --------------------------------------------------------

--
-- Struttura della tabella `metodo_di_pagamento`
--

CREATE TABLE `metodo_di_pagamento` (
  `id` int(10) UNSIGNED NOT NULL,
  `numero_carta` varchar(16) NOT NULL,
  `CVV` varchar(3) NOT NULL,
  `scadenza` date NOT NULL,
  `nome_titolare` varchar(100) NOT NULL,
  `cognome_titolare` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `metodo_di_pagamento`
--

INSERT INTO `metodo_di_pagamento` (`id`, `numero_carta`, `CVV`, `scadenza`, `nome_titolare`, `cognome_titolare`) VALUES
(1, '1234567890123456', '123', '2025-12-01', 'Michael', 'Piccirilli'),
(2, '9876543210987654', '456', '2024-09-01', 'Giulia', 'Di Flamminio'),
(3, '1111222233334444', '789', '2023-06-01', 'Gea', 'Viozzi');

-- --------------------------------------------------------

--
-- Struttura della tabella `ordine`
--

CREATE TABLE `ordine` (
  `id` int(10) UNSIGNED NOT NULL,
  `codice_ordine` int(10) UNSIGNED NOT NULL,
  `stato` enum('In elaborazione','In consegna','Consegnato') NOT NULL,
  `data_emissione` timestamp NOT NULL DEFAULT current_timestamp(),
  `prezzo` decimal(10,2) UNSIGNED NOT NULL,
  `spedizione` decimal(10,2) UNSIGNED NOT NULL,
  `id_indirizzo` int(10) UNSIGNED DEFAULT NULL,
  `id_metodo_di_pagamento` int(10) UNSIGNED DEFAULT NULL,
  `id_utente` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `ordine`
--

INSERT INTO `ordine` (`id`, `codice_ordine`, `stato`, `data_emissione`, `prezzo`, `spedizione`, `id_indirizzo`, `id_metodo_di_pagamento`, `id_utente`) VALUES
(1, 123456, 'Consegnato', '2024-07-08 13:18:56', 7.98, 2.00, 1, 1, 1),
(2, 789012, 'In consegna', '2024-07-08 13:18:56', 4.97, 2.00, 2, 2, 2),
(3, 345678, 'In elaborazione', '2024-07-08 13:18:56', 5.49, 5.00, 3, 3, 3);

--
-- Trigger `ordine`
--
DELIMITER $$
CREATE TRIGGER `before_insert_ordine_trigger` BEFORE INSERT ON `ordine` FOR EACH ROW BEGIN
    IF NEW.id_indirizzo IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Indirizzo non può essere NULL';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struttura della tabella `preferiti`
--

CREATE TABLE `preferiti` (
  `id` int(10) UNSIGNED NOT NULL,
  `utente` int(10) UNSIGNED DEFAULT NULL,
  `prodotto` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `preferiti`
--

INSERT INTO `preferiti` (`id`, `utente`, `prodotto`) VALUES
(1, 1, 1),
(2, 1, 5),
(3, 1, 7),
(4, 2, 2),
(5, 2, 4),
(6, 3, 6),
(7, 3, 3);

-- --------------------------------------------------------

--
-- Struttura della tabella `problema`
--

CREATE TABLE `problema` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `problema`
--

INSERT INTO `problema` (`id`, `nome`) VALUES
(2, 'Prodotto rovinato'),
(1, 'Prodotto sbagliato'),
(3, 'Spedizione non arrivata');

-- --------------------------------------------------------

--
-- Struttura della tabella `prodotto`
--

CREATE TABLE `prodotto` (
  `id` int(10) UNSIGNED NOT NULL,
  `codice` char(10) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descrizione` varchar(256) DEFAULT NULL,
  `categoria` varchar(100) DEFAULT NULL,
  `id_venditore` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `prodotto`
--

INSERT INTO `prodotto` (`id`, `codice`, `nome`, `descrizione`, `categoria`, `id_venditore`) VALUES
(1, 'GAreXa8lEi', 'Quaderno a righe', 'Quaderno formato A4 a righe, 100 pagine', 'Quaderni', 1),
(2, 'jMS3iFvkph', 'Penna a sfera', 'Penna a sfera blu con punta media', 'Penne', 2),
(3, 'r1OiEudJTF', 'Matita HB', 'Matita con durezza HB, ideale per scrittura e disegno', 'Matite', 3),
(4, 'ig48J1zjZR', 'Gomma', 'Gomma per cancellare tratti a matita', 'Gomme', 4),
(5, 'LH9mHtVfe4', 'Righello 15 cm', 'Righello trasparente lungo 15 cm', 'Righelli', 5),
(6, 'GvidrFVaIX', 'Quaderno a quadretti', 'Quaderno formato A4 a quadretti, 100 pagine', 'Quaderni', 6),
(7, 'fYcGHTONVI', 'Penna cancellabile', 'Penna cancellabile con gomma incorporata', 'Penne', 1),
(8, 'kjEm4sy4H0', 'Righello 30 cm', 'Righello blu lungo 30 cm', 'Righelli', 3),
(9, '5DhgAbNtDD', 'Zaino 10L', 'Zaino capacità 10 litri, con tasca frontale e spallacci imbottiti', 'Zaino', 4),
(10, 'Hc5Qi6Fm0V', 'Zaino 20L', 'Zaino capacità 20 litri, con tasca frontale e spallacci imbottiti', 'Zaino', 6),
(11, 'M6GrKuQFm1', 'Agenda', 'Agenda 18 Mesi Settimanale - Medium - 2024/2025', 'Agenda', 2);

--
-- Trigger `prodotto`
--
DELIMITER $$
CREATE TRIGGER `before_insert_prodotto` BEFORE INSERT ON `prodotto` FOR EACH ROW BEGIN
    IF NEW.codice IS NULL OR NEW.codice = '' THEN
        SET NEW.codice = generate_codice();
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struttura della tabella `promozione`
--

CREATE TABLE `promozione` (
  `id` int(10) UNSIGNED NOT NULL,
  `prodotto` int(10) UNSIGNED NOT NULL,
  `prezzo_nuovo` decimal(10,2) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `promozione`
--

INSERT INTO `promozione` (`id`, `prodotto`, `prezzo_nuovo`) VALUES
(1, 1, 1.99),
(2, 3, 0.39),
(3, 6, 1.99),
(4, 9, 24.99),
(5, 10, 34.99);

-- --------------------------------------------------------

--
-- Struttura della tabella `recensione`
--

CREATE TABLE `recensione` (
  `id` int(10) UNSIGNED NOT NULL,
  `stelle` int(10) UNSIGNED NOT NULL,
  `commento` varchar(1024) NOT NULL DEFAULT '',
  `prodotto` int(10) UNSIGNED NOT NULL,
  `utente` int(10) UNSIGNED NOT NULL
) ;

--
-- Dump dei dati per la tabella `recensione`
--

INSERT INTO `recensione` (`id`, `stelle`, `commento`, `prodotto`, `utente`) VALUES
(1, 4, 'Ottimo quaderno, carta di buona qualità', 1, 1),
(2, 5, 'Penna scrive in modo fluido, la consiglio', 2, 2),
(3, 3, 'Comodo per scuola e lavoro, ma purtroppo il tessuto non è molto resistente e si sta iniziando a rovinare', 9, 3),
(4, 5, 'Zaino molto capiente e comodo, lo consiglio', 10, 3),
(5, 4, 'Ottima penna, inchiostro fluido ma la gomma lascia qualche residuo sul foglio', 7, 5),
(6, 2, 'Matita di bassa qualità, si rompe facilmente', 3, 4);

-- --------------------------------------------------------

--
-- Struttura della tabella `reso`
--

CREATE TABLE `reso` (
  `id` int(10) UNSIGNED NOT NULL,
  `codice` int(10) UNSIGNED NOT NULL,
  `stato` enum('In elaborazione','Accettato','Rifiutato') NOT NULL,
  `motivazione` varchar(200) NOT NULL,
  `data_richiesta` timestamp NOT NULL DEFAULT current_timestamp(),
  `ordine` int(10) UNSIGNED DEFAULT NULL,
  `utente` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `reso`
--

INSERT INTO `reso` (`id`, `codice`, `stato`, `motivazione`, `data_richiesta`, `ordine`, `utente`) VALUES
(1, 284712, 'In elaborazione', 'Prodotto non conforme alle aspettative', '2024-07-08 13:18:56', 1, 1),
(2, 572344, 'Accettato', 'Prodotto danneggiato', '2024-07-08 13:18:56', 2, 2),
(3, 482364, 'Rifiutato', 'Cambio idea', '2024-07-08 13:18:56', 3, 3);

-- --------------------------------------------------------

--
-- Struttura della tabella `richiesta_produzione`
--

CREATE TABLE `richiesta_produzione` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_amministratore` int(10) UNSIGNED DEFAULT NULL,
  `data_emissione` timestamp NOT NULL DEFAULT current_timestamp(),
  `gravita` enum('Rosso','Arancione','Giallo') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `richiesta_produzione`
--

INSERT INTO `richiesta_produzione` (`id`, `id_amministratore`, `data_emissione`, `gravita`) VALUES
(1, 1, '2024-07-08 13:18:56', 'Rosso'),
(2, 1, '2024-07-08 13:18:56', 'Giallo'),
(3, 1, '2024-07-08 13:18:56', 'Arancione');

-- --------------------------------------------------------

--
-- Struttura della tabella `servizio`
--

CREATE TABLE `servizio` (
  `id` int(10) UNSIGNED NOT NULL,
  `script` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `servizio`
--

INSERT INTO `servizio` (`id`, `script`) VALUES
(3, 'account.php'),
(9, 'add-address.php'),
(8, 'add-card.php'),
(1, 'admin_dashboard.php'),
(10, 'change-password.php'),
(2, 'logged-in.php'),
(7, 'manage-address.php'),
(4, 'manage-cards.php'),
(5, 'order-summary.php'),
(6, 'payment.php');

-- --------------------------------------------------------

--
-- Struttura della tabella `ticket`
--

CREATE TABLE `ticket` (
  `id` int(10) UNSIGNED NOT NULL,
  `descrizione` text NOT NULL,
  `stato` enum('Aperto','Risolto') DEFAULT NULL,
  `utente` int(10) UNSIGNED NOT NULL,
  `problema` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `ticket`
--

INSERT INTO `ticket` (`id`, `descrizione`, `stato`, `utente`, `problema`) VALUES
(1, 'Richiesta di assistenza per prodotto danneggiato', 'Aperto', 1, 2),
(2, 'Il prodotto richiesto non è ancora arrivato dopo un mese', 'Risolto', 2, 3);

-- --------------------------------------------------------

--
-- Struttura della tabella `utente`
--

CREATE TABLE `utente` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(256) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cognome` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `utente`
--

INSERT INTO `utente` (`id`, `email`, `password`, `nome`, `cognome`) VALUES
(1, 'admin@example.com', '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918', 'Admin', 'Admin'),
(2, 'michael@example.com', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'Michael', 'Piccirilli'),
(3, 'giulia@example.com', 'fbb4a8a163ffa958b4f02bf9cabb30cfefb40de803f2c4c346a9d39b3be1b544', 'Giulia', 'Di Flamminio'),
(4, 'gea@example.com', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 'Gea', 'Viozzi'),
(5, 'emanuele@example.com', '11f52f7857db2224674e279053d9b4778bf921d894cebd1e8bd402e4310e9ca6', 'Emanuele', 'Scardecchia');

-- --------------------------------------------------------

--
-- Struttura della tabella `utente_con_gruppo`
--

CREATE TABLE `utente_con_gruppo` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_utente` int(10) UNSIGNED NOT NULL,
  `id_gruppo` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `utente_con_gruppo`
--

INSERT INTO `utente_con_gruppo` (`id`, `id_utente`, `id_gruppo`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 2),
(4, 4, 2),
(5, 5, 2);

-- --------------------------------------------------------

--
-- Struttura della tabella `variante`
--

CREATE TABLE `variante` (
  `id` int(10) UNSIGNED NOT NULL,
  `colore` varchar(100) NOT NULL,
  `url_immagine` varchar(256) DEFAULT NULL,
  `prezzo` decimal(10,2) UNSIGNED NOT NULL,
  `disponibilita` int(10) UNSIGNED NOT NULL,
  `prodotto` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `variante`
--

INSERT INTO `variante` (`id`, `colore`, `url_immagine`, `prezzo`, `disponibilita`, `prodotto`) VALUES
(1, 'Bianco', 'quaderno_a_righe.webp', 2.99, 100, 1),
(2, 'Blu', 'penna_a_sfera.webp', 0.99, 200, 2),
(3, 'Giallo', 'matita_hb_gialla.webp', 0.49, 150, 3),
(4, 'Verde', 'gomma_verde.webp', 1.49, 300, 4),
(5, 'Trasparente', 'righello_transparente.webp', 0.79, 250, 5),
(6, 'Rosa', 'quaderno_rosa.webp', 2.99, 100, 6),
(7, 'Nero', 'penna_nera.webp', 0.99, 200, 7),
(8, 'Blu', 'penna_blu.webp', 0.99, 200, 7),
(9, 'Rosso', 'penna_rossa.webp', 0.99, 200, 7),
(10, 'Nero', 'righello_nero.webp', 1.99, 250, 8),
(11, 'Rosa', 'zaino_rosa.webp', 29.99, 50, 9),
(12, 'Blu', 'zaino_blu.webp', 29.99, 50, 9),
(13, 'Azzurro', 'zaino_azzurro.webp', 29.99, 50, 9),
(14, 'Rosa', 'zaino_20l_rosa.webp', 39.99, 30, 10),
(15, 'Nero', 'zaino_20l_nero.webp', 39.99, 30, 10),
(16, 'Grigio', 'zaino_20l_grigio.webp', 39.99, 30, 10),
(17, 'Rosa', 'agenda_rosa.webp', 15.99, 20, 11),
(18, 'Verde', 'agenda_verde.webp', 15.99, 20, 11);

-- --------------------------------------------------------

--
-- Struttura della tabella `venditore`
--

CREATE TABLE `venditore` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `partita_iva` varchar(11) NOT NULL,
  `telefono` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `venditore`
--

INSERT INTO `venditore` (`id`, `nome`, `email`, `partita_iva`, `telefono`) VALUES
(1, 'Legami S.p.A.', 'info@legami.com', '12345678901', '0862893282'),
(2, 'Stabilo GmbH', 'contact@stabilo.com', '98765432109', '0862758391'),
(3, 'Moleskine S.r.l.', 'support@moleskine.com', '11223344556', '0862114689'),
(4, 'Faber-Castell AG', 'info@fabercastell.com', '22334455667', '0862256676'),
(5, 'Paper Mate Inc.', 'sales@papermate.com', '33445566778', '0862340991'),
(6, 'Pilot Corporation', 'service@pilot.com', '44556677889', '0862311590');

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `associato`
--
ALTER TABLE `associato`
  ADD PRIMARY KEY (`id`),
  ADD KEY `associato_utente` (`id_utente`),
  ADD KEY `associato_metodo_di_pagamento` (`id_metodo_di_pagamento`);

--
-- Indici per le tabelle `carrello`
--
ALTER TABLE `carrello`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carrello_utente` (`id_utente`),
  ADD KEY `carrello_variante` (`id_variante`);

--
-- Indici per le tabelle `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`nome`);

--
-- Indici per le tabelle `compone`
--
ALTER TABLE `compone`
  ADD PRIMARY KEY (`id`),
  ADD KEY `compone_ordine` (`ordine`),
  ADD KEY `compone_variante` (`variante`);

--
-- Indici per le tabelle `domicilio`
--
ALTER TABLE `domicilio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `domicilio_utente` (`utente`),
  ADD KEY `domicilio_indirizzo` (`indirizzo`);

--
-- Indici per le tabelle `gruppo`
--
ALTER TABLE `gruppo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Indici per le tabelle `gruppo_con_servizio`
--
ALTER TABLE `gruppo_con_servizio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gruppo_con_servizio_gruppo` (`id_gruppo`),
  ADD KEY `gruppo_con_servizio_servizio` (`id_servizio`);

--
-- Indici per le tabelle `include`
--
ALTER TABLE `include`
  ADD PRIMARY KEY (`id`),
  ADD KEY `include_richiestaproduzione` (`richiesta`),
  ADD KEY `include_variante` (`variante`);

--
-- Indici per le tabelle `indirizzo`
--
ALTER TABLE `indirizzo`
  ADD PRIMARY KEY (`id`);

--
-- Indici per le tabelle `metodo_di_pagamento`
--
ALTER TABLE `metodo_di_pagamento`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `univocita_carta` (`numero_carta`,`CVV`);

--
-- Indici per le tabelle `ordine`
--
ALTER TABLE `ordine`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codice_ordine` (`codice_ordine`),
  ADD KEY `ordine_indirizzo` (`id_indirizzo`),
  ADD KEY `ordine_metodo_di_pagamento` (`id_metodo_di_pagamento`),
  ADD KEY `ordine_utente` (`id_utente`);

--
-- Indici per le tabelle `preferiti`
--
ALTER TABLE `preferiti`
  ADD PRIMARY KEY (`id`),
  ADD KEY `preferiti_utente` (`utente`),
  ADD KEY `preferiti_prodotto` (`prodotto`);

--
-- Indici per le tabelle `problema`
--
ALTER TABLE `problema`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Indici per le tabelle `prodotto`
--
ALTER TABLE `prodotto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prodotto_categoria` (`categoria`),
  ADD KEY `prodotto_venditore` (`id_venditore`);

--
-- Indici per le tabelle `promozione`
--
ALTER TABLE `promozione`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promozione_variante` (`prodotto`);

--
-- Indici per le tabelle `recensione`
--
ALTER TABLE `recensione`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recensione_prodotto` (`prodotto`),
  ADD KEY `recensione_utente` (`utente`);

--
-- Indici per le tabelle `reso`
--
ALTER TABLE `reso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reso_ordine` (`ordine`),
  ADD KEY `reso_utente` (`utente`);

--
-- Indici per le tabelle `richiesta_produzione`
--
ALTER TABLE `richiesta_produzione`
  ADD PRIMARY KEY (`id`),
  ADD KEY `richiestaproduzione_amministratore` (`id_amministratore`);

--
-- Indici per le tabelle `servizio`
--
ALTER TABLE `servizio`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `script` (`script`);

--
-- Indici per le tabelle `ticket`
--
ALTER TABLE `ticket`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_utente` (`utente`),
  ADD KEY `ticket_problema` (`problema`);

--
-- Indici per le tabelle `utente`
--
ALTER TABLE `utente`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indici per le tabelle `utente_con_gruppo`
--
ALTER TABLE `utente_con_gruppo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utente_con_gruppo_utente` (`id_utente`),
  ADD KEY `utente_con_gruppo_gruppo` (`id_gruppo`);

--
-- Indici per le tabelle `variante`
--
ALTER TABLE `variante`
  ADD PRIMARY KEY (`id`),
  ADD KEY `variante_prodotto` (`prodotto`);

--
-- Indici per le tabelle `venditore`
--
ALTER TABLE `venditore`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `partita_iva` (`partita_iva`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `associato`
--
ALTER TABLE `associato`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT per la tabella `carrello`
--
ALTER TABLE `carrello`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la tabella `compone`
--
ALTER TABLE `compone`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT per la tabella `domicilio`
--
ALTER TABLE `domicilio`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT per la tabella `gruppo`
--
ALTER TABLE `gruppo`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT per la tabella `gruppo_con_servizio`
--
ALTER TABLE `gruppo_con_servizio`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT per la tabella `include`
--
ALTER TABLE `include`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT per la tabella `indirizzo`
--
ALTER TABLE `indirizzo`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT per la tabella `metodo_di_pagamento`
--
ALTER TABLE `metodo_di_pagamento`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT per la tabella `ordine`
--
ALTER TABLE `ordine`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT per la tabella `preferiti`
--
ALTER TABLE `preferiti`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT per la tabella `problema`
--
ALTER TABLE `problema`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT per la tabella `prodotto`
--
ALTER TABLE `prodotto`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT per la tabella `promozione`
--
ALTER TABLE `promozione`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT per la tabella `recensione`
--
ALTER TABLE `recensione`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la tabella `reso`
--
ALTER TABLE `reso`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT per la tabella `richiesta_produzione`
--
ALTER TABLE `richiesta_produzione`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT per la tabella `servizio`
--
ALTER TABLE `servizio`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT per la tabella `ticket`
--
ALTER TABLE `ticket`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT per la tabella `utente`
--
ALTER TABLE `utente`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT per la tabella `utente_con_gruppo`
--
ALTER TABLE `utente_con_gruppo`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT per la tabella `variante`
--
ALTER TABLE `variante`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT per la tabella `venditore`
--
ALTER TABLE `venditore`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `associato`
--
ALTER TABLE `associato`
  ADD CONSTRAINT `associato_metodo_di_pagamento` FOREIGN KEY (`id_metodo_di_pagamento`) REFERENCES `metodo_di_pagamento` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `associato_utente` FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `carrello`
--
ALTER TABLE `carrello`
  ADD CONSTRAINT `carrello_utente` FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `carrello_variante` FOREIGN KEY (`id_variante`) REFERENCES `variante` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `compone`
--
ALTER TABLE `compone`
  ADD CONSTRAINT `compone_ordine` FOREIGN KEY (`ordine`) REFERENCES `ordine` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `compone_variante` FOREIGN KEY (`variante`) REFERENCES `variante` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Limiti per la tabella `domicilio`
--
ALTER TABLE `domicilio`
  ADD CONSTRAINT `domicilio_indirizzo` FOREIGN KEY (`indirizzo`) REFERENCES `indirizzo` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `domicilio_utente` FOREIGN KEY (`utente`) REFERENCES `utente` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `gruppo_con_servizio`
--
ALTER TABLE `gruppo_con_servizio`
  ADD CONSTRAINT `gruppo_con_servizio_gruppo` FOREIGN KEY (`id_gruppo`) REFERENCES `gruppo` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gruppo_con_servizio_servizio` FOREIGN KEY (`id_servizio`) REFERENCES `servizio` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `include`
--
ALTER TABLE `include`
  ADD CONSTRAINT `include_richiestaproduzione` FOREIGN KEY (`richiesta`) REFERENCES `richiesta_produzione` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `include_variante` FOREIGN KEY (`variante`) REFERENCES `variante` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `ordine`
--
ALTER TABLE `ordine`
  ADD CONSTRAINT `ordine_indirizzo` FOREIGN KEY (`id_indirizzo`) REFERENCES `indirizzo` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `ordine_metodo_di_pagamento` FOREIGN KEY (`id_metodo_di_pagamento`) REFERENCES `metodo_di_pagamento` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `ordine_utente` FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `preferiti`
--
ALTER TABLE `preferiti`
  ADD CONSTRAINT `preferiti_prodotto` FOREIGN KEY (`prodotto`) REFERENCES `prodotto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `preferiti_utente` FOREIGN KEY (`utente`) REFERENCES `utente` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `prodotto`
--
ALTER TABLE `prodotto`
  ADD CONSTRAINT `prodotto_categoria` FOREIGN KEY (`categoria`) REFERENCES `categoria` (`nome`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `prodotto_venditore` FOREIGN KEY (`id_venditore`) REFERENCES `venditore` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `promozione`
--
ALTER TABLE `promozione`
  ADD CONSTRAINT `promozione_variante` FOREIGN KEY (`prodotto`) REFERENCES `variante` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `recensione`
--
ALTER TABLE `recensione`
  ADD CONSTRAINT `recensione_prodotto` FOREIGN KEY (`prodotto`) REFERENCES `prodotto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `recensione_utente` FOREIGN KEY (`utente`) REFERENCES `utente` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `reso`
--
ALTER TABLE `reso`
  ADD CONSTRAINT `reso_ordine` FOREIGN KEY (`ordine`) REFERENCES `ordine` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `reso_utente` FOREIGN KEY (`utente`) REFERENCES `utente` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `richiesta_produzione`
--
ALTER TABLE `richiesta_produzione`
  ADD CONSTRAINT `richiestaproduzione_amministratore` FOREIGN KEY (`id_amministratore`) REFERENCES `utente` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Limiti per la tabella `ticket`
--
ALTER TABLE `ticket`
  ADD CONSTRAINT `ticket_problema` FOREIGN KEY (`problema`) REFERENCES `problema` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `ticket_utente` FOREIGN KEY (`utente`) REFERENCES `utente` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `utente_con_gruppo`
--
ALTER TABLE `utente_con_gruppo`
  ADD CONSTRAINT `utente_con_gruppo_gruppo` FOREIGN KEY (`id_gruppo`) REFERENCES `gruppo` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `utente_con_gruppo_utente` FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `variante`
--
ALTER TABLE `variante`
  ADD CONSTRAINT `variante_prodotto` FOREIGN KEY (`prodotto`) REFERENCES `prodotto` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
