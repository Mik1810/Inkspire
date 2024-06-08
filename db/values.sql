USE Inkspire;

-- Popolamento della tabella categoria
INSERT INTO categoria (nome) VALUES ('Quaderni'), ('Penne'), ('Matite'), ('Gomme'), ('Righelli');

-- Popolamento della tabella prodotto
INSERT INTO prodotto (nome, descrizione, categoria) VALUES 
('Quaderno a righe', 'Quaderno formato A4 a righe, 100 pagine', 'Quaderni'),
('Penna a sfera', 'Penna a sfera blu con punta media', 'Penne'),
('Matita HB', 'Matita con durezza HB, ideale per scrittura e disegno', 'Matite'),
('Gomma bianca', 'Gomma per cancellare tratti a matita', 'Gomme'),
('Righello 30 cm', 'Righello trasparente lungo 30 cm', 'Righelli');

-- Popolamento della tabella variante
INSERT INTO variante (colore, url_immagine, prezzo, disponibilita, prodotto) VALUES 
('Bianco', 'url_immagine_quaderno_bianco.jpg', 2.99, 100, 1),
('Blu', 'url_immagine_penna_blu.jpg', 0.99, 200, 2),
('Giallo', 'url_immagine_matita_gialla.jpg', 0.49, 150, 3),
('Bianco', 'url_immagine_gomma_bianca.jpg', 1.49, 300, 4),
('Trasparente', 'url_immagine_righello_trasparente.jpg', 0.79, 250, 5);

-- Popolamento della tabella promozione
INSERT INTO promozione (prodotto, prezzo_nuovo) VALUES 
(1, 1.99),
(3, 0.39);

-- Popolamento della tabella utente
INSERT INTO utente (email, password, nome, cognome) VALUES
('admin@example.com', 'admin', 'Admin', 'Admin'),
('michael@example.com', 'password123', 'Michael', 'Piccirilli'),
('giulia@example.com', 'securepass', 'Giulia', 'Di Flamminio'),
('gea@example.com', '123456', 'Gea', 'Viozzi'),
('emanuele@example.com', 'password000', 'Emanuele', 'Scardecchia');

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
('ciao.php');

INSERT INTO gruppo_con_servizio(id_gruppo, id_servizio) VALUES
(1, 1),
(2, 2);

-- Popolamento della tabella carrello
INSERT INTO carrello (id_variante, id_utente, quantita, is_regalo) VALUES 
(1, 1, 2, 0),
(2, 2, 3, 0),
(3, 2, 1, 1);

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
(2, 2),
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
(5, 'Penna scrive in modo fluido, la consiglio', 2, 2);

