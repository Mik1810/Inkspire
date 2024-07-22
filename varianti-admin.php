<?php

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";

    if (!isset($_GET['id'])) {
        die('id del prodotto non trovato');
    }

    $prodottoId = $_GET['id'];

    $body = new Template("varianti-admin");
    $sideBar = new Template("side-bar");

    $statement = DB::getInstance()->prepare(
                "SELECT 
                    variante.id AS id,
                    prodotto.nome AS nome,
                    prodotto.descrizione AS descrizione,
                    prodotto.id AS prodottoId, 
                    variante.url_immagine AS url_immagine,
                    variante.disponibilita AS disponibilita, 
                    variante.prezzo AS prezzo,
                    variante.colore AS colore
                FROM 
                    prodotto
                JOIN 
                    variante ON prodotto.id = variante.prodotto
                WHERE 
                prodotto.id = ?
                ");

    $statement->bind_param('i', $prodottoId);
    $statement->execute();
    $result = $statement->get_result();

    if($result->num_rows > 0 ){
        for($i = 0; $i < $result->num_rows; $i++){
            $row = $result->fetch_assoc();

            $body->setContent("prodotto", $row['nome']);
            $body->setContent("prodottoId", $row['prodottoId']);
            $body->setContent("id", $row['id']);
            $body->setContent("colore", $row['colore']);
            $body->setContent("prezzo", $row['prezzo']);
            $body->setContent("disponibilita", $row['disponibilita']);
            $body->setContent("descrizione", trim($row['descrizione']));
            $body->setContent("immagine", $row['url_immagine']);
        }
    }

    $body->setContent("sideBar", $sideBar->get());
    $body->close()

    ?>



