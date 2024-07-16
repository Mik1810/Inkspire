<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/config.inc.php";
require "include/db.inc.php";
require "include/auth.inc.php";

if(isset($_POST['type'])) {
    if($_POST['type'] == 'fetch') {
        $statement = DB::getInstance()->prepare("
        SELECT m.id, m.numero_carta, m.scadenza, CONCAT(m.cognome_titolare, ' ', m.nome_titolare) as titolare
        FROM metodo_di_pagamento m 
        JOIN associato a ON m.id = a.id_metodo_di_pagamento
        JOIN utente u ON a.id_utente = u.id
        WHERE u.id = ?");
        $statement->bind_param('i', $_SESSION['user']['id']);
        $statement->execute();
        $result = $statement->get_result();

        $payment_methods = array();
        while ($row = $result->fetch_assoc()) {
            $payment_methods[] = $row;
        }
        echo json_encode($payment_methods);
    } else if($_POST['type'] == 'modify') {

        // Devo modificare la via
        $id = $_POST['id'];
        $numero_carta = str_replace(' ', '', $_POST['numero_carta']);
        $CVV = $_POST['CVV'];
        list($month, $year) = explode('/', $_POST['scadenza']);
        $year = ($year > 68) ? '19' . $year : '20' . $year;
        $scadenza = $year . '-' . $month . '-01';
        $nome_titolare = $_POST['nome_titolare'];
        $cognome_titolare = $_POST['cognome_titolare'];

        $statement = DB::getInstance()->prepare("UPDATE metodo_di_pagamento SET numero_carta = ?, CVV = ?, scadenza = ?, nome_titolare = ?, cognome_titolare = ? WHERE id = ?");
        $statement->bind_param('sssssi', $numero_carta, $CVV, $scadenza, $nome_titolare, $cognome_titolare, $id);
        $statement->execute();

        echo json_encode(["code" => 200, "message" => "Metodo di pagamento modificato con successo!"]);
    } else if($_POST['type'] == 'insert') {
        /*
            numero_carta: numero_carta,
            CVV: CVV,
            scadenza: scadenza,
            nome_titolare: nome_titolare,
            cognome_titolare: cognome_titolare
         */

        // Prendo le informazioni da inserire
        $numero_carta = str_replace(' ', '', $_POST['numero_carta']);
        $CVV = $_POST['CVV'];
        list($month, $year) = explode('/', $_POST['scadenza']);
        $year = ($year > 68) ? '19' . $year : '20' . $year;
        $scadenza = $year . '-' . $month . '-01';
        $nome_titolare = $_POST['nome_titolare'];
        $cognome_titolare = $_POST['cognome_titolare'];
        echo "scadenza".$scadenza;

        $statement = DB::getInstance()->prepare("INSERT INTO metodo_di_pagamento(numero_carta, CVV, scadenza, nome_titolare, cognome_titolare) VALUES (?, ?, ?, ?, ?)");
        $statement->bind_param('sssss', $numero_carta, $CVV, $scadenza, $nome_titolare, $cognome_titolare);
        $statement->execute();

        // Prendo l'id della riga appena inserita
        $inserted_id = $statement->insert_id;
        $statement = DB::getInstance()->prepare("INSERT INTO associato(id_utente, id_metodo_di_pagamento) VALUES (?, ?)");
        $statement->bind_param('ii', $_SESSION['user']['id'], $inserted_id);
        $statement->execute();

        echo json_encode(["code" => 200, "message" => "Metodo di pagamento inserito con successo!"]);

    } else if($_POST['type'] == 'delete') {
        $id = $_POST['id'];
        $statement = DB::getInstance()->prepare("DELETE FROM metodo_di_pagamento WHERE id = ?");
        $statement->bind_param('i', $id);
        $statement->execute();

        echo json_encode(["code" => 200, "message" => "Metodo di pagamento rimosso con successo!"]);
    }
    exit;
}