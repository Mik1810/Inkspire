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

    // Seleziona tutti gli ordini attivi dell'utente loggato
    $statement = DB::getInstance()->prepare("SELECT id, codice_ordine, data_emissione, stato, prezzo FROM ordine WHERE id_utente = ?");
    $statement->bind_param('i', $_SESSION['user']['id']);
    $statement->execute();
    $result = $statement->get_result();

    $body->setContent("ordini.count", $result->num_rows);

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

    $body->setContent("header", $header->get());
    $body->setContent("footer", $footer->get());
    $body->close();
?>