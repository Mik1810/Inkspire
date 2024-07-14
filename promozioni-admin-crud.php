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
        $stmt = $mysqli->prepare("UPDATE promozione SET prezzo_nuovo = ? WHERE id = ?");
        $stmt->bind_param("di", $_POST['prezzo_nuovo'], $_POST['id']);

        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;

        case 2:
            $stmt = $mysqli->prepare("DELETE FROM promozione WHERE id = ?");
            $stmt->bind_param("i", $_POST['id']);
    
            if ($stmt->execute()) {
                $response['success'] = true;
            } else {
                $response['success'] = false;
                $response['message'] = $stmt->error;
            }
            break;

        case 3:
            $search = '%' . $_GET['search'] . '%';
        $stmt = $mysqli->prepare("SELECT id, codice, nome FROM prodotto WHERE codice LIKE ? OR nome LIKE ?");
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

        case 4:
        $stmt = $mysqli->prepare("SELECT id, url_immagine, colore, prezzo FROM variante WHERE prodotto = ? AND id NOT IN (SELECT prodotto FROM promozione)");
        $stmt->bind_param("i", $_GET['id']);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $varianti = $result->fetch_all(MYSQLI_ASSOC);
            $response['success'] = true;
            $response['varianti'] = $varianti;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;

        case 5:
            $stmt = $mysqli->prepare("INSERT INTO promozione (prodotto, prezzo_nuovo) VALUES (?, ?)");
            $stmt->bind_param("id", $_POST['prodotto'], $_POST['nuovoPrezzo']);
    
            if ($stmt->execute()) {
                $response['success'] = true;
            } else {
                $response['success'] = false;
                $response['message'] = $stmt->error;
            }
            break;
    
        

}

header('Content-Type: application/json');
echo json_encode($response);

?>
