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
            $ordineId = $_GET['id']; 
            $statement = DB::getInstance()->prepare(
                "SELECT 
                    ordine.id AS id,
                    ordine.codice_ordine AS codice,
                    ordine.prezzo AS prezzo,
                    ordine.stato AS stato, 
                    ordine.spedizione AS spedizione,
                    indirizzo.nome AS nome, 
                    indirizzo.cognome AS cognome,
                    indirizzo.via AS via,
                    indirizzo.civico AS civico,
                    indirizzo.citta AS citta,
                    indirizzo.provincia AS provincia
                FROM 
                    ordine
                JOIN 
                    indirizzo ON indirizzo.id = ordine.id_indirizzo
                WHERE 
                    ordine.id = ?"
            );
    
            $statement->bind_param('i', $ordineId);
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
    
    
    

}

header('Content-Type: application/json');
echo json_encode($response);


?>



