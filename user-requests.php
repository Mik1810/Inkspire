<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if(isset($_POST['action'])){
    $action = $_POST['action'];
    if($action == "logged_in"){

        if(isset($_SESSION['user']['id'])){
            echo json_encode($_SESSION['user']['id']);
        } else {
            echo json_encode(array("error" => "Not logged in"));
        }
    }
    else {
       throw new Exception("Invalid action");
    }
}
