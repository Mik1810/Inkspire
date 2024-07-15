<?php
    session_start();
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    require "include/config.inc.php";
    require "include/template2.inc.php";
    require "include/db.inc.php";
    
    $body = new Template("register");
    $header = new Template("header");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST['typeName'] ?? '';
        $cognome = $_POST['typeSurname'] ?? '';
        $email = $_POST['typeEmail'] ?? '';
        $password = $_POST['typePassword'] ?? '';
        $confirmPassword = $_POST['typePasswordX-2'] ?? '';

        // Controlla che tutti i campi siano stati compilati
        if (empty($nome) || empty($cognome) || empty($email) || empty($password) || empty($confirmPassword)) {
            $body->setContent("visibility", "visible");
            $body->setContent("error_message", "Compilare tutti i campi!");

        } else { // Controlla se è già presente un account con quell'email
            $statement = DB::getInstance()->prepare("SELECT * FROM utente WHERE email = ?");
            $statement->bind_param("s", $email);
            $statement->execute();
            $result = $statement->get_result();
            if ($result->num_rows > 0) {
                $body->setContent("error_message", "Esiste già un account con quest'email. Accedi o registrati con un'email diversa.");
                $body->setContent("visibility", "visible");

            } else { // Convalida della password
                if ($password !== $confirmPassword) {
                    $body->setContent("error_message", "Le password non corrispondono.");
                    $body->setContent("visibility", "visible");

                } else { // Si procede con l'aggiunta al db
                    $body->setContent("error_message", " ");
                    $body->setContent("visibility", "hidden");
                    $hashedPassword = hash("sha256", htmlspecialchars($password, ENT_QUOTES, 'UTF-8'));

                    // Tabella utente
                    $statement1 = DB::getInstance()->prepare("INSERT INTO utente (nome, cognome, email, password) VALUES (?, ?, ?, ?)");
                    $statement1->bind_param("ssss", $nome, $cognome, $email, $hashedPassword);
                    if ($statement1->execute()) {
                        $success1 = true;
                        $id_nuovo_utente = $statement1->insert_id;
                    } else {
                        $success1 = false;
                    }

                    // Tabella utente_con_gruppo
                    $statement2 = DB::getInstance()->prepare("INSERT INTO utente_con_gruppo (id_utente, id_gruppo) VALUES (?, 2)");
                    $statement2->bind_param("i", $id_nuovo_utente);
                    if ($statement2->execute()) {
                        $success2 = true;
                    } else {
                        $success2 = false;
                    }

                    if ($success1 && $success2) {
                        header("Location: login.php?registered=true");
                        exit;
                    } else {
                        $body->setContent("error_message", "Errore nella creazione dell'account.");
                        $body->setContent("visibility", "visible");
                    }
                }
            }
        }
    }

    $body->setContent("header", $header->get());
    $body->close();
?>