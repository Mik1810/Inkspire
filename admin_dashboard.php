<?php

    session_start();

    require "include/db.inc.php";
    require "include/auth.inc.php";
    require "include/template2.inc.php";

    $body = new Template("admin_dashboard");
    $body->setContent("hello", "Aiutatemi, sto impazzendo");
    $body->setContent("date", date("d M Y"));

    $sideBar = new Template("side-bar");
    $body->setContent("sideBar", $sideBar->get());

    $body->close();

    //$session = json_encode($_SESSION);
    //echo "<script>console.log('Session: ', $session);</script>";
    echo print_r($_SESSION);
