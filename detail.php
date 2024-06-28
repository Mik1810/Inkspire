<?php

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";

    if (!isset($_GET['id'])) {
        die('id del prodotto non trovato');
    }

    $varianteId = $_GET['id'];

    $statement = DB::getInstance()->prepare(
                "SELECT 
                    variante.id AS id,
                    prodotto.nome AS nome, 
                    variante.url_immagine AS url_immagine,
                    variante.disponibilita AS disponibilita, 
                    variante.prezzo AS prezzo,
                    variante.colore AS colore,
                    prodotto.descrizione AS descrizione,
                    prodotto.categoria as categoria,
                    venditore.nome AS nome_venditore,
                    venditore.email AS email_venditore,
                    venditore.telefono AS telefono_venditore
                FROM 
                    prodotto
                JOIN 
                    variante ON prodotto.id = variante.prodotto
                JOIN 
                    venditore ON prodotto.id_venditore = venditore.id
                WHERE 
                    variante.id = ?
                ");

    $statement->bind_param('i', $varianteId);
    $statement->execute();
    $result = $statement->get_result();

    if($result->num_rows > 0)  {
        $row = $result->fetch_assoc();
        $template = new Template("detail");
        $template->setContent("prezzo", $row['prezzo']);
        $template->setContent("id", $row['id']);
        $template->setContent("nome", $row['nome']);
        $template->setContent("colore", $row['colore']);
        $template->setContent("descrizione", $row['descrizione']);
        $template->setContent("url_immagine", $row['url_immagine']);
        $template->setContent("venditore.nome", $row['nome_venditore']);
        $template->setContent("venditore.email", $row['email_venditore']);
        $template->setContent("venditore.telefono", $row['telefono_venditore']);

        $categoria = $row['categoria'];
        if ($row['disponibilita'] > 0){
            $template->setContent("disponibilita", "In stock");
        } else {
            $template->setContent("disponibilita", "Out of stock");
        }

        $statement = DB::getInstance()->prepare(
            "SELECT 
                    prodotto.nome AS nome, 
                    variante.url_immagine AS url_immagine,
                    variante.prezzo AS prezzo,
                    variante.id AS id
                FROM 
                    prodotto
                JOIN 
                    variante ON prodotto.id = variante.prodotto
                WHERE 
                    prodotto.categoria = ?
                LIMIT 3
                ");

        $statement->bind_param('s', $categoria);
        $statement->execute();
        $result = $statement->get_result();

        foreach ($result as $row) {
            $template->setContent("altro.url_immagine", $row['url_immagine']);
            $template->setContent("altro.prezzo", $row['prezzo']);
            $template->setContent("altro.nome", $row['nome']);
            $template->setContent("altro.id", $row['id']);
        }

        $statement = DB::getInstance()->prepare("SELECT * FROM variante WHERE prodotto = ?");
        $statement->bind_param('i', $varianteId);
        $statement->execute();
        $result = $statement->get_result();

        foreach ($result as $row) {
            $template->setContent("variante_id", $row['id']);
            $template->setContent("altro.prezzo", $row['prezzo']);
            $template->setContent("altro.nome", $row['nome']);
            $template->setContent("altro.id", $row['id']);
        }

        $template->close();
    } else {
        echo "Product not found.";
    }


