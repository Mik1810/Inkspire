<?php

    require_once "include/db.inc.php";

    if (!isset($_SESSION['user'])) {
        $statement = DB::getInstance()->prepare("
                SELECT * 
                FROM utente
                WHERE email = ? 
                AND password = ?");

        $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
        $password = htmlspecialchars($_POST['password'], ENT_QUOTES, 'UTF-8');
        $statement->bind_param("ss", $email, $password);
        $statement->execute();
        $result = $statement->get_result();

        if (!$result) {
            die("Error!");
        }

        //Salvataggio dati utente in $_SESSION
        $user = $result->fetch_assoc();

        $_SESSION['user'] = $user;

        $statement = DBMS::getInstance()->prepare("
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
        echo "Login Time: " . $_SESSION['login_time'];
        if (!$result) {
            die("Error!");
        }

        // Se il numero di righe ritornate è 0 allora non è stato trovato
        // nessuno script a cu ha accesso quell'utente, quindi lo reindirizzo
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

    } else {


        // Se non sono presenti nell'array $_POST email e password
        // controllo se è stato autenticato prima
        if (!isset($_SESSION['user'])) {
            Header("Location: login.php?error=2");
            exit;
        }
    }
    // Se l'utente è autenticato ma sono passati più di 10 minuti
    if(time() - $_SESSION['login_time'] > 600) {
        session_destroy();
        Header("Location: login.php?error=4");
        exit;
    }

    $script = basename($_SERVER['SCRIPT_NAME']);

    // Se un utente è autenticato ma non per quello script allora
    // lo rimando alla login.php
    if (!isset($_SESSION['user']['service'][$script])) {
        Header("Location: login.php?error=3");
        exit;
    }


