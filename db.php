<?php


    require "include/dbms.inc.php";

    $result = $mysqli->query("SELECT * FROM amministratore");
    foreach ($result as $row) {
        echo "id: {$row['id']}, username: {$row['username']} password: {$row['password']}<br>";
    }
?>