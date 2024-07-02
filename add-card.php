<?php

    session_start();

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";
    require "include/config.inc.php";
    require "include/utils.inc.php";

    $body = new Template("add-card");
    $header = new Template("header");
    $footer = new Template("footer");

    $body->setContent("header", $header->get());
    $body->setContent("footer", $footer->get());
    $body->close();
    
?>