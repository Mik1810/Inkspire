<?php

    session_start();

    
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";

                                           
    $body = new Template("ordini-admin");
    $sideBar = new Template("side-bar");

    $mysqli = DB::getInstance();

    $statement = $mysqli->prepare(
        "SELECT id, codice_ordine, data_emissione, stato
        FROM ordine 
        ");

$statement->execute();
$result = $statement->get_result();

if($result->num_rows > 0 ){
    for($i = 0; $i < $result->num_rows; $i++){
        $row = $result->fetch_assoc();

        $body->setContent("id", $row['id']);
        $body->setContent("codice", $row['codice_ordine']);
        $body->setContent("data", $row['data_emissione']);
        $body->setContent("stato", $row['stato']);
    }
}


$body->setContent("sideBar", $sideBar->get());

$response = [];

if (!isset($_REQUEST['state'])) {
    $_REQUEST['state'] = 0;
}

switch ($_REQUEST['state']) {
    case 0:
        break;
    
    //devo cambiare e finire
    case 1:
        $id = $_POST['id'];
        $stmt = $mysqli->prepare(
                                "SELECT * FROM ordine
                                WHERE id = ?
                                ");
        $stmt->bind_param('i',  $id);
        if ($stmt->execute()) {
            $response['success'] = true;
        } else {
            $response['success'] = false;
            $response['message'] = $stmt->error;
        }
        break;
       
        
    }

    $body->close();

   // echo print_r($_SESSION);


?>