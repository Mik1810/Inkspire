<?php

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";
    require "include/config.inc.php";

    $body = new Template("shop");


    $statement = DB::getInstance()->prepare(
                "WITH first_variants AS (
                    SELECT 
                    variante.prodotto, 
                    variante.url_immagine, 
                    variante.prezzo,
                    variante.colore,
                    ROW_NUMBER() OVER (PARTITION BY variante.prodotto ORDER BY variante.colore) AS rn
                    FROM 
                    variante
                )
                SELECT
                prodotto.id AS id,
                prodotto.nome AS nome, 
                fv.colore AS colore
                fv.url_immagine AS url_immagine, 
                fv.prezzo AS prezzo
                FROM 
                prodotto
                JOIN 
                first_variants fv ON prodotto.id = fv.prodotto
                WHERE 
                fv.rn = 1
                ORDER BY 
                prodotto.nome, fv.colore
                LIMIT 8;
                ");
    // Limit 2 for testing purposes, it must be 8
    $statement->execute();
    $result = $statement->get_result();

    if($result->num_rows > 0)  {
        for($i = 0; $i < $result->num_rows; $i++) {
            $row = $result->fetch_assoc();
            $body->setContent("url_immagine", "inkspire-html/images/" . "dog1.jpg");
            $body->setContent("prezzo", $row['prezzo']);
            $body->setContent("nome", $row['nome']);
            $body->setContent("id", $row['id']);
        }
    }

    $body->close();

?>