<?php

    session_start();

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);


    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";

    $body = new Template("index");
    $header = new Template("header-home");
    $footer = new Template("footer");

    $statement = DB::getInstance()->prepare("
                SELECT variante.url_immagine, variante.prezzo, prodotto.nome,
                variante.id as id_variante
                FROM variante 
                JOIN prodotto ON variante.prodotto = prodotto.id
                ORDER BY RAND()
                LIMIT 8");

    $statement->execute();
    $result = $statement->get_result();

    if($result->num_rows > 0)  {
        for($i = 0; $i < $result->num_rows; $i++) {
            $row = $result->fetch_assoc();
            $body->setContent("url_immagine", "inkspire-html/images/" . $row['url_immagine']);
            $body->setContent("prezzo", $row['prezzo']);
            $body->setContent("nome", $row['nome']);
            $body->setContent("id", $row['id_variante']);
        }
    }

    $stmt = DB::getInstance()->prepare("
                SELECT *
                FROM carosello 
                ");

    $stmt->execute();
    $res = $stmt->get_result();

    $isFirstItem = true;

if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $activeClass = $isFirstItem ? 'active' : '';
        $isFirstItem = false; // After the first item, this will be false
        
        $body->setContent("active", $activeClass);
        $body->setContent("immagine", "inkspire-html/images/" . $row['url_immagine']);
        $body->setContent("testo1", $row['testo_grande']);
        $body->setContent("testo2", $row['testo_piccolo']);
        $body->setContent("colore", $row['colore']);

    }
}
    $body->setContent("header", $header->get());
    $body->setContent("footer", $footer->get());
    $body->close();

?>