<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/config.inc.php";
require "include/db.inc.php";
require "include/template2.inc.php";
require "include/config.inc.php";
require "include/utils.inc.php";

$body = new Template("shop");
$header = new Template("header");
$footer = new Template("footer");

$statement = DB::getInstance()->prepare(
            "SELECT variante.id as id_variante, variante.colore, variante.url_immagine, variante.prezzo, prodotto.nome, prodotto.id, promozione.prezzo_nuovo
            FROM variante 
            JOIN prodotto ON variante.prodotto = prodotto.id 
            LEFT JOIN promozione ON variante.prodotto = promozione.prodotto
            ORDER BY prodotto.nome, variante.colore
            LIMIT 8;
            ");
// Limit 2 for testing purposes, it must be 8
$statement->execute();
$result = $statement->get_result();
$products = array();

if($result->num_rows > 0)  {
    for($i = 0; $i < $result->num_rows; $i++) {
        $row = $result->fetch_assoc();
        $body->setContent("url_immagine", "inkspire-html/images/" . $row['url_immagine']);
        $body->setContent("prezzo", $row['prezzo']);
        $body->setContent("nome", $row['nome'] . ' - ' . $row['colore']);
        $body->setContent("id", $row['id_variante']);
        if($row['prezzo_nuovo'] != null) {
            $body->setContent("normal-view", "none");
            $body->setContent("promo-view", "flex");
            $body->setContent("prezzo-promo", $row['prezzo_nuovo']);
        }
        else {
            $body->setContent("normal-view", "block");
            $body->setContent("promo-view", "none");
        }
    }
}

replace_header_active($header, "shop");
$body->setContent("header", $header->get());
$body->setContent("footer", $footer->get());
$body->close();
