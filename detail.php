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

    $productId = $_GET['id'];

    $statement = DB::getInstance()->prepare(
                "SELECT 
                    prodotto.nome AS nome, 
                    variante.url_immagine AS url_immagine,
                    variante.disponibilita AS disponibilita, 
                    variante.prezzo AS prezzo,
                    variante.colore AS colore,
                    prodotto.descrizione AS descrizione
                FROM 
                    prodotto
                JOIN 
                    variante ON prodotto.id = variante.prodotto
                WHERE 
                    prodotto.id = ?
                ");

    $statement->bind_param('i', $productId);
    $statement->execute();
    $result = $statement->get_result();

    if($result->num_rows > 0)  {
        $row = $result->fetch_assoc();
        $template = new Template("detail");
        $template->setContent("url_immagine", "inkspire-html/images/" . "dog1.jpg");
        $template->setContent("prezzo", $row['prezzo']);
        $template->setContent("nome", $row['nome']);
        $template->setContent("colore", $row['colore']);
        $template->setContent("descrizione", $row['descrizione']);
        if ($row['dipsonibilita']!= 0){
            $template->setContent("disponibilita", "In stock");
        } else {$template->setContent("descrizione", "Out of stock");}
        $template->close();
    } else {
        echo "Product not found.";
    }

?>
