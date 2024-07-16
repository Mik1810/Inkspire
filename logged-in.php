<?php

session_start();

require "include/config.inc.php";
require "include/auth.inc.php";

// Questo controllo viene fatto da AJAX per verificare se un utente è loggato
if(isset($_POST['action']) && $_POST['action'] == "check") {
    echo json_encode(array("logged" => isset($_SESSION['user'])));
    exit;
}

// Salvo prima il carrello
$price = 0;
$statement = DB::getInstance()->prepare("SELECT * FROM carrello WHERE id_utente = ?");
$statement->bind_param('i', $_SESSION['user']['id']);
$statement->execute();
$result = $statement->get_result();
foreach ($result as $row) {
    $_SESSION['cart']['items'][$row['id_variante']] = array(
        'quantity' => $row['quantita'],
        'is_regalo' => $row['is_regalo']
    );
    $statement = DB::getInstance()->prepare("SELECT prezzo FROM variante WHERE id = ?");
    $statement->bind_param('i', $row['id_variante']);
    $statement->execute();
    $result = $statement->get_result();
    $row2 = $result->fetch_assoc();
    $price += $row2['prezzo'] * $row['quantita'];
}
$_SESSION['cart']['price'] = $price;

// Salvo ora la wishlist
$statement = DB::getInstance()->prepare("SELECT * FROM wishlist WHERE id_utente = ?");
$statement->bind_param('i', $_SESSION['user']['id']);
$statement->execute();
$result = $statement->get_result();
foreach ($result as $row) {
    $_SESSION['wishlist'][$row['id_variante']] = 1;
}

if(isset($_GET['referer'])) {
    Header("Location: ".$_GET['referer']);
} else {
    Header("Location: index.php");
}
