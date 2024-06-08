<?php

require_once "include/config.inc.php";

class DB {

    private static $conn;

    public static function getInstance() {
        if (!isset($mysqli) ) {
            global $config;
            self::$conn = new mysqli($config['host'], $config['user'], $config['password'], $config['dbname']);

            if (self::$conn->connect_error) {
                die("Connessione al DB fallita: " . self::$conn->connect_error);
            }
        }
        return self::$conn;
    }
}

?>