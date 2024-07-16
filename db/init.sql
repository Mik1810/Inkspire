CREATE DATABASE IF NOT EXISTS Inkspire;

USE Inkspire;

DROP TABLE IF EXISTS `include`;
DROP TABLE IF EXISTS richiesta_produzione;
DROP TABLE IF EXISTS recensione;
DROP TABLE IF EXISTS ticket;
DROP TABLE IF EXISTS problema;
DROP TABLE IF EXISTS preferiti;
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

-- relazione tra utente e prodotto
CREATE TABLE preferiti (
    id INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utente INTEGER UNSIGNED,
    prodotto INTEGER UNSIGNED,
    CONSTRAINT preferiti_utente FOREIGN KEY (utente)
        REFERENCES utente (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT preferiti_prodotto FOREIGN KEY (prodotto)
        REFERENCES prodotto (id)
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
    colore  VARCHAR(7) NOT NULL,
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

        

