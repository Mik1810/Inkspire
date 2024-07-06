<?php

    session_start();

    
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";

                                           
    $body = new Template("contenuti-admin");
    $sideBar = new Template("side-bar");

    $mysqli = DB::getInstance();

   

    $body->setContent("sideBar", $sideBar->get());

    $body->close();

   // echo print_r($_SESSION);


?>