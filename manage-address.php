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
        SELECT indirizzo.via, indirizzo.civico, indirizzo.citta, indirizzo.provincia, indirizzo.id
        FROM indirizzo 
        JOIN domicilio ON indirizzo.id = domicilio.indirizzo 
        WHERE domicilio.utente = ?");
        $statement->bind_param('i', $_SESSION['user']['id']);
        $statement->execute();
        $result = $statement->get_result();

        $addresses = array();
        while ($row = $result->fetch_assoc()) {
            $addresses[] = $row;
        }
        echo json_encode($addresses);
    } else if($_POST['type'] == 'insert') {

        // Devo modificare la via
        $id = $_POST['id'];
        $via = $_POST['via'];
        $civico = $_POST['civico'];
        $citta = $_POST['citta'];
        $provincia = $_POST['provincia'];

        $statement = DB::getInstance()->prepare("UPDATE indirizzo SET via = ?, civico = ?, citta = ?, provincia = ? WHERE id = ?");
        $statement->bind_param('sissi', $via, $civico, $citta, $provincia, $id);
        $statement->execute();

        echo json_encode(["code" => 200, "message" => "Indirizzo modificato con successo!"]);
    } else if($_POST['type'] == 'delete') {
        $id = $_POST['id'];
        $statement = DB::getInstance()->prepare("DELETE FROM indirizzo WHERE id = ?");
        $statement->bind_param('i', $id);
        $statement->execute();

        echo json_encode(["code" => 200, "message" => "Indirizzo rimosso con successo!"]);
    }
    exit;
}