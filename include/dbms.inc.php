<?php

require_once "include/config.inc.php";

$mysqli = new mysqli(
    $config['dbms']['localhost']['host'], 
    $config['dbms']['localhost']['user'],
    $config['dbms']['localhost']['passwd'],
    $config['dbms']['localhost']['dbname']);

if (!$mysqli) {
    die("Error");
}

?>