<?php

    session_start();
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";
    require "include/utils.inc.php";   

    $body = new Template("manage-address");
    $header = new Template("header");
    $footer = new Template("footer");
    
    // Mostra gli indirizzi dell'utente sottoforma di elenco con radio button per la selezione
    $statement = DB::getInstance()->prepare("SELECT indirizzo.via, indirizzo.civico, indirizzo.citta, indirizzo.provincia, domicilio.id AS id FROM indirizzo JOIN domicilio ON indirizzo.id = domicilio.indirizzo WHERE domicilio.utente = ?");
    $statement->bind_param('i', $_SESSION['user']['id']);
    $statement->execute();
    $result = $statement->get_result();

    $addresses = array();
    while($row = $result->fetch_assoc()) {
        $addresses[] = $row;
    }

    $addressesMarkup = '';
    foreach ($addresses as $address) {
        $addressesMarkup .= '<li class="list-group-item">
                            <input type="radio" name="selectedAddress" value="' . $address['id'] . '">
                            ' . htmlspecialchars($address['via']) . ' ' . htmlspecialchars($address['civico']) . ', ' . htmlspecialchars($address['citta']) . ' ' . htmlspecialchars($address['provincia']) . '
                        </li>';
    }
    // Rimozione dell'indirizzo selezionato dal db se viene cliccato il pulsante di rimozione
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['removeAddress'])) {
        if(!isset($_POST['selectedAddress'])) {
            // Messaggio d'errore se non viene selezionato nessun indirizzo
            $body->setContent("error_message", "Nessun indirizzo selezionato!");
            $body->setContent("visibility", "visible");
        }
        else {
            $body->setContent("error_message", "");
            $body->setContent("visibility", "hidden"); 
            $selectedAddressId = $_POST['selectedAddress'];
            $userId = $_SESSION['user']['id'];
            $deleteStatement = DB::getInstance()->prepare("DELETE FROM domicilio WHERE indirizzo = ? AND utente = ?");
            $deleteStatement->bind_param("ii", $selectedAddressId, $userId);
            $deleteStatement->execute(); 

            // Reindirizza a account.php
            header("Location: account.php");
            exit();
        }
    }

    $body->setContent("addresses", $addressesMarkup);
    $body->setContent("header", $header->get());
    $body->setContent("footer", $footer->get());
    $body->close();

?>