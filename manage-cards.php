<?php

    session_start();
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";
    require "include/utils.inc.php";   

    $body = new Template("manage-cards");
    $header = new Template("header");
    $footer = new Template("footer");
    
    // Mostra le carte dell'utente sottoforma di elenco con radio button per la selezione
    $statement = DB::getInstance()->prepare("SELECT metodo_di_pagamento.id AS id, numero_carta, scadenza FROM metodo_di_pagamento JOIN associato ON metodo_di_pagamento.id = associato.id_metodo_di_pagamento WHERE associato.id_utente = ?");
    $statement->bind_param("i", $_SESSION['user']['id']);
    $statement->execute();
    $result = $statement->get_result();
    $cards = array();
    while($row = $result->fetch_assoc()) {
        $cards[] = $row;
    }
    $cardsMarkup = '';
    foreach ($cards as $card) {
        $cardsMarkup .= '<li class="list-group-item">
                            <input type="radio" name="selectedCard" value="' . $card['id'] . '">
                            Carta: ' . htmlspecialchars($card['numero_carta']) . ' / Scadenza: ' . htmlspecialchars($card['scadenza']) . '
                        </li>';
    }   

    // Rimozione della carta selezionata dal db se viene cliccato il pulsante di rimozione
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['removeCard'])) {
        if(!isset($_POST['selectedCard'])) {
            // Messaggio d'errore se non viene selezionata nessuna carta
            $body->setContent("error_message", "Nessuna carta selezionata!");
            $body->setContent("visibility", "visible");
        }
        else {
            $body->setContent("error_message", "");
            $body->setContent("visibility", "hidden"); 
            $selectedCardId = $_POST['selectedCard'];
            $userId = $_SESSION['user']['id'];
            $deleteStatement = DB::getInstance()->prepare("DELETE FROM associato WHERE id_metodo_di_pagamento = ? AND id_utente = ?");
            $deleteStatement->bind_param("ii", $selectedCardId, $userId);
            $deleteStatement->execute(); 

            // Reindirizza a account.php
            header("Location: account.php");
            exit();
        }
    }

    $body->setContent("cards", $cardsMarkup);
    $body->setContent("header", $header->get());
    $body->setContent("footer", $footer->get());
    $body->close();

?>