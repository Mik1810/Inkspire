<?php

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require "include/config.inc.php";
    require "include/dbms.inc.php";
    require "include/template2.inc.php";
    require "include/config.inc.php";

    $body = new Template("index");

    $body->setContent("home", "Ciao, sono Michael e qui non funziona niente :)!");

    $body->close();

?>