<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/config.inc.php";
require "include/db.inc.php";
require "include/template2.inc.php";

$mysqli = DB::getInstance();

header('Content-Type: application/json');

$response = [];

if (!isset($_REQUEST['state'])) {
    $_REQUEST['state'] = 0;
}

switch ($_REQUEST['state']) {
    case 0:
        break;

    // CREATE (manca immagine)
    case 1:
        $stmt = $mysqli->prepare("INSERT INTO variante (colore, url_immagine, prezzo, disponibilita, prodotto) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('ssdii', $_POST['colore'], $_POST['url_immagine'], $_POST['prezzo'], $_POST['disponibilita'], $_POST['prodottoId']);
        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;
    
    //UPDATE SENZA IMMAGINE
    case 2:
        $stmt = $mysqli->prepare("UPDATE variante SET colore = ?, prezzo = ?, disponibilita = ? WHERE id = ?");
        $stmt->bind_param("sdii", $_POST['colore'], $_POST['prezzo'], $_POST['disponibilita'], $_POST['id']);

        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;

        // DELETE
        case 3:
            $stmt = $mysqli->prepare("DELETE FROM variante WHERE id = ?");
            $stmt->bind_param('i',  $_POST['id']);
            if ($stmt->execute()) {
                $response['success'] = true;
            } else {
                $response['success'] = false;
                $response['message'] = $stmt->error;
            }
            break;

        //UPDATE IMMAGINE
        case 4:
            $immagine = $_POST['url_immagine'];
            $stmt = $mysqli->prepare("UPDATE variante SET url_immagine = ? WHERE id = ?");
            $stmt->bind_param("si", $immagine, $_POST['id']);
            
            if ($stmt->execute()) {
                $response['success'] = true;
                $response['fileName'] = $immagine;
            } else {
                $response['success'] = false;
                $response['message'] = $stmt->error;
                }
            

            break;
            
}

header('Content-Type: application/json');
echo json_encode($response);


?>



