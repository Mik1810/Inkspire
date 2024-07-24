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
        $venditore_id = $_POST['venditore_id'];
        $stmt = $mysqli->prepare("UPDATE prodotto SET nome = ?, categoria = ?, id_venditore = ? WHERE id = ?");
        $stmt->bind_param("ssii", $_POST['nome'], $_POST['categoria'], $venditore_id, $_POST['id']);

        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;
    
    case 2:
        $stmt = $mysqli->prepare("INSERT INTO prodotto (nome, categoria, id_venditore) VALUES (?, ?, ?)");
        $stmt->bind_param('ssi',  $_POST['nome'], $_POST['categoria'], $_POST['venditore_id']);
        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;
        
    case 3:
        $stmt = $mysqli->prepare("DELETE FROM prodotto WHERE id = ?");
        $stmt->bind_param('i',  $_POST['id']);
        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;

    case 4:
        $stmt = $mysqli->prepare("UPDATE prodotto SET descrizione = ? WHERE id = ?");
        $stmt->bind_param("si", $_POST['descrizione'], $_POST['id']);

        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;

    // Aggiunta di una categoria
    case 5:
        $nome_categoria = $_POST['nome_categoria'];
        $stmt = $mysqli->prepare("INSERT INTO categoria (nome) VALUES (?)");
        $stmt->bind_param("s", $nome_categoria);
        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;

    // Cancellazione di una categoria esistente
    case 6:
        $nome = $_POST['nome'];
        $stmt = DB::getInstance()->prepare("DELETE FROM categoria WHERE nome = ?");
        $stmt->bind_param("s", $nome);
        try {
            $stmt->execute();
            $response['success'] = true;
        } catch (mysqli_sql_exception $e) {
            $response['success'] = false;
            if ($e->getCode() == 1451) {
                $response['message'] = "impossibile eliminare la categoria, è associata a dei prodotti";
            } else {
                $response['message'] = $stmt->error;
            }
        }
        break;
}

header('Content-Type: application/json');
echo json_encode($response);

?>
