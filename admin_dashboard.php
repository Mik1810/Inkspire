<?php

    session_start();

    require "include/dbms.inc.php";
    require "include/auth.inc.php";
    require "include/template2.inc.php";

    $body = new Template("admin_dashboard");
    $body->setContent("hello", "Aiutatemi, sto impazzendo");
    $body->setContent("date", date("d M Y"));

    $body->close();

    $config['auth'] = "true";

    $session_json = json_encode($_SESSION);
    echo "<script>console.log('Session: ' + JSON.parse('".$session_json."'));</script>";
?>