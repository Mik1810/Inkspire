<?php

    session_start();

    
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";

                                           
    $body = new Template("contenuti-admin");
    $sideBar = new Template("side-bar");

    $mysqli = DB::getInstance();

    $stmt = $mysqli->prepare("
            SELECT *
            FROM carosello 
            ");

$stmt->execute();
$res = $stmt->get_result();

$isFirstItemCarousel = true;

if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $activeClass = $isFirstItemCarousel ? 'active' : '';
        $isFirstItemCarousel = false; // After the first item, this will be false
        
        $body->setContent("active", $activeClass);
        $body->setContent("id", $row['id']);
        $body->setContent("immagine", "inkspire-html/images/" . $row['url_immagine']);
        $body->setContent("testo1", $row['testo_grande']);
        $body->setContent("testo2", $row['testo_piccolo']);
        $body->setContent("colore", $row['colore']);

    }
}

   

    $body->setContent("sideBar", $sideBar->get());

    $body->close();

   // echo print_r($_SESSION);


?>