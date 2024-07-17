<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/config.inc.php";
require "include/template2.inc.php";
require "include/db.inc.php";

$body = new Template("login_admin");
$header = new Template("header");

// Risposta ad una chiamata AJAX per verificare se un admin è già loggato
if (isset($_POST['check'])) {
    if (isset($_SESSION['user'])) {
        session_destroy();
        echo json_encode(array("logged" => true));
    } else {
        echo json_encode(array("logged" => false));
    }
    exit;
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

