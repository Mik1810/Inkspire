<?php

    session_start();

    
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";

                                           
    $body = new Template("ticket-admin");
    $sideBar = new Template("side-bar");

    $mysqli = DB::getInstance();

    $statement = $mysqli->prepare(
        "SELECT id, descrizione, utente, problema, stato
        FROM ticket 
        ");

$statement->execute();
$result = $statement->get_result();

if($result->num_rows > 0 ){
    for($i = 0; $i < $result->num_rows; $i++){
        $row = $result->fetch_assoc();

        $body->setContent("id", $row['id']);

        $statement_utente = $mysqli->prepare(
            "SELECT email FROM utente WHERE id = ? 
            ");
        $statement_utente->bind_param('i', $row['utente']);
        $statement_utente->execute();
        $result_utente = $statement_utente->get_result();
        if($result_utente->num_rows > 0){
            $row_utente = $result_utente->fetch_assoc();
            $body->setContent("utente", $row_utente['email']);
        }

        $statement_problema = $mysqli->prepare(
            "SELECT nome FROM problema WHERE id = ? 
            ");
        $statement_problema->bind_param('i', $row['problema']);
        $statement_problema->execute();
        $result_problema = $statement_problema->get_result();

        if($result_problema->num_rows > 0){
            $row_problema = $result_problema->fetch_assoc();
            $body->setContent("problema", $row_problema['nome']);
        }

        $body->setContent("stato", $row['stato']);
    }
}


$body->setContent("sideBar", $sideBar->get());
$body->close();

   // echo print_r($_SESSION);


?>