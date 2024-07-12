<?php

    session_start();

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";
    require "include/utils.inc.php";

    if (!isset($_GET['id'])) {
        die('id del prodotto non trovato');
    }

    $varianteId = $_GET['id'];

    $header = new Template("header");
    replace_header_active($header, "shop");

    $footer = new Template("footer");
    $template = new Template("detail");
    $template->setContent("header", $header->get());
    $template->setContent("footer", $footer->get());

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
                    prodotto.id as id_prodotto,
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
        $template->setContent("prezzo", $row['prezzo']);
        $template->setContent("id", $row['id']);
        $template->setContent("nome", $row['nome']);
        $template->setContent("colore", $row['colore']);
        $template->setContent("descrizione", $row['descrizione']);
        $template->setContent("url_immagine", $row['url_immagine']);
        $template->setContent("venditore.nome", $row['nome_venditore']);
        $template->setContent("venditore.email", $row['email_venditore']);
        $template->setContent("venditore.telefono", $row['telefono_venditore']);

        $prodottoId = $row['id_prodotto'];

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
                AND 
                    variante.id != ?
                LIMIT 3
                ");

        $statement->bind_param('si', $categoria, $varianteId);
        $statement->execute();
        $result = $statement->get_result();

        foreach ($result as $row) {
            $template->setContent("altro.url_immagine", $row['url_immagine']);
            $template->setContent("altro.prezzo", $row['prezzo']);
            $template->setContent("altro.nome", $row['nome']);
            $template->setContent("altro.id", $row['id']);
        }

        $statement = DB::getInstance()->prepare(
            "SELECT recensione.commento, recensione.stelle, CONCAT(utente.nome, ' ', SUBSTR(utente.cognome, 1, 1), '.') AS autore
                    FROM recensione
                    JOIN utente ON utente.id = recensione.utente
                    WHERE   recensione.prodotto = ?");

        $statement->bind_param('i', $prodottoId);
        $statement->execute();
        $result = $statement->get_result();


        if($result->num_rows > 0)  {
            foreach ($result as $row) {
                $template->setContent("recensione_testo", $row['commento']);
                $template->setContent("recensione_autore", $row['autore']);
                $i = 1;
                while($i <= $row['stelle']){
                    $template->setContent("stella_$i", "fa fa-star");
                    $i++;
                }
                while($i <= 5){
                    $template->setContent("stella_$i", "fa fa-star-o");
                    $i++;
                }

            }
        } else {
            $template->setContent("nessuna_recensione", "Nessuno ha ancora lasciato una recesione🙄... ");
        }



        $template->close();
    } else {
        echo "Product not found.";
    }

