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

function get_all_products(int $limit) {
    $statement = DB::getInstance()->prepare(
        "SELECT variante.id as id_variante, variante.colore, variante.url_immagine, variante.prezzo, prodotto.nome, prodotto.id, promozione.prezzo_nuovo
            FROM variante 
            JOIN prodotto ON variante.prodotto = prodotto.id 
            LEFT JOIN promozione ON variante.prodotto = promozione.prodotto
            ORDER BY prodotto.nome, variante.colore
            LIMIT ?, 8;
            ");
    $statement->bind_param("i", $limit);
    $statement->execute();
    $result = $statement->get_result();
    $products = array();
    foreach ($result as $row) $products[] = $row;
    echo json_encode($products);
}


function get_promozioni(int $limit)
{
    $statement = DB::getInstance()->prepare(
        "SELECT variante.id as id_variante, variante.colore, variante.url_immagine, variante.prezzo, prodotto.nome, prodotto.id, promozione.prezzo_nuovo
            FROM variante 
            JOIN prodotto ON variante.prodotto = prodotto.id 
            JOIN promozione ON variante.prodotto = promozione.prodotto
            ORDER BY prodotto.nome, variante.colore
            LIMIT ?, 8;
            ");

    $statement->bind_param("i", $limit);
    $statement->execute();
    $result = $statement->get_result();
    $products = array();
    foreach ($result as $row) $products[] = $row;
    echo json_encode($products);
}

function get_all_categories() {
    $statement = DB::getInstance()->prepare("SELECT nome FROM categoria;");
    $statement->execute();
    $result = $statement->get_result();
    $categories = array();
    foreach ($result as $row) {
        $categories[] = $row['nome'];
    }
    return $categories;
}

function get_products_by_category($category, $limit) {
    $statement = DB::getInstance()->prepare(
        "SELECT variante.id as id_variante, variante.colore, variante.url_immagine, variante.prezzo, prodotto.nome, prodotto.id, promozione.prezzo_nuovo
            FROM variante 
            JOIN prodotto ON variante.prodotto = prodotto.id 
            LEFT JOIN promozione ON variante.prodotto = promozione.prodotto
            WHERE prodotto.categoria = ?
            LIMIT ?, 8;
            ");

    $statement->bind_param("si", $category, $limit);
    $statement->execute();
    $result = $statement->get_result();
    $products = array();
    foreach ($result as $row) $products[] = $row;
    echo json_encode($products);
}

$body = new Template("shop");
$header = new Template("header");
$footer = new Template("footer");

// Il codice seguente serve a gestire le richieste AJAX per caricare i prodotti
// {"category":"Tutti","page":"0"}
if(isset($_POST['category']) && isset($_POST['page']) && is_numeric($_POST['page'])) {

    $limit = 8*intval($_POST['page']);
    $categories = get_all_categories();

    if($_POST['category'] == "Promozioni") {

        get_promozioni($limit);

    } else if(in_array($_POST['category'], $categories)) {
        // Qui se sto filtrando in base ad una determinata categoria
        get_products_by_category($_POST['category'], $limit);

    } else {

        get_all_products($limit);
    }
} else {

    /* Questa parte di codice serve a caricare la pagna la prima volta, la categoria di default
        e tutti, quindi eseguo la query per caricare tutti i prodott, comprese le promozioni e
        le mostro nella pagina
    */

    $statement = DB::getInstance()->prepare(
        "SELECT variante.id as id_variante, variante.colore, variante.url_immagine, variante.prezzo, prodotto.nome, prodotto.id, promozione.prezzo_nuovo
            FROM variante 
            JOIN prodotto ON variante.prodotto = prodotto.id 
            LEFT JOIN promozione ON variante.prodotto = promozione.prodotto
            ORDER BY prodotto.nome, variante.colore
            LIMIT 8;
            ");

    $statement->execute();
    $result = $statement->get_result();
    $products = array();

    if ($result->num_rows > 0) {
        for ($i = 0; $i < $result->num_rows; $i++) {
            $row = $result->fetch_assoc();
            $body->setContent("url_immagine", "inkspire-html/images/" . $row['url_immagine']);
            $body->setContent("prezzo", $row['prezzo']);
            $body->setContent("nome", $row['nome'] . ' - ' . $row['colore']);
            $body->setContent("id", $row['id_variante']);
            if ($row['prezzo_nuovo'] != null) {
                $body->setContent("normal-view", "none");
                $body->setContent("promo-view", "flex");
                $body->setContent("prezzo-promo", $row['prezzo_nuovo']);
            } else {
                $body->setContent("normal-view", "block");
                $body->setContent("promo-view", "none");
            }
        }
    }


    // Popolo al select delle categorie
    foreach (get_all_categories() as $name) {
        $body->setContent("categoria", $name);
    }

    replace_header_active($header, "shop");

    $body->setContent("header", $header->get());
    $body->setContent("footer", $footer->get());
    $body->close();
}


