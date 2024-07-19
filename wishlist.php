<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/template2.inc.php";
require "include/db.inc.php";


if (isset($_POST['variante_id'])) {
    /*
     * Array (
     *      [cart] => Array (
     *              [items] => Array (
     *                  [4] => Array (
     *                      [quantity] => 2
     *                      [is_regalo] => 0 )
     *                  [14] => Array (
     *                      [quantity] => 1
     *                      [is_regalo] => 0
     *                  )
     *              )
     *      [price] => 42.97
     *      )
     * )
     */

    $_SESSION['wishlist'][$_POST['variante_id']] = 1;
    echo json_encode(["code" => 200, "status" => "Elemento aggiunto alla wishlist correttamente.", "wishlist-quantity" => count($_SESSION['wishlist'])]);
    exit;
}

$body = new Template("wishlist");
$header = new Template("header");
$footer = new Template("footer");

if(isset($_SESSION['wishlist']) && count($_SESSION['wishlist']) > 0) {

    foreach ($_SESSION['wishlist'] as $key => $value) {
        $statement = DB::getInstance()->prepare("
            SELECT variante.id AS variante_id, variante.url_immagine, variante.colore, prodotto.nome 
            FROM variante 
            JOIN prodotto ON variante.prodotto = prodotto.id 
            WHERE variante.id = ?");
        $statement->bind_param('i', $key);
        $statement->execute();
        $result = $statement->get_result();
    
        $row = $result->fetch_assoc();
        $body->setContent("variante.image_url", $row['url_immagine']);
        $body->setContent("variante.id", $row['variante_id']);
        $body->setContent("variante.colore", $row['colore']);
        $body->setContent("prodotto.nome", $row['nome']);
    }
    $body->setContent("contents", "block");
    $body->setContent("no-contents", "none");
} else {
    $body->setContent("contents", "none");
    $body->setContent("no-contents", "flex");
}

$body->setContent("header", $header->get());
$body->setContent("footer", $footer->get());
$body->close();
