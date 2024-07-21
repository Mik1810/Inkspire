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
            ticket.id, 
            ticket.codice, 
            ticket.data, 
            ticket.descrizione, 
            utente.email, 
            problema.nome AS problema_nome,
            ticket.stato, 
            ticket.risposta
            FROM ticket
            JOIN 
                utente ON utente.id = ticket.utente
            JOIN
                problema ON problema.id = ticket.problema
            WHERE 
                ticket.id = ?"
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
        $risposta = $_POST['risposta'];

        $statement = DB::getInstance()->prepare(
            "UPDATE ticket SET stato = 'Risolto', risposta = ? WHERE id = ?"
        );

        $statement->bind_param('si', $risposta, $id);
        if ($statement->execute()) {
            $response['success'] = true;
            $response['message'] = 'Stato aggiornato con successo';
        } else {
            $response['success'] = false;
            $response['message'] = 'Errore durante l\'aggiornamento dello stato';
        }
        break;

    // Aggiunta di un nuovo problema
    case 3:
        $nome_problema = $_POST['problema'];
        $stmt = $mysqli->prepare("INSERT INTO problema (nome) VALUES (?)");
        $stmt->bind_param("s", $nome_problema);
        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;

    // Cancellazione di un problema esistente
    case 4:
        $id = $_POST['id'];
        $stmt = DB::getInstance()->prepare("DELETE FROM problema WHERE id = ?");
        $stmt->bind_param("i", $id);
        try {
            $stmt->execute();
            $response['success'] = true;
        } catch (mysqli_sql_exception $e) {
            $response['success'] = false;
            if ($e->getCode() == 1451) {
                $response['message'] = "impossibile eliminare il problema, è associato a dei ticket";
            } else {
                $response['message'] = $stmt->error;
            }
        }
        break;
}

header('Content-Type: application/json');
echo json_encode($response);


?>



