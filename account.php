<?php

    session_start();

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";
    require "include/auth.inc.php";
    
    $body = new Template("account");
    $header = new Template("header");
    $footer = new Template("footer");

    // Seleziona tutte le carte associate all'utente loggato
    $statement = DB::getInstance()->prepare("SELECT numero_carta, scadenza FROM metodo_di_pagamento JOIN associato ON metodo_di_pagamento.id = associato.id_metodo_di_pagamento WHERE associato.id_utente = ?");
    $statement->bind_param('i', $_SESSION['user']['id']);
    $statement->execute();
    $result = $statement->get_result();
    $cards = array();

    while($row = $result->fetch_assoc()) {
        $cards[] = $row;
    }

    // Passa i dati al template
    $cardsMarkup = '';
    foreach ($cards as $card) {
        $cardsMarkup .= '<li class="list-group-item">Carta: ' . htmlspecialchars($card['numero_carta']) . ' / Scadenza: ' . htmlspecialchars($card['scadenza']) . '</li>';
    }

    // Seleziona tutti gli indirizzi associati all'utente loggato
    $statement = DB::getInstance()->prepare("SELECT via, civico, citta, provincia FROM indirizzo JOIN domicilio ON indirizzo.id = domicilio.indirizzo WHERE domicilio.utente = ?");
    $statement->bind_param('i', $_SESSION['user']['id']);
    $statement->execute();
    $result = $statement->get_result();

    $addresses = array();
    while($row = $result->fetch_assoc()) {
        $addresses[] = $row;
    }

    // Passa i dati al template
    $addressesMarkup = '';
    foreach ($addresses as $address) {
        $addressesMarkup .= '<li class="list-group-item">' . htmlspecialchars($address['via']) . ' ' . htmlspecialchars($address['civico']) . ', ' . htmlspecialchars($address['citta']) . ' ' . htmlspecialchars($address['provincia']) . '</li>';
    }

    // Seleziona tutti gli ordini attivi dell'utente loggato
    $statement = DB::getInstance()->prepare("SELECT id, codice_ordine, data_emissione, stato, prezzo FROM ordine WHERE id_utente = ?");
    $statement->bind_param('i', $_SESSION['user']['id']);
    $statement->execute();
    $result = $statement->get_result();

    while($row = $result->fetch_assoc()) {
        $body->setContent("ordine.id", $row['id']);
        $body->setContent("ordine.codice_ordine", $row['codice_ordine']);
        try {
            $date = new DateTime($row['data_emissione']);
            $body->setContent("ordine.data", $date->format('d/m/Y'));
        } catch (Exception $e) {
            $body->setContent("ordine.data", "Data non disponibile");
        }
        $stato = $row['stato'];
        $body->setContent("ordine.stato", $stato);
        switch ($stato) {
            case "In elaborazione":
                $body->setContent("ordine.badge", "badge-primary");
                break;
            case "In consegna":
                $body->setContent("ordine.badge", "badge-warning");
                break;
            case "Consegnato":
                $body->setContent("ordine.badge", "badge-success");
                break;
        }
        $body->setContent("ordine.prezzo", $row['prezzo']);
    }


    $body->setContent("cards", $cardsMarkup);
    $body->setContent("addresses", $addressesMarkup);

    $body->setContent("header", $header->get());
    $body->setContent("footer", $footer->get());
    $body->close();
?>