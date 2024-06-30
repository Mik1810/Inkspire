<?php

    session_start();

    require "include/db.inc.php";
    require "include/template2.inc.php";
                                           
    $body = new Template("side-bar");
    $body->setContent("hello", "Aiutatemi, sto impazzendo");
    $body->setContent("date", date("d M Y"));

    $body->close();

    //$session = json_encode($_SESSION);
    //echo "<script>console.log('Session: ', $session);</script>";
    echo print_r($_SESSION);

    /*
    OPERAZIONI CRUD DA GESTIRE:
    CATEGORIA - CREATE, UPDATE, DELETE
    COMPONE (realzione tra ordine e prodotti) - CREATE, DELETE 
    ORDINE - UPDATE (sullo stato)
    X PRODOTTO - CREATE UPDATE DELETE
    X(manca img) VARIANTE  - CREATE UPDATE DELETE
    PROMOZIONE - CREATE UPDATE DELETE
    RESO - UPDATE SULLO STATO
    RICHIESTA DI PRODUZIONE - CREATE
    TICKET - UPDATE (sullo stato)
    

    PROBLEMA??
    cose che riguardano lo user (servizi, metodi di pagametnto etc), vogliamo implementare le crud o no?
    */
?>