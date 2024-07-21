<?php
    session_start();
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";
    require "include/utils.inc.php";

    $body = new Template("support");
    $header = new Template("header");
    $footer = new Template("footer");

    if(!isset($_SESSION['user'])) {
        header("Location: login.php?referer=support.php");
        exit;
    }

    // Titolo del menu a tendina, non selezionabile
    $options = "<option value='0' disabled selected>Seleziona un problema</option>";

    // Opzioni della tendina
    $statement = DB::getInstance()->prepare('SELECT id, nome FROM problema ORDER BY id');
    $statement->execute();
    $result = $statement->get_result();
    while($row = $result->fetch_assoc()) {
        $options .= "<option value='{$row['id']}'>{$row['nome']}</option>";
    }
    
    // Mi serve per fare il controllo dopo
    $problema = $_POST['problema'] ?? 0;


    // Una volta cliccato il pulsante di invio...
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (empty($_POST['message'])) { // Controlla se il messaggio è vuoto
            $body->setContent("visibility", "visible");
            $body->setContent("error_message", "Per favore, inserisci un messaggio");
            $body->setContent("visibility_success", "hidden");
            $body->setContent("success_message", "");
        } elseif ($problema == '0') { // Controlla se non è stato selezionato nessun tipo di problema dal menu a tendina
                $body->setContent("visibility", "visible");
                $body->setContent("error_message", "Per favore, seleziona un problema");
                $body->setContent("visibility_success", "hidden");
                $body->setContent("success_message", "");
        } else { // Tutto okay
            $body->setContent("visibility", "hidden");
            $body->setContent("error_message", "");

            $codice = rand(100000, 999999);
            $data = date('Y-m-d');
            $descrizione = $_POST['message'];
            $stato  = "Aperto";
            $utente = $_SESSION['user']['id'];
            // La variabile per il problema è già stata inizializzata

            // Inserisce il ticket nel database
            $statement = DB::getInstance()->prepare('INSERT INTO ticket (codice, data, descrizione, stato, utente, problema) VALUES (?, ?, ?, ?, ?, ?)');
            $statement->bind_param('isssii', $codice, $data, $descrizione, $stato, $utente, $problema);
            if($statement->execute()) {
                $body->setContent("visibility_success", "visible");
                $body->setContent("success_message", "Ticket inviato con successo!");
            } else {
                $body->setContent("visibility", "visible");
                $body->setContent("error_message", "Errore nell'invio del ticket, per favore riprovare");
            }
        }
    }

    replace_header_active($header, "support");

    $body->setContent("header", $header->get());
    $body->setContent("footer", $footer->get());
    $body->setContent("opzioni_problema", $options);
    $body->close();
?>