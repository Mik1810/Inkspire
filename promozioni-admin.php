<?php

    session_start();

    
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";


                                           
    $body = new Template("promozioni-admin");
    $sideBar = new Template("side-bar");

    $statement = DB::getInstance()->prepare(
        "SELECT promozione.id, prodotto.codice, variante.colore, variante.prezzo, variante.url_immagine, promozione.prezzo_nuovo
        FROM promozione
        JOIN variante on promozione.prodotto = variante.id
        JOIN prodotto on variante.prodotto = prodotto.id 
        ORDER BY prodotto.nome
        ");

    $statement->execute();
    $result = $statement->get_result();

    if($result->num_rows > 0)  {
        for($i = 0; $i < $result->num_rows; $i++) {
            $row = $result->fetch_assoc();
            
            $body->setContent("codice", $row['codice']);
            $body->setContent("colore", $row['colore']);
            $body->setContent("prezzo",  $row['prezzo']);
            $body->setContent("prezzo-nuovo",  $row['prezzo_nuovo']);
            $body->setContent("id", $row['id']);
            $body->setContent("immagine",  $row['url_immagine']);

        }
    }

$body->setContent("sideBar", $sideBar->get());


    $body->close();

   // echo print_r($_SESSION);


?>