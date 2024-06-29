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

// Una persona per entrare qui deve essere per forza loggata, quindi prima di
// farlo entrare qui devo reindirizzarla al login nel caso in cui non sia loggata

if(isset($_POST['action'])) {

    echo "POST action";
}

$body = new Template("payment");

if(isset($_SESSION['user']['nome']) && isset($_SESSION['user']['cognome'])){
    $statement = DB::getInstance()->prepare("SELECT * FROM metodo_di_pagamento WHERE nome_titolare = ? AND cognome_titolare = ?");
    $statement->bind_param('ss', $_SESSION['user']['nome'], $_SESSION['user']['cognome']);
    $statement->execute();
    $result = $statement->get_result();

    $nome_titolare = "";
    $cognome_titolare = "";
    $numero_carta = "";
    $scadenza = "";
    $cvv = "";

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nome_titolare = $row['nome_titolare'];
        $cognome_titolare = $row['cognome_titolare'];
        $numero_carta = $row['numero_carta'];
        $scadenza = $row['scadenza'];
        $cvv = $row['CVV'];
        $date = DateTime::createFromFormat('Y-m-d', $scadenza);

        $scadenza = $date->format('m/y');

        $formattedString = chunk_split($numero_carta, 4, ' ');

        $numero_carta = trim($formattedString);

    }

    $body->setContent("data_di_scadenza", $scadenza);
    $body->setContent("cvv", $cvv);
    $body->setContent("numero_carta", $numero_carta);
    $body->setContent("nome_cognome", $nome_titolare." ".$cognome_titolare);

}



$body->close();
