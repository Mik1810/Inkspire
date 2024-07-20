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