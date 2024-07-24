<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/config.inc.php";
require "include/db.inc.php";
require "include/template2.inc.php";

$mysqli = DB::getInstance();

$response = [];

if (!isset($_REQUEST['state'])) {
    $_REQUEST['state'] = 0;
}

switch ($_REQUEST['state']) {
    case 0:
        break;

        case 1:
            $id = $_GET['id']; 
            $statement = DB::getInstance()->prepare(
                "SELECT 
                    reso.id AS reso_id,
                    ordine.id AS id,
                    ordine.codice_ordine AS codice,
                    ordine.prezzo AS prezzo,
                    ordine.spedizione AS spedizione,
                    indirizzo.nome AS nome, 
                    indirizzo.cognome AS cognome,
                    utente.email AS email,
                    reso.stato AS stato
                FROM 
                    reso
                JOIN
                    ordine ON reso.ordine = ordine.id
                JOIN 
                    indirizzo ON indirizzo.id = ordine.id_indirizzo
                JOIN
                    utente ON utente.id = ordine.id_utente
                WHERE 
                    reso.id = ?"
            );
    
            $statement->bind_param('i', $id);
            $statement->execute();
            $result = $statement->get_result();
    
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $response['success'] = true;
                $response['data'] = $row; 
            } else {
                $response['success'] = false;
                $response['message'] = 'Ordine non trovato';
            }
            break;

            case 2:
                $id = $_POST['id'];
                $newStatus = $_POST['stato'];
        
                $statement = DB::getInstance()->prepare(
                    "UPDATE reso SET stato = ? WHERE id = ?"
                );
        
                $statement->bind_param('si', $newStatus, $id);
                if ($statement->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Stato aggiornato con successo';
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Errore durante l\'aggiornamento dello stato';
                }
                break;   
    

}

header('Content-Type: application/json');
echo json_encode($response);


?>



