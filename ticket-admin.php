<?php

session_start();

require "include/config.inc.php";
require "include/db.inc.php";
require "include/template2.inc.php";
                                       
$body = new Template("ticket-admin");
$sideBar = new Template("side-bar");
$mysqli = DB::getInstance();
$statement = $mysqli->prepare(
    "SELECT id, codice, data, descrizione, utente, problema, stato, risposta
    FROM ticket 
    ORDER BY data DESC
    ");

$statement->execute();
$result = $statement->get_result();

if($result->num_rows > 0 ) {
    for($i = 0; $i < $result->num_rows; $i++) {
        $row = $result->fetch_assoc();

        $body->setContent("id", $row['id']);
        $body->setContent("codice", $row['codice']);
        $body->setContent("data", $row['data']);
        $body->setContent("stato", $row['stato']);
    }    
}

// Genera dinamicamente la select per l'eliminazione dei problemi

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

$body->setContent("opzioni_problema", $options);
$body->setContent("sideBar", $sideBar->get());
$body->close();

   // echo print_r($_SESSION);


?>