<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/config.inc.php";
require "include/template2.inc.php";
require "include/db.inc.php";

$body = new Template("login");
$header = new Template("header");

// Messaggio di successo da reindirizzamento di register.php
if (isset($_GET['registered']) && $_GET['registered'] == 'true') {
    $body->setContent("success_message", "La registrazione è stata effettuata con successo! Usa le tue credenziali per accedere.");
    $body->setContent("visibility_success", "visible");
} else {
    $body->setContent("success_message", "");
    $body->setContent("visibility_success", "hidden");
}

if(isset($_GET['referer'])) {
    $body->setContent("referer", "referer=".$_GET['referer']);
}
if (isset($_GET['error'])) {
    $error_code = $_GET['error'];
    switch ($error_code) {
        case 1:
            $body->setContent("error_message", "Non hai accesso a questa pagina!");
            break;
        case 2:
            $body->setContent("error_message", "Tempo scaduto. Effettua nuovamente il login.");
            break;
        case 3:
            $body->setContent("error_message", "Credenziali errate!");
            break;
        default:
            $body->setContent("error_message", "Errore sconosciuto!");
            break;
    }
    $body->setContent("visibility", "visible");
} else {
    $body->setContent("error_message", "Nessun errore");
    $body->setContent("visibility", "hidden");
}

$body->setContent("header", $header->get());
$body->close();
