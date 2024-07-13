<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/config.inc.php";
require "include/db.inc.php";
require "include/auth.inc.php";

if(isset($_POST['type'])) {
    if($_POST['type'] == 'fetch') {
        $statement = DB::getInstance()->prepare("
        SELECT u.id, u.email, u.nome, u.cognome
        FROM utente u 
        WHERE u.id = ?");
        $statement->bind_param('i', $_SESSION['user']['id']);
        $statement->execute();
        $result = $statement->get_result();

        $credentials = array();
        while ($row = $result->fetch_assoc()) {
            $credentials[] = $row;
        }
        echo json_encode($credentials);
    } else if($_POST['type'] == 'insert') {

        // Devo modificare la via
        $id = $_POST['id'];
        $password = $_POST['password'];
        $hashed_password = hash("sha256", htmlspecialchars($_POST['password'], ENT_QUOTES, 'UTF-8'));;

        $statement = DB::getInstance()->prepare("UPDATE utente SET password = ? WHERE id = ?");
        $statement->bind_param('si', $hashed_password, $id);
        $statement->execute();

        echo json_encode(["code" => 200, "message" => "Password modificato con successo!"]);
    }
    exit;
}