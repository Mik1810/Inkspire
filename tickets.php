<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/config.inc.php";
require "include/db.inc.php";
require "include/auth.inc.php";
require "include/utils.inc.php";
require "include/template2.inc.php";

// Risposta per la fetch di AJAX
if(isset($_POST['category'])) {
    $category = $_POST['category'];
    $id_utente = $_SESSION['user']['id'];

    switch($category) {
        case "Tutti":
            $statement = DB::getInstance()->prepare("SELECT * FROM ticket WHERE utente = ?");
            $statement->bind_param('i', $id_utente);
            break;

        case "Aperto":
            $statement = DB::getInstance()->prepare("SELECT * FROM ticket WHERE utente = ? AND stato = 'Aperto'");
            $statement->bind_param('i', $id_utente);
            break;

        case "Risolto":
            $statement = DB::getInstance()->prepare("SELECT * FROM ticket WHERE utente = ? AND stato = 'Risolto'");
            $statement->bind_param('i', $id_utente);
            break;
    }

    $statement->execute();
    $result = $statement->get_result();
    $tickets = array();
    foreach ($result as $row) {
        if ($row['risposta'] === null) {
            $row['risposta'] = " "; // In questo modo non verrà visualizzato "null"
        }
        $tickets[] = $row;
    }
    echo json_encode($tickets);
    
    exit;
}

?>