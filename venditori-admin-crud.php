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
        $stmt = $mysqli->prepare("UPDATE venditore SET nome = ?, email = ?, partita_iva = ?, telefono = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $_POST['nome'], $_POST['email'], $_POST['piva'], $_POST['telefono'], $_POST['id']);

        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;

        case 2:
            $stmt = $mysqli->prepare("DELETE FROM venditore WHERE id = ?");
            $stmt->bind_param("i", $_POST['id']);
    
            if ($stmt->execute()) {
                $response['success'] = true;
            } else {
                $response['success'] = false;
                $response['message'] = $stmt->error;
            }
            break;

            case 3:
                $stmt = $mysqli->prepare("INSERT INTO venditore (nome, email, partita_iva, telefono) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $_POST['nome'], $_POST['email'], $_POST['piva'], $_POST['telefono']);
        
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
