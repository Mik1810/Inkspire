<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/config.inc.php";
require "include/db.inc.php";
require "include/template2.inc.php";
require "include/config.inc.php";
require "include/utils.inc.php";

/*
 * Da prendere variante.image_url, variante.id, prodotto.nome, variante.colore, variante.quantita, totale
 * variante.is_gift (mdi mdi-gift), ordine.codice_ordine
 * */

$header = new Template("header");
$footer = new Template("footer");
$body = new Template("order-summary");

if(isset($_POST['recensione-text'])) {
    $recensione = $_POST['recensione-text'];
    $id_prodotto = $_POST['prodotto_id'];
    $stelle = $_POST['star-score'];
    $id_utente = $_SESSION['user']['id'];

    $statement = DB::getInstance()->prepare("INSERT INTO recensione (stelle, commento, prodotto, ordine, utente) VALUES (?, ?, ?, ?, ?)");
    $statement->bind_param('isiii', $stelle, $recensione, $id_prodotto, $_POST['order_id'], $id_utente);
    $statement->execute();
    Header("Location: order-summary.php?order_id=".$_POST['order_id']);
}

if(isset($_GET['order_id'])) {
    $id_ordine = intval($_GET['order_id']);

    $statement = DB::getInstance()->prepare("
        SELECT o.codice_ordine, o.prezzo, u.email, 
               CONCAT(i.via, ', ', i.civico, ', ', i.provincia) AS indirizzo_completo,
               CONCAT(u.nome, ' ', u.cognome) AS nome_completo
        FROM ordine o 
        JOIN utente u ON o.id_utente = u.id
        JOIN indirizzo i ON i.id = o.id_indirizzo
        WHERE o.id = ?
    ");
    $statement->bind_param('i', $id_ordine);
    $statement->execute();
    $result = $statement->get_result();

    if($result->num_rows > 0)  {
        $row = $result->fetch_assoc();
        $body->setContent("ordine.codice_ordine", $row['codice_ordine']);
        $body->setContent("ordine.prezzo", $row['prezzo']);
        $body->setContent("utente.indirizzo_completo", $row['indirizzo_completo']);
        $body->setContent("utente.nome_completo", $row['nome_completo']);
        $body->setContent("utente.email", $row['email']);
    }

    $statement = DB::getInstance()->prepare(
        "SELECT 
        v.url_immagine as variante_image_url,
        v.id as variante_id,
        v.colore as variante_colore,
        p.nome as prodotto_nome,
        p.id as prodotto_id,
        c.quantita as variante_quantita,
        c.is_regalo as variante_is_gift,
        o.codice_ordine as ordine_codice_ordine,
        o.prezzo as ordine_prezzo,
        o.spedizione as ordine_spedizione,
        v.prezzo as variante_prezzo
        FROM ordine o
        JOIN compone c ON c.ordine = o.id
        JOIN variante v ON v.id = c.variante
        JOIN prodotto p ON v.prodotto = p.id
        WHERE o.id = ?");
    $statement->bind_param('i', $id_ordine);
    $statement->execute();
    $result = $statement->get_result();
    foreach ($result as $row) {
        $body->setContent("order_id", $id_ordine);
        $body->setContent('variante.image_url', $row['variante_image_url']);
        $body->setContent('variante.id', $row['variante_id']);
        $body->setContent('prodotto.nome', $row['prodotto_nome']);
        $body->setContent('variante.colore', $row['variante_colore']);
        $body->setContent('variante.quantita', $row['variante_quantita']);
        $body->setContent('ordine.spedizione', $row['ordine_spedizione']);
        $body->setContent('ordine.prezzo', $row['ordine_prezzo']);
        $body->setContent('ordine.subtotale', floatval($row['ordine_prezzo']-floatval($row['ordine_spedizione'])));
        $body->setContent('ordine.codice_ordine', $row['ordine_codice_ordine']);
        if(intval($row['variante_is_gift'])) {
            $body->setContent('variante.is_gift', "mdi mdi-gift");
        }
        $body->setContent('prodotto.id', $row['prodotto_id']);
        $body->setContent('variante.prezzo', floatval($row['variante_prezzo']));
        $body->setContent('variante.totale', floatval($row['variante_prezzo'])*intval($row['variante_quantita']));


        $statement = DB::getInstance()->prepare("SELECT * FROM recensione WHERE utente = ? AND prodotto = ? AND ordine = ?");
        $statement->bind_param('iii', $_SESSION['user']['id'], $row['prodotto_id'], $id_ordine);
        $statement->execute();
        $result = $statement->get_result();

        if($result->num_rows > 0) {
            foreach ($result as $row2) {
                $body->setContent("recensione.testo", $row2['commento']);
                $i = 1;
                while ($i <= $row2['stelle']) {
                    $body->setContent("stella_$i", "fa fa-star text-warning");
                    $i++;
                }
                while ($i <= 5) {
                    $body->setContent("stella_$i", "fa fa-star text-secondary");
                    $i++;
                }
            }
            $body->setContent('no_recensioni', 'none');
            $body->setContent('si_recensioni', 'block');
        } else {
            $body->setContent('no_recensioni', 'block');
            $body->setContent('si_recensioni', 'none');
        }
    }

}



$body->setContent("header", $header->get());
$body->setContent("footer", $footer->get());
$body->close();
