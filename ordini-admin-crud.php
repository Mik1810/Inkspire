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
                    indirizzo.provincia AS provincia,
                    utente.email AS email
                FROM 
                    ordine
                JOIN 
                    indirizzo ON indirizzo.id = ordine.id_indirizzo
                JOIN
                    utente ON utente.id = ordine.id_utente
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

            case 2:
                $ordineId = $_POST['id'];
                $newStatus = $_POST['stato'];
        
                $statement = DB::getInstance()->prepare(
                    "UPDATE ordine SET stato = ? WHERE id = ?"
                );
        
                $statement->bind_param('si', $newStatus, $ordineId);
                if ($statement->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Stato aggiornato con successo';
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Errore durante l\'aggiornamento dello stato';
                }
                break;

                case 3:
                    $ordineId = $_GET['id']; 
                    $statement = DB::getInstance()->prepare(
                        "SELECT 
                            variante.colore AS colore,
                            prodotto.codice AS codice,
                            compone.quantita AS quantita
                        FROM 
                            compone
                        JOIN 
                            variante ON variante.id = compone.variante
                        JOIN
                            prodotto ON prodotto.id = variante.prodotto
                        WHERE 
                            compone.ordine = ?"
                    );
            
                    $statement->bind_param('i', $ordineId);
                    $statement->execute();
                    $result = $statement->get_result();
            
                    $prodotti = [];
                    while ($row = $result->fetch_assoc()) {
                        $prodotti[] = $row;
                    }
                
                    if (count($prodotti) > 0) {
                        $response['success'] = true;
                        $response['data'] = $prodotti;
                    } else {
                        $response['success'] = false;
                        $response['message'] = 'Prodotti non trovati';
                    }
                    break;
        
    
    
    

}

header('Content-Type: application/json');
echo json_encode($response);


?>



