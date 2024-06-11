USE Inkspire;

-- Popolamento della tabella categoria
INSERT INTO categoria (nome) VALUES ('Quaderni'), ('Penne'), ('Matite'), ('Gomme'), ('Righelli'), ('Zaino');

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
('Gomma bianca', 'Gomma per cancellare tratti a matita', 'Gomme', 4),
('Righello 30 cm', 'Righello trasparente lungo 30 cm', 'Righelli', 5),
('Quaderno a quadretti', 'Quaderno formato A4 a quadretti, 100 pagine', 'Quaderni', 6),
('Penna cancellabile', 'Penna cancellabile con gomma incorporata', 'Penne', 1),
('Righello 60 cm', 'Righello blu lungo 60 cm', 'Righelli', 3),
('Zaino 10L', 'Zaino capacità 10 litri, con tasca frontale e spallacci imbottiti', 'Zaino', 4),
('Zaino 20L', 'Zaino capacità 20 litri, con tasca frontale e spallacci imbottiti', 'Zaino', 6);

-- Popolamento della tabella variante
INSERT INTO variante (colore, url_immagine, prezzo, disponibilita, prodotto) VALUES 
('Bianco', 'quaderno_a_righe.webp', 2.99, 100, 1),
('Blu', 'penna_a_sfera.webp', 0.99, 200, 2),
('Giallo', 'url_immagine_matita_gialla.jpg', 0.49, 150, 3),
('Bianco', 'url_immagine_gomma_bianca.jpg', 1.49, 300, 4),
('Trasparente', 'url_immagine_righello_trasparente.jpg', 0.79, 250, 5),
('Rosso', 'url_immagine_quaderno_rosso.jpg', 2.99, 100, 6),
('Nero', 'url_immagine_penna_nera_canc.jpg', 0.99, 200, 7),
('Blu', 'url_immagine_penna_blu_canc.jpg', 0.99, 200, 7),
('Rosso', 'url_immagine_penna_rossa_canc.jpg', 0.99, 200, 7),
('Blu', 'url_immagine_righello_blu.jpg', 1.99, 250, 8),
('Rosso', 'url_immagine_zaino_rosso_10l.jpg', 29.99, 50, 9),
('Rosa', 'url_immagine_zaino_rosa_10l.jpg', 29.99, 50, 9),
('Azzurro', 'url_immagine_zaino_azzurro_10l.jpg', 29.99, 50, 9),
('Blu', 'url_immagine_zaino_blu_20l.jpg', 39.99, 30, 10),
('Nero', 'url_immagine_zaino_nero_20l.jpg', 39.99, 30, 10),
('Bordeaux', 'url_immagine_zaino_bordeaux_20l.jpg', 39.99, 30, 10);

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

INSERT INTO servizio (script) VALUES
('admin_dashboard.php'),
('logged-in.php');

INSERT INTO gruppo_con_servizio(id_gruppo, id_servizio) VALUES
(1, 1),
(2, 2);

-- Popolamento della tabella carrello
INSERT INTO carrello (id_variante, id_utente, quantita, is_regalo) VALUES 
(1, 1, 2, 0),
(2, 2, 3, 0),
(3, 2, 1, 1),
(16, 3, 1, 1),
(8, 3, 1, 0);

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
INSERT INTO ordine (codice_ordine, stato, id_indirizzo, id_metodo_di_pagamento, id_utente) VALUES 
(123456, 'Consegnato', 1, 1, 1),
(789012, 'In consegna', 2, 2, 2),
(345678, 'In elaborazione', 3, 3, 3);

-- Popolamento della tabella associato
INSERT INTO associato (id_utente, id_metodo_di_pagamento) VALUES 
(1, 1),
(2, 2),
(3, 3),
(4, 3);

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
(1, 1),
(2, 2),
(3, 3),
(4, 3);

-- Popolamento della tabella preferiti
INSERT INTO preferiti (utente, prodotto) VALUES 
(1, 1),
(1, 5),
(1, 7),
(2, 2),
(2, 4),
(3, 6),
(3, 3);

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
('Prodotto sbagliato'),
('Prodotto rovinato'),
('Spedizione non arrivata');

-- Popolamento della tabella ticket
INSERT INTO ticket (descrizione, stato, utente, problema) VALUES 
('Richiesta di assistenza per prodotto danneggiato', 'Aperto', 1, 2),
('Il prodotto richiesto non è ancora arrivato dopo un mese', 'Risolto', 2, 3);

-- Popolamento della tabella recensione
INSERT INTO recensione (stelle, commento, prodotto, utente) VALUES 
(4, 'Ottimo quaderno, carta di buona qualità', 1, 1),
(5, 'Penna scrive in modo fluido, la consiglio', 2, 2),
(3, 'Comodo per scuola e lavoro, ma purtroppo il tessuto non è molto resistente e si sta iniziando a rovinare', 9, 3),
(5, 'Zaino molto capiente e comodo, lo consiglio', 10, 3),
(4, 'Ottima penna, inchiostro fluido ma la gomma lascia qualche residuo sul foglio', 7, 5),
(2, 'Matita di bassa qualità, si rompe facilmente', 3, 4);