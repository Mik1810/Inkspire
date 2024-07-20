<?php

    session_start();

    
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";

                                           
    $body = new Template("richiesta-produzione");
    $sideBar = new Template("side-bar");

    $mysqli = DB::getInstance();

    $statement = $mysqli->prepare(
        "SELECT richiesta_produzione.id, richiesta_produzione.data_emissione, richiesta_produzione.gravita, prodotto.nome, variante.colore, variante.url_immagine, include.quantita
        FROM richiesta_produzione
        JOIN include ON include.richiesta = richiesta_produzione.id
        JOIN variante on variante.id = include.variante
        JOIN prodotto ON prodotto.id = variante.prodotto
        ORDER BY data_emissione DESC
        ");

$statement->execute();
$result = $statement->get_result();

if($result->num_rows > 0 ){
    for($i = 0; $i < $result->num_rows; $i++){
        $row = $result->fetch_assoc();
        $body->setContent("id", $row['id']);
        $body->setContent("immagine", $row['url_immagine']);
        $body->setContent("prodotto", $row['nome'].' - '.$row['colore']);
        $body->setContent("quantita", $row['quantita']);
        $body->setContent("data", $row['data_emissione']);
        $body->setContent("gravita", $row['gravita']);

        if($row['gravita'] == 'Rosso'){
            $body->setContent("badge-color", 'badge badge-pill badge-danger');
        } else if($row['gravita'] == 'Giallo'){
            $body->setContent("badge-color", 'badge badge-pill badge-warning');
        } else if($row['gravita'] == 'Arancione'){
            $body->setContent("badge-color", 'badge badge-pill badge-orange');
        }


        }

        
    }


$body->setContent("sideBar", $sideBar->get());
$body->close();

   // echo print_r($_SESSION);


?>