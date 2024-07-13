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

    // update carosello no img    
    case 1:
        $stmt = $mysqli->prepare("UPDATE carosello SET testo_grande = ?, testo_piccolo = ? WHERE id = ?");
        $stmt->bind_param("ssi", $_POST['testo1'], $_POST['testo2'], $_POST['id']);

        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;
    
    //update carosello img
    case 2:
        $immagine = $_POST['url_immagine'];
        $stmt = $mysqli->prepare("UPDATE carosello SET url_immagine = ? WHERE id = ?");
        $stmt->bind_param("si", $immagine, $_POST['id']);
            
            if ($stmt->execute()) {
                $response['success'] = true;
                $response['fileName'] = $immagine;
            } else {
                $response['success'] = false;
                $response['message'] = $stmt->error;
                }
            

            break;

        //update testimonial
        case 3:
            $stmt = $mysqli->prepare("UPDATE testimonial SET nome = ?, descrizione = ?, testo = ? WHERE id = ?");
            $stmt->bind_param("sssi", $_POST['nome'], $_POST['descrizione'], $_POST['testo'], $_POST['id']);
        
            if ($stmt->execute()) {
                $response['success'] = true;
            } else {
                $response['success'] = false;
                $response['message'] = $stmt->error;
            }
        break;

        case 4:
            $stmt = $mysqli->prepare("DELETE FROM testimonial WHERE id = ?");
            $stmt->bind_param("i", $_POST['id']);
        
            if ($stmt->execute()) {
                $response['success'] = true;
            } else {
                $response['success'] = false;
                $response['message'] = $stmt->error;
            }
        break;

        case 5:
            $stmt = $mysqli->prepare("INSERT INTO testimonial (nome, descrizione, testo) VALUES (?,?,?)");
            $stmt->bind_param("sss", $_POST['nome'], $_POST['descrizione'], $_POST['testo']);
        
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



