<?php
    session_start();
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";
    require "include/auth.inc.php";

    $body = new Template("add-card");
    $header = new Template("header");
    $footer = new Template("footer");

    // Verifica che tutti i campi siano stati compilati
    if (isset($_POST['name']) && isset($_POST['number']) && isset($_POST['date']) && isset($_POST['cvv'])) {
        $nomeCognome = $_POST['name'];

        // Il nome mi viene dato tutto insieme, quindi devo suddividerlo in nome e cognome
        $nomeCognomeArray = explode(" ", $nomeCognome);
        $nome = $nomeCognomeArray[0];
        $cognome = implode(" ", array_slice($nomeCognomeArray, 1));

        $numeroCarta = str_replace(' ', '', $_POST['number']);
        
        // Conversione della data di scadenza
        $dataScadenza = $_POST['date'];
        if (!empty($dataScadenza)) {
            $parts = explode('/', $dataScadenza);
            if (count($parts) === 2) {
                $dateTime = DateTime::createFromFormat('m/y', $dataScadenza);
                $dataFormattata = $dateTime ? $dateTime->format('Y-m-d') : '';
            } else {
                $dataFormattata = '';
            }
        } else {
            $dataFormattata = '';
        }

        $cvv = $_POST['cvv'];

        $idUtente = $_SESSION['user']['id'];

        // Controlla se la carta è già presente
        $statement = DB::getInstance()->prepare("SELECT id FROM metodo_di_pagamento WHERE numero_carta = ?");
        $statement->bind_param("s", $numeroCarta);
        $statement->execute();
        $result = $statement->get_result();
        
        if ($result->num_rows === 0) {
            // La carta non è presente, quindi viene inserita
            $statement = DB::getInstance()->prepare("INSERT INTO metodo_di_pagamento (nome_titolare, cognome_titolare, numero_carta, scadenza, CVV) VALUES (?, ?, ?, ?, ?)");
            $statement->bind_param("sssss", $nome, $cognome, $numeroCarta, $dataFormattata, $cvv);
            $statement->execute();
            $idCarta = $statement->insert_id; // Recupera l'ID della carta appena inserita
        } else {
            // La carta è già presente, recupera il suo ID
            $row = $result->fetch_assoc();
            $idCarta = $row['id'];
        }

        // Inserisce nella tabella associato
        $statement = DB::getInstance()->prepare("INSERT INTO associato (id_utente, id_metodo_di_pagamento) VALUES (?, ?)");
        $statement->bind_param("ii", $idUtente, $idCarta);
        $statement->execute();

        // Reindirizzamento
        header('Location: account.php');
    } else {
        // Gestire il caso in cui non tutti i campi sono compilati
    }

    $body->setContent("header", $header->get());
    $body->setContent("footer", $footer->get());
    $body->close();
?>