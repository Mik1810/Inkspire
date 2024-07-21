CREATE DATABASE IF NOT EXISTS Inkspire;

USE Inkspire;

DROP TABLE IF EXISTS `include`;
DROP TABLE IF EXISTS richiesta_produzione;
DROP TABLE IF EXISTS recensione;
DROP TABLE IF EXISTS ticket;
DROP TABLE IF EXISTS problema;
DROP TABLE IF EXISTS domicilio;
DROP TABLE IF EXISTS reso;
DROP TABLE IF EXISTS compone;
DROP TABLE IF EXISTS associato;
DROP TABLE IF EXISTS ordine;
DROP TABLE IF EXISTS metodo_di_pagamento;
DROP TABLE IF EXISTS indirizzo;
DROP TABLE IF EXISTS wishlist;
DROP TABLE IF EXISTS carrello;
DROP TABLE IF EXISTS promozione;
DROP TABLE IF EXISTS variante;
DROP TABLE IF EXISTS gruppo_con_servizio;
DROP TABLE IF EXISTS servizio;
DROP TABLE IF EXISTS utente_con_gruppo;
DROP TABLE IF EXISTS gruppo;
DROP TABLE IF EXISTS utente;
DROP TABLE IF EXISTS prodotto;
DROP TABLE IF EXISTS venditore;
DROP TABLE IF EXISTS categoria;
DROP TABLE IF EXISTS carosello;
DROP TABLE IF EXISTS testimonial;



CREATE TABLE categoria (
    nome VARCHAR(100) PRIMARY KEY
);

CREATE TABLE venditore (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    partita_iva VARCHAR(11) NOT NULL UNIQUE,
    telefono VARCHAR(10) NOT NULL
);

CREATE TABLE prodotto (   id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codice CHAR(10) NOT NULL,
    nome VARCHAR(100) NOT NULL,
    descrizione VARCHAR(256),
    categoria VARCHAR(100),
    id_venditore INTEGER UNSIGNED NOT NULL,
    CONSTRAINT prodotto_categoria FOREIGN KEY (categoria)
        REFERENCES categoria (nome)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT prodotto_venditore FOREIGN KEY (id_venditore)
        REFERENCES venditore (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE variante (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    colore VARCHAR(100) NOT NULL,
    url_immagine VARCHAR(256),
    prezzo DECIMAL(10 , 2 ) UNSIGNED NOT NULL,
    disponibilita INTEGER UNSIGNED NOT NULL,
    prodotto INTEGER UNSIGNED NOT NULL,
    CONSTRAINT variante_prodotto FOREIGN KEY (prodotto)
        REFERENCES prodotto (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE promozione (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    prodotto INTEGER UNSIGNED NOT NULL,
    CONSTRAINT promozione_variante FOREIGN KEY (prodotto)
        REFERENCES variante (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    prezzo_nuovo DECIMAL(10 , 2 ) UNSIGNED NOT NULL
);

-- Da qui parte la gestione degli utenti come la vuole il prof

CREATE TABLE utente (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(256) NOT NULL,
    nome VARCHAR(100) NOT NULL,
    cognome VARCHAR(100) NOT NULL
);

CREATE TABLE gruppo (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE utente_con_gruppo(
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_utente INTEGER UNSIGNED NOT NULL,
    id_gruppo INTEGER UNSIGNED NOT NULL,
    CONSTRAINT utente_con_gruppo_utente FOREIGN KEY (id_utente)
        REFERENCES utente (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT utente_con_gruppo_gruppo FOREIGN KEY (id_gruppo)
        REFERENCES gruppo (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE servizio (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    script VARCHAR(100) NOT NULL UNIQUE,
    allowed_referer BOOLEAN DEFAULT FALSE NOT NULL
);

CREATE TABLE gruppo_con_servizio (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_gruppo INTEGER UNSIGNED NOT NULL,
    id_servizio INTEGER UNSIGNED NOT NULL,
    CONSTRAINT gruppo_con_servizio_gruppo FOREIGN KEY (id_gruppo)
        REFERENCES gruppo (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT gruppo_con_servizio_servizio FOREIGN KEY (id_servizio)
        REFERENCES servizio (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- Relazione tra variante e utente
CREATE TABLE carrello (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_variante INTEGER UNSIGNED NOT NULL,
    id_utente INTEGER UNSIGNED NOT NULL,
    quantita INTEGER UNSIGNED NOT NULL,
    is_regalo BOOLEAN DEFAULT FALSE NOT NULL,
    CONSTRAINT carrello_utente FOREIGN KEY (id_utente)
        REFERENCES utente (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT carrello_variante FOREIGN KEY (id_variante)
        REFERENCES variante (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE wishlist (
      id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      id_variante INTEGER UNSIGNED NOT NULL,
      id_utente INTEGER UNSIGNED NOT NULL,
      CONSTRAINT wishlist_utente FOREIGN KEY (id_utente)
          REFERENCES utente (id)
          ON DELETE CASCADE ON UPDATE CASCADE,
      CONSTRAINT wishlist_variante FOREIGN KEY (id_variante)
          REFERENCES variante (id)
          ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE indirizzo (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cognome VARCHAR(100) NOT NULL,
    via VARCHAR(256) NOT NULL,
    civico INTEGER UNSIGNED NOT NULL,
    citta VARCHAR(100) NOT NULL,
    provincia VARCHAR(2) NOT NULL
);

CREATE TABLE metodo_di_pagamento (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero_carta VARCHAR(16) NOT NULL,
    CVV VARCHAR(3) NOT NULL,
    scadenza DATE NOT NULL,
    nome_titolare VARCHAR(100) NOT NULL,
    cognome_titolare VARCHAR(100) NOT NULL,
    CONSTRAINT univocita_carta UNIQUE (numero_carta , CVV)
);

CREATE TABLE ordine (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codice_ordine INTEGER UNSIGNED UNIQUE NOT NULL,
    stato ENUM('In elaborazione', 'In consegna', 'Consegnato') NOT NULL,
    data_emissione TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    prezzo DECIMAL(10 , 2 ) UNSIGNED NOT NULL,
    spedizione DECIMAL(10 , 2 ) UNSIGNED NOT NULL,
    id_indirizzo INTEGER UNSIGNED NULL,
    CONSTRAINT ordine_indirizzo FOREIGN KEY (id_indirizzo)
        REFERENCES indirizzo (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    id_metodo_di_pagamento INTEGER UNSIGNED NULL,
    CONSTRAINT ordine_metodo_di_pagamento FOREIGN KEY (id_metodo_di_pagamento)
        REFERENCES metodo_di_pagamento (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    id_utente INTEGER UNSIGNED NOT NULL,
    CONSTRAINT ordine_utente FOREIGN KEY (id_utente)
        REFERENCES utente (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- Relazione tra utente e metodo di pagamento
CREATE TABLE associato (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_utente INTEGER UNSIGNED NOT NULL,
    CONSTRAINT associato_utente FOREIGN KEY (id_utente)
        REFERENCES utente (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    id_metodo_di_pagamento INTEGER UNSIGNED NOT NULL,
    CONSTRAINT associato_metodo_di_pagamento FOREIGN KEY (id_metodo_di_pagamento)
        REFERENCES metodo_di_pagamento (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- relazione tra ordine e variante
CREATE TABLE compone (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ordine INTEGER UNSIGNED NOT NULL,
    variante INTEGER UNSIGNED,
    quantita INTEGER UNSIGNED NOT NULL,
    is_regalo BOOLEAN DEFAULT FALSE NOT NULL,
    CONSTRAINT compone_ordine FOREIGN KEY (ordine)
        REFERENCES ordine (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT compone_variante FOREIGN KEY (variante)
        REFERENCES variante (id)
        ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE reso (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codice INTEGER UNSIGNED NOT NULL,
    stato ENUM('In elaborazione', 'Accettato', 'Rifiutato') NOT NULL,
    motivazione VARCHAR(200) NOT NULL,
    data_richiesta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ordine INTEGER UNSIGNED,
    utente INTEGER UNSIGNED NOT NULL,
    CONSTRAINT reso_ordine FOREIGN KEY (ordine)
        REFERENCES ordine (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT reso_utente FOREIGN KEY (utente)
        REFERENCES utente (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);
 
CREATE TABLE domicilio (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utente INTEGER UNSIGNED NOT NULL,
    indirizzo INTEGER UNSIGNED NOT NULL,
    CONSTRAINT domicilio_utente FOREIGN KEY (utente)
        REFERENCES utente (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT domicilio_indirizzo FOREIGN KEY (indirizzo)
        REFERENCES indirizzo (id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE problema (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE ticket (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codice INTEGER UNSIGNED NOT NULL,
    data DATE NOT NULL,
    descrizione TEXT NOT NULL,
    stato ENUM('Aperto', 'Risolto'),
    utente INTEGER UNSIGNED NOT NULL,
    problema INTEGER UNSIGNED NOT NULL,
    risposta TEXT,
    CONSTRAINT ticket_utente FOREIGN KEY (utente)
        REFERENCES utente (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT ticket_problema FOREIGN KEY (problema)
        REFERENCES problema (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE recensione (
	id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    stelle INTEGER UNSIGNED NOT NULL,
    commento VARCHAR(1024) DEFAULT '' NOT NULL,
    /*
    Se non è presente un commento ma solo una valutazione con
	le stelle, allora preferisco avere il commento settato di 
	default a stringa vuota piuttosto che a NULL. Così evito
    simpatiche eccezioni lato back-end.
    */
    prodotto INTEGER UNSIGNED NOT NULL,
    utente INTEGER UNSIGNED NOT NULL,
    ordine INTEGER UNSIGNED NOT NULL,
    CONSTRAINT recensione_ordine FOREIGN KEY (ordine)
        REFERENCES ordine (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT recensione_prodotto FOREIGN KEY (prodotto)
        REFERENCES prodotto (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
	CONSTRAINT recensione_utente FOREIGN KEY (utente)
        REFERENCES utente (id)
        ON DELETE CASCADE ON UPDATE CASCADE, 
	CONSTRAINT stelle_check CHECK (stelle >= 1 AND stelle <= 5)
);


CREATE TABLE richiesta_produzione (
	id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_amministratore INTEGER UNSIGNED,
    data_emissione TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    gravita ENUM('Rosso', 'Arancione', 'Giallo') NOT NULL,
    CONSTRAINT richiestaproduzione_amministratore FOREIGN KEY (id_amministratore)
        REFERENCES utente (id)
        ON DELETE SET NULL ON UPDATE CASCADE
);

-- relazione tra una richiesta di produzione e le variante che comprende
CREATE TABLE include (
	id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	richiesta INTEGER UNSIGNED NOT NULL,
    variante INTEGER UNSIGNED NOT NULL,
    quantita INTEGER UNSIGNED NOT NULL,
    CONSTRAINT include_richiestaproduzione FOREIGN KEY (richiesta)
        REFERENCES richiesta_produzione (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
	CONSTRAINT include_variante FOREIGN KEY (variante)
		REFERENCES variante(id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE carosello(
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    testo_grande VARCHAR(200) NOT NULL,
    testo_piccolo VARCHAR(200),
    url_immagine VARCHAR(100) NOT NULL
);

CREATE TABLE testimonial(
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descrizione VARCHAR(100) NOT NULL,
    testo VARCHAR(200) NOT NULL
);
-- FUNCTIONS --

/* per generare un codice alfanumerico automaticamente */
DROP FUNCTION IF EXISTS generate_codice;
DELIMITER $$

CREATE FUNCTION generate_codice()
RETURNS CHAR(10)
DETERMINISTIC
BEGIN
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

-- PROCEDURES --
/* 
gestione delete di un metodo di pagamento
*/
DROP PROCEDURE IF EXISTS delete_metodo_di_pagamento;
DELIMITER $$
CREATE PROCEDURE delete_metodo_di_pagamento(id_metodo INTEGER UNSIGNED, id_user INTEGER UNSIGNED)
BEGIN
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
DELIMITER ;

/* 
gestione delete di un indirizzo
*/
DROP PROCEDURE IF EXISTS delete_indirizzo;
DELIMITER $$
CREATE PROCEDURE delete_indirizzo(id_indirizzo INTEGER UNSIGNED, id_utente INTEGER UNSIGNED)
BEGIN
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
DELIMITER ;

-- TRIGGERS --

/* per generare codice automaticamente*/
DROP TRIGGER IF EXISTS before_insert_prodotto;

DELIMITER $$

CREATE TRIGGER before_insert_prodotto
BEFORE INSERT ON prodotto
FOR EACH ROW
BEGIN
    IF NEW.codice IS NULL OR NEW.codice = '' THEN
        SET NEW.codice = generate_codice();
    END IF;
END$$

DELIMITER ;

DROP TRIGGER IF EXISTS before_insert_ordine_trigger;

DELIMITER $$

/*
trigger per impedire di creare ordini con indirizzi null
*/

CREATE TRIGGER before_insert_ordine_trigger
    BEFORE INSERT ON ordine
    FOR EACH ROW
BEGIN
    IF NEW.id_indirizzo IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Indirizzo non può essere NULL';
    END IF;
END$$

DELIMITER ;



USE Inkspire;

-- Popolamento della tabella categoria
INSERT INTO categoria (nome) VALUES ('Quaderni'), ('Penne'), ('Matite'), ('Gomme'), ('Righelli'), ('Zaino'), ('Agenda');

INSERT INTO venditore (nome, email, partita_iva, telefono) VALUES
                                                               ('Legami S.p.A.', 'info@legami.com', '12345678901', '0862893282'),
                                                               ('Stabilo GmbH', 'contact@stabilo.com', '98765432109', '0862758391'),
                                                               ('Moleskine S.r.l.', 'support@moleskine.com', '11223344556', '0862114689'),
                                                               ('Faber-Castell AG', 'info@fabercastell.com', '22334455667', '0862256676'),
                                                               ('Paper Mate Inc.', 'sales@papermate.com', '33445566778', '0862340991'),
                                                               ('Pilot Corporation', 'service@pilot.com', '44556677889', '0862311590');

-- Popolamento della tabella prodotto
INSERT INTO prodotto (nome, descrizione, categoria, id_venditore) VALUES
                                                                      ('Quaderno a righe', 'Quaderno formato A4 a righe, 100 pagine', 'Quaderni', 1),
                                                                      ('Penna a sfera', 'Penna a sfera blu con punta media', 'Penne', 2),
                                                                      ('Matita HB', 'Matita con durezza HB, ideale per scrittura e disegno', 'Matite', 3),
                                                                      ('Gomma', 'Gomma per cancellare tratti a matita', 'Gomme', 4),
                                                                      ('Righello 15 cm', 'Righello trasparente lungo 15 cm', 'Righelli', 5),
                                                                      ('Quaderno a quadretti', 'Quaderno formato A4 a quadretti, 100 pagine', 'Quaderni', 6),
                                                                      ('Penna cancellabile', 'Penna cancellabile con gomma incorporata', 'Penne', 1),
                                                                      ('Righello 30 cm', 'Righello blu lungo 30 cm', 'Righelli', 3),
                                                                      ('Zaino 10L', 'Zaino capacità 10 litri, con tasca frontale e spallacci imbottiti', 'Zaino', 4),
                                                                      ('Zaino 20L', 'Zaino capacità 20 litri, con tasca frontale e spallacci imbottiti', 'Zaino', 6),
                                                                      ('Agenda', 'Agenda 18 Mesi Settimanale - Medium - 2024/2025', 'Agenda', 2);

-- Popolamento della tabella variante
INSERT INTO variante (colore, url_immagine, prezzo, disponibilita, prodotto) VALUES
                                                                                 ('Bianco', 'quaderno_a_righe.webp', 2.99, 100, 1),
                                                                                 ('Blu', 'penna_a_sfera.webp', 0.99, 200, 2),
                                                                                 ('Giallo', 'matita_hb_gialla.webp', 0.49, 150, 3),
                                                                                 ('Verde', 'gomma_verde.webp', 1.49, 300, 4),
                                                                                 ('Trasparente', 'righello_transparente.webp', 0.79, 250, 5),
                                                                                 ('Rosa', 'quaderno_rosa.webp', 2.99, 100, 6),
                                                                                 ('Nero', 'penna_nera.webp', 0.99, 200, 7),
                                                                                 ('Blu', 'penna_blu.webp', 0.99, 200, 7),
                                                                                 ('Rosso', 'penna_rossa.webp', 0.99, 200, 7),
                                                                                 ('Nero', 'righello_nero.webp', 1.99, 250, 8),
                                                                                 ('Rosa', 'zaino_rosa.webp', 29.99, 50, 9),
                                                                                 ('Blu', 'zaino_blu.webp', 29.99, 50, 9),
                                                                                 ('Azzurro', 'zaino_azzurro.webp', 29.99, 50, 9),
                                                                                 ('Rosa', 'zaino_20l_rosa.webp', 39.99, 30, 10),
                                                                                 ('Nero', 'zaino_20l_nero.webp', 39.99, 30, 10),
                                                                                 ('Grigio', 'zaino_20l_grigio.webp', 39.99, 30, 10),
                                                                                 ('Rosa', 'agenda_rosa.webp', 15.99, 20, 11),
                                                                                 ('Verde', 'agenda_verde.webp', 15.99, 20, 11);


-- Popolamento della tabella promozione
INSERT INTO promozione (prodotto, prezzo_nuovo) VALUES
                                                    (1, 1.99),
                                                    (3, 0.39),
                                                    (6, 1.99),
                                                    (9, 24.99),
                                                    (10, 34.99);

-- Popolamento della tabella utente
INSERT INTO utente (email, password, nome, cognome) VALUES
                                                        ('admin@example.com', '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918', 'Admin', 'Admin'), #admin
                                                        ('michael@example.com', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', 'Michael', 'Piccirilli'), #password123
                                                        ('giulia@example.com', 'fbb4a8a163ffa958b4f02bf9cabb30cfefb40de803f2c4c346a9d39b3be1b544', 'Giulia', 'Di Flamminio'), #securepass
                                                        ('gea@example.com', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 'Gea', 'Viozzi'), #123456
                                                        ('emanuele@example.com', '11f52f7857db2224674e279053d9b4778bf921d894cebd1e8bd402e4310e9ca6', 'Emanuele', 'Scardecchia'); #password000

-- Popolamento della tabella gruppo
INSERT INTO gruppo (nome) VALUES ('Amministratore'), ('Utente');

INSERT INTO utente_con_gruppo (id_utente, id_gruppo) VALUES
                                                         (1, 1),
                                                         (2, 2),
                                                         (3, 2),
                                                         (4, 2),
                                                         (5, 2);

INSERT INTO servizio (script, allowed_referer) VALUES
                                                   ('prodotti-admin.php', FALSE),
                                                   ('logged-in.php', FALSE),
                                                   ('account.php', FALSE),
                                                   ('manage-cards.php', FALSE),
                                                   ('order-summary.php', FALSE),
                                                   ('payment.php', FALSE),
                                                   ('manage-address.php', FALSE),
                                                   ('add-card.php', FALSE),
                                                   ('add-address.php', FALSE),
                                                   ('change-password.php', FALSE),
                                                   ('cart.php', TRUE),
                                                   ('returned.php', TRUE),
                                                   ('wishlist.php', TRUE),
                                                   ('support.php', TRUE),
                                                   ('ordini-admin.php', FALSE),
                                                   ('contenuti-admin.php', FALSE),
                                                   ('promozioni-admin.php', FALSE),
                                                   ('ticket-admin.php', FALSE),
                                                   ('vendors-admin.php', FALSE),
                                                   ('richiesta-produzione.php', FALSE);
-- TRUE indica che il servizio può essere richiamato come referer, non è necessario legarlo
-- ad un gruppo dal momento che anche un utente non loggato ha accesso al carrello

INSERT INTO gruppo_con_servizio(id_gruppo, id_servizio) VALUES
                                                            (1, 1),
                                                            (2, 2),
                                                            (2, 3),
                                                            (2, 4),
                                                            (2, 5),
                                                            (2, 6),
                                                            (2, 7),
                                                            (2, 8),
                                                            (2, 9),
                                                            (2, 10),
                                                            (2, 12),
                                                            (2, 13),
                                                            (2, 14),

                                                            (1, 15),
                                                            (1, 16),
                                                            (1, 17),
                                                            (1, 18),
                                                            (1, 19),
                                                            (1, 20);

-- Popolamento della tabella indirizzo
INSERT INTO indirizzo (nome, cognome, via, civico, citta, provincia) VALUES
                                                                         ('Michael', 'Piccirilli', 'Via R. Borgognoni', 12, 'Teramo', 'TE'),
                                                                         ('Giulia', 'Di Flamminio', 'Via Garibaldi', 456, 'Roma', 'RM'),
                                                                         ('Gea', 'Viozzi', 'Corso Vittorio Emanuele', 789, 'Porto Sant\'Elpidio', 'FM');

-- Popolamento della tabella metodo_di_pagamento
INSERT INTO metodo_di_pagamento (numero_carta, CVV, scadenza, nome_titolare, cognome_titolare) VALUES
                                                                                                   ('1234567890123456', '123', '2025-12-01', 'Michael', 'Piccirilli'),
                                                                                                   ('9876543210987654', '456', '2024-09-01', 'Giulia', 'Di Flamminio'),
                                                                                                   ('1111222233334444', '789', '2023-06-01', 'Gea', 'Viozzi');

-- Popolamento della tabella ordine
INSERT INTO ordine (codice_ordine, stato, prezzo, spedizione, id_indirizzo, id_metodo_di_pagamento, id_utente) VALUES
                                                                                                                   (123456, 'Consegnato', 7.98, 2.00, 1,  1, 1),
                                                                                                                   (789012, 'In consegna', 4.97,  2.00,  2, 2, 2),
                                                                                                                   (345678, 'In elaborazione',  5.49, 5.00, 3, 3, 3);

-- Popolamento della tabella associato
INSERT INTO associato (id_utente, id_metodo_di_pagamento) VALUES
                                                              (2, 1),
                                                              (3, 2),
                                                              (4, 3),
                                                              (5, 3);

-- Popolamento della tabella compone
INSERT INTO compone (ordine, variante, quantita, is_regalo) VALUES
                                                                (1, 1, 2, 0),
                                                                (2, 2, 3, 0),
                                                                (3, 3, 1, 1);

-- Popolamento della tabella reso
INSERT INTO reso (codice, stato, motivazione, ordine, utente) VALUES
                                                                  (284712, 'In elaborazione', 'Prodotto non conforme alle aspettative', 1, 1),
                                                                  (572344, 'Accettato', 'Prodotto danneggiato', 2, 2),
                                                                  (482364, 'Rifiutato', 'Cambio idea', 3, 3);

-- Popolamento della tabella domicilio
INSERT INTO domicilio (utente, indirizzo) VALUES
                                              (2, 1),
                                              (3, 2),
                                              (4, 3);

-- Popolamento della tabella richiesta_produzione
INSERT INTO richiesta_produzione (id_amministratore, gravita) VALUES
                                                                  (1, 'Rosso'),
                                                                  (1, 'Giallo'),
                                                                  (1, 'Arancione');

-- Popolamento della tabella include
INSERT INTO include (richiesta, variante, quantita) VALUES
                                                        (1, 1, 100),
                                                        (2, 2, 200);

-- Popolamento della tabella problema
INSERT INTO problema (nome) VALUES
                                ('Informazioni'),
                                ('Problemi con un ordine'),
                                ('Problemi con il mio account'),
                                ('Altro');

-- Popolamento della tabella ticket
INSERT INTO ticket (codice, data, descrizione, stato, utente, problema, risposta) VALUES
                                                                                      (123456, '2024-06-12', 'Il prodotto richiesto non è ancora arrivato dopo un mese', 'Risolto', 2, 2, 'Il prodotto è stato smarrito durante la spedizione, provvederemo a rimborsare l\'intero importo.'),
                                                                                      (678910, '2022-11-30', 'Salve, volevo sapere se lo zaino rosa è disponibile in magazzino', 'Risolto', 3, 1, 'Buonasera, sì lo zaino rosa è disponibile in magazzino ed è acquistabile direttamente dal nostro sito.'),
                                                                                      (234567, '2023-12-07', 'Richiesta di assistenza per prodotto danneggiato', 'Aperto', 1, 2, NULL),
                                                                                      (111213, '2023-01-15', 'Non riesco ad accedere al mio account', 'Aperto', 4, 3, NULL);

-- Popolamento della tabella recensione
INSERT INTO recensione (stelle, commento, prodotto, ordine, utente) VALUES
                                                                        (4, 'Ottimo quaderno, carta di buona qualità',1, 1, 1),
                                                                        (5, 'Penna scrive in modo fluido, la consiglio', 2, 2, 2),
-- (3, 'Comodo per scuola e lavoro, ma purtroppo il tessuto non è molto resistente e si sta iniziando a rovinare', 9, 1, 3),
-- (5, 'Zaino molto capiente e comodo, lo consiglio', 10, 1, 3),
-- (4, 'Ottima penna, inchiostro fluido ma la gomma lascia qualche residuo sul foglio', 7, 1, 5),
                                                                        (2, 'Matita di bassa qualità, si rompe facilmente', 3, 3, 4);

-- Popolamento della tabella wishlist
INSERT INTO wishlist (id_variante, id_utente) VALUES
                                                  (17, 3),
                                                  (18, 3),
                                                  (13, 2),
                                                  (7, 4),
                                                  (9, 5);

INSERT INTO carosello (testo_grande, testo_piccolo, url_immagine) VALUES
                                                                      ('Pronti per il back to school?', 'Penne cancellabili per tutti i gusti', 'penne_cancellabili.png'),
                                                                      ('Pronti per il back to school?', 'Dai un\'occhiata alle nostre agende', 'agenda-legami.png'),
                                                                      ('Pronti per il back to school?', 'Coloratissimi zaini per uno stile assicurato', 'zaino_rosa.png');

INSERT INTO testimonial (nome, descrizione, testo) VALUES
                                                       ('Roberto L.', 'Cliente da 5 anni', 'Da quando ho scoperto questo sito, non acquisto cancelleria da nessun altra parte. Hanno un ampia scelta e prezzi molto competitivi. Il servizio clienti è sempre disponibile e cordiale'),
                                                       ('Claudia G.', 'Imprenditrice', 'Ho trovato tutto il materiale di cancelleria di cui avevo bisogno per il mio ufficio su questo sito. La qualità dei prodotti è eccellente e la consegna è stata rapidissima. Consigliatissimo!');