<?php

require_once "include/db.inc.php";
require "include/cart.inc.php";

if (!isset($_SESSION['user'])) {

        $statement = DB::getInstance()->prepare("
                SELECT * 
                FROM utente
                WHERE email = ? 
                AND password = ?");

        $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
        $password = hash("sha256", htmlspecialchars($_POST['password'], ENT_QUOTES, 'UTF-8'));
        $statement->bind_param("ss", $email, $password);
        $statement->execute();
        $result = $statement->get_result();

        if (!$result) {
            die("Error!");
        }

        if($result->num_rows == 0) {
            Header("Location: login.php?error=3");
            exit;
        }

        //Salvataggio dati utente in $_SESSION
        $user = $result->fetch_assoc();

        $_SESSION['user'] = $user;
        unset($_SESSION['user']['password']);

        $statement = DB::getInstance()->prepare("
            SELECT servizio.script
            FROM utente
            LEFT JOIN utente_con_gruppo
            ON utente.id = utente_con_gruppo.id_utente
            LEFT JOIN gruppo_con_servizio
            ON utente_con_gruppo.id_gruppo = gruppo_con_servizio.id_gruppo 
            LEFT JOIN servizio
            ON servizio.id = gruppo_con_servizio.id_servizio 
            WHERE utente.email = ? 
            AND utente.password = ?
            ");

        $statement->bind_param("ss", $email, $password);
        $statement->execute();
        $result = $statement->get_result();

        // Salvo il timestamp di quando è stato fatto l'autenticazione
        $_SESSION['login_time'] = time();

        if (!$result) {
            die("Error!");
        }

        // Se il numero di righe ritornate è 0 allora non è stato trovato
        // nessuno script a cui ha accesso quell'utente, quindi lo reindirizzo
        // alla login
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

    }

    // Se l'utente è autenticato ma sono passate più di 2 ore
    if(time() - $_SESSION['login_time'] > 2 * 60 * 60) {

        save_cart();
        session_destroy();

        // Se scade la sessione, mi salvo l'URL da dove veniva, se questo è effettivamente un
        // URL allowed per il referrer

        $statement_ref = DB::getInstance()->prepare("SELECT script FROM servizio WHERE allowed_referer = 1");
        $statement_ref->execute();
        $result = $statement_ref->get_result();
        $allowed_referers = [];
        foreach($result as $row) {
            $allowed_referers[] = $row['script'];
        }

        $http_referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
        $referer_script = basename(parse_url($http_referer)['path']);

        if(in_array($referer_script, $allowed_referers)) {
            Header("Location: login.php?error=2&referer=$referer_script");
            exit;
        }
        Header("Location: login.php?error=2");
        exit;
    }

    $script = basename($_SERVER['SCRIPT_NAME']);

    // Se un utente è autenticato ma non per quello script allora
    // lo rimando alla login.php
    if (!isset($_SESSION['user']['service'][$script])) {
        Header("Location: login.php?error=5");
        exit;
    }




