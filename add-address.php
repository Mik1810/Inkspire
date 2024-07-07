<?php
    session_start();
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";
    require "include/auth.inc.php";
    
    $body = new Template("add-address");
    $header = new Template("header");
    $footer = new Template("footer");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nome = $_POST['nome'] ?? '';
        $cognome = $_POST['cognome'] ?? '';
        $via = $_POST['via'] ?? '';
        $civico = $_POST['civico'] ?? '';
        $citta = $_POST['citta'] ?? '';
        $provincia = $_POST['provincia'] ?? '';

        // Controlla che tutti i campi siano stati compilati
        if (empty($nome) || empty($cognome) || empty($via) || empty($civico) || empty($citta) || empty($provincia)) {
            // Impostazione del messaggio di errore nel template
            $body->setContent("visibility", "visible");
            $body->setContent("error_message", "Compilare tutti i campi!");
        } else {
            $body->setContent("error_message", "");
            $body->setContent("visibility", "hidden");
            $statement = DB::getInstance()->prepare("SELECT id FROM indirizzo WHERE nome = ? AND cognome = ? AND via = ? AND civico = ? AND citta = ? AND provincia = ?");
            $statement->bind_param("ssssss", $nome, $cognome, $via, $civico, $citta, $provincia);
            $statement->execute();
            $result = $statement->get_result();

            if ($result->num_rows == 0) {
                // L'indirizzo non esiste nella tabella indirizzo, quindi lo inseriamo
                $statement = DB::getInstance()->prepare("INSERT INTO indirizzo (nome, cognome, via, civico, citta, provincia) VALUES (?, ?, ?, ?, ?, ?)");
                $statement->bind_param("ssssss", $nome, $cognome, $via, $civico, $citta, $provincia);
                $statement->execute();
                // Salvo l'ID dell'indirizzo appena inserito
                $indirizzo_id = $statement->insert_id;
            } else {
                // L'indirizzo esiste già nella tabella, quindi ne prendiamo l'ID
                $row = $result->fetch_assoc();
                $indirizzo_id = $row['id'];
            }

            // Salvo l'ID dell'utente loggato
            $utente_id = $_SESSION['user']['id'];

            // Inserimento nella tabella domicilio
            $statement = DB::getInstance()->prepare("INSERT INTO domicilio (utente, indirizzo) VALUES (?, ?)");
            $statement->bind_param("ii", $utente_id, $indirizzo_id);
            $statement->execute();

            // Reindirizzamento
            header("Location: account.php");
        }
    }

    $body->setContent("header", $header->get());
    $body->setContent("footer", $footer->get());
    $body->close();
?>