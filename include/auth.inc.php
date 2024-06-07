<?php

    global $mysqli;

    // è diverso da quello del prof, ho dovuto rifarlo perchè non funzionava
    if (isset($_POST['email']) and isset($_POST['password'])) {

        /* username and passoword have been entered in login.php */

        $result = $mysqli->query("
                SELECT * 
                FROM utente
                WHERE email = '{$_POST['email']}' 
                AND password ='{$_POST['password']}';
            ");


        if (!$result) {
            die("Error!");
        }

        //Salvataggio dati utente in $_SESSION
        $user = $result->fetch_array();
        $_SESSION['user'] = $user;

        $result = $mysqli->query("
            
            SELECT servizio.script
            FROM utente
            LEFT JOIN utente_con_gruppo
            ON utente.id = utente_con_gruppo.id_utente
            LEFT JOIN gruppo_con_servizio
            ON utente_con_gruppo.id_gruppo = gruppo_con_servizio.id_gruppo 
            LEFT JOIN servizio
            ON servizio.id = gruppo_con_servizio.id_servizio 
            WHERE utente.email = '{$_POST['email']}' 
            AND utente.password = '{$_POST['password']}'
            ");

        if (!$result) {
            echo "Error!";
            exit;
        }

        if ($result->num_rows == 0) {
            Header("Location: login.php?error=1");
            exit;
        }

        $script = array();
        if (!$result) {
            die("Error!");
        } else {
            while ($data = $result->fetch_array()) {

                $script[$data['script']] = true;
            }
        }

        $_SESSION['user']['service'] = $script;

    } else {


        // Se non è stato autenticato prima lo rimando alla login.php
        // con codice di errore
        if (!isset($_SESSION['auth'])) {

            Header("Location: login.php?error=2");
            exit;
        }
    }

    $script = basename($_SERVER['SCRIPT_NAME']);

    // Se un utente è autenticato ma non per quello script allora
    // lo rimando alla login.php
    if (!isset($_SESSION['user']['service'][$script])) {
        Header("Location: login.php?error=3");
        exit;
    }
