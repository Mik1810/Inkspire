<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require "include/config.inc.php";
require "include/db.inc.php";
require "include/template2.inc.php";

//Cose da fare per il futuro: icona del numero sul simbolo del carrello

// 5. Gestire il checkout
$body = new Template("cart");
$header = new Template("header");

if(isset($_SESSION['cart']['items'])) {
    $numero_articoli = 0;
    $prezzo_articoli = 0;

    foreach($_SESSION['cart']['items'] as $id => $item) {
        $numero_articoli++;
        $statement = DB::getInstance()->prepare(
            "SELECT 
                variante.id AS id,
                prodotto.nome AS nome, 
                variante.url_immagine AS url_immagine,
                variante.disponibilita AS disponibilita, 
                variante.prezzo AS prezzo,
                variante.colore AS colore,
                prodotto.descrizione AS descrizione,
                prodotto.categoria as categoria,
                venditore.nome AS nome_venditore,
                venditore.email AS email_venditore,
                venditore.telefono AS telefono_venditore,
                variante.colore as colore
            FROM 
                prodotto
            JOIN 
                variante ON prodotto.id = variante.prodotto
            JOIN 
                venditore ON prodotto.id_venditore = venditore.id
            WHERE 
                variante.id = ?
            AND 
                variante.disponibilita - ? > 0
            ");

        $statement->bind_param('ii', $id, $item['quantity']);
        $statement->execute();
        $result = $statement->get_result();

        if($result->num_rows > 0)  {
            foreach ($result as $row) {
                $body->setContent("nome", $row['nome']);
                $body->setContent("url_immagine", $row['url_immagine']);
                $body->setContent("colore", $row['colore']);
                $body->setContent('quantita', $item['quantity']);
                $body->setContent("prezzo", $row['prezzo']);
                $body->setContent("id", $row['id']);
                $body->setContent("categoria", $row['categoria']);
                $prezzo_articoli += $row['prezzo'] * $item['quantity'];
            }
        }
    }

    $body->setContent("numero_articoli", $numero_articoli);
    $body->setContent("prezzo_articoli", $prezzo_articoli);

    // Di base è selezionata la spedizione standard da 2 €, per ulteriori aggiornamenti
    // ci pensa javascript
    $body->setContent("totale", $prezzo_articoli+2);
}
if(isset($_SESSION['user'])) {

    $body->setContent("id_utente", $_SESSION['user']['id']);

    $id_utente = intval($_SESSION['user']['id']);
    $statement = DB::getInstance()->prepare(
        "SELECT i.* FROM utente u
               JOIN domicilio d ON u.id = d.utente
               JOIN indirizzo i ON d.indirizzo = i.id
               WHERE d.utente = ?");
    $statement->bind_param('i', $id_utente);
    $statement->execute();
    $result = $statement->get_result();

    if($result->num_rows > 0)  {
        foreach ($result as $row) {
            $body->setContent("id_indirizzo", $row['id']);
            $body->setContent("indirizzo", $row['via'].", ".$row['civico'].", ".$row['provincia']);
        }
    } else {
        $body->setContent("id_indirizzo", 0);
        $body->setContent("indirizzo", "Non hai un indirizzo di consegna");
    }
} else {
    $body->setContent("id_indirizzo", 0);
    $body->setContent("indirizzo", "Non hai un indirizzo di consegna");
}
$body->setContent("header", $header->get());
$body->close();
