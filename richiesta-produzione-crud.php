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
        $statement = $mysqli->prepare(
            "SELECT richiesta_produzione.data_emissione, richiesta_produzione.gravita
            FROM richiesta_produzione
            WHERE richiesta_produzione.id = ?
            ");

        $statement->bind_param('i', $id);
        $statement->execute();
        $result = $statement->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $response['success'] = true;
            $response['data'] = $row; 
        } else {
            $response['success'] = false;
            $response['message'] = 'Richiesta non trovata';
        }
        break;

        case 2:
        $stmt = $mysqli->prepare("INSERT INTO richiesta_produzione(id_amministratore, data_emissione, gravita) VALUES (1, ?, ?);
                                ");
        $stmt->bind_param(+'ss', $_POST['data'], $_POST['gravita']);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Inviato con successo';
        } else {
            $response['success'] = false;
            $response['message'] = 'Errore durante l\'invio';
        }
        break;

        case 3:
        $id = $_GET['id'];
        $statement = $mysqli->prepare(
            "SELECT prodotto.nome, variante.colore, variante.url_immagine, include.quantita
            FROM richiesta_produzione
            JOIN include ON include.richiesta = richiesta_produzione.id
            JOIN variante on variante.id = include.variante
            JOIN prodotto ON prodotto.id = variante.prodotto
            WHERE richiesta_produzione.id = ?
            ");

        $statement->bind_param('i', $id);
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
        
            case 4:
                $search = '%' . $_GET['search'] . '%';
                $stmt = $mysqli->prepare("SELECT prodotto.id AS prod, codice, nome, variante.id AS var, url_immagine, colore FROM prodotto 
                JOIN variante ON prodotto.id = variante.prodotto
                WHERE codice LIKE ? OR nome LIKE ?");
                $stmt->bind_param("ss", $search, $search);

                if ($stmt->execute()) {
                    $result = $stmt->get_result();
                    $products = $result->fetch_all(MYSQLI_ASSOC);
                    $response['success'] = true;
                    $response['products'] = $products;
                } else {
                    $response['success'] = false;
                    $response['message'] = $stmt->error;
                }
            break;

            case 5:
                $stmt = $mysqli->prepare("INSERT INTO include(richiesta, variante, quantita) VALUES (?, ?, ?);
                                        ");
                $stmt->bind_param("iii", $_POST['id'], $_POST['variante'], $_POST['quantita']);
        
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Inviato con successo';
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Errore durante l\'invio';
                }
                break;
        

}

header('Content-Type: application/json');
echo json_encode($response);

?>
