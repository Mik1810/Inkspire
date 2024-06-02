<?php

    require_once "include/dbms.inc.php";

    // Devo ancora capire perchè metta questa variabile a true
    $config['auth'] = "true"; 


    // Se la sessione dell'utente non esiste ancora
    if (!isset($_SESSION['user'])) { 

        // Mi prendo la password passata in POST, magari da rivedere il modo di hashare la
        // password, preferirei SHA-1 o SHA-256
        //$passwd = md5("{$_POST['password']}|".md5($_POST['username']));
        $passwd = $_POST['password'];
        $result = $mysqli->query("SELECT * FROM utente 
                                    WHERE email = '{$_POST['email']}' 
                                    AND password = '{$passwd}'");

        if (!$result) die("Error!");

        if ($result->num_rows == 1) {
            $user = $result->fetch_array();

            // Salvo nella sessione l'utente preso dal db
            $_SESSION['user'] = $user;

            // Eseguo una query per verificare se questo utente può accedere
            // al servizio richiesto
            /*
            $result = $mysqli->query("
                SELECT service.script 
                FROM user_role
                LEFT JOIN role_service
                ON role_service.role_id = user_role.role_id
                LEFT JOIN service
                ON service.id = role_service.service_id
                WHERE user_role.username = '{$_POST['username']}'
            ");

            if (!$result) {
                die("Error!");
            } else {
                while ($data = $result->fetch_array()) {
                    $service[$data['script']] = true;
                }

                $_SESSION['user']['service'] = $service;
            
            }*/

        } else {

            // L'utente non è stato trovato nel db, magari invece di
            // reindirizzarlo si potrebbe mostrare un errore
            Header("Location: error.php?error=001");
            exit;
        }


        
    } 

    // Se l'utente ha già una sessione attiva
    /*
    $script = basename($_SERVER['SCRIPT_NAME']);
    if (!isset($_SESSION['user']['service'][$script])) {

        // user does not have permission for this script
        
        Header("Location: error.php?error=002");
        exit;
        
    }

    $result = $mysqli->query("SELECT * FROM service WHERE script = '{$script}'");

    if (!$result) {
        die("Error 200");
    }

    $data = $result->fetch_assoc();

    if ($data['permission'] == '*') {
                
        $result = $mysqli->query("SELECT * FROM {$data['entity']} WHERE {$data['field']} = {$_REQUEST['key']}");

        if (!$result) {
            die("Error 100");
        } 

        if ($result->num_rows == 1) {
            $data = $result->fetch_assoc();

            if ($data['username'] != $_SESSION['user']['username']) {

                Header("Location: error.php?error=1000");
                exit;
            }

        } else {
            Header("Location: error.php?error=1100");
            exit;
        }    

    } 
    */
    


    

?>