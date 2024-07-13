<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/config.inc.php";
require "include/db.inc.php";
require "include/template2.inc.php";
require "include/auth.inc.php";
require "include/utils.inc.php";

// Risposta per la fetch di AJAX
if(isset($_POST['category'])) {
    $category = $_POST['category'];
    $id_utente = $_SESSION['user']['id'];

    if($category == "Tutti") {
        $statement = DB::getInstance()->prepare("SELECT * FROM reso WHERE utente = ?");
        $statement->bind_param('i', $id_utente);
        $statement->execute();
        $result = $statement->get_result();
        $resi = array();
        foreach ($result as $row) {
            $resi[] = $row;
        }
        echo json_encode($resi);
    } else {
        $statement = DB::getInstance()->prepare("SELECT * FROM reso WHERE utente = ? AND stato = ?");
        $statement->bind_param('is', $id_utente, $category);
        $statement->execute();
        $result = $statement->get_result();
        $resi = array();
        foreach ($result as $row) {
            $resi[] = $row;
        }
        echo json_encode($resi);
    }

    exit;
}

$body = new Template("returned");
$header = new Template("header");
$footer = new Template("footer");


/* Mi devo prendere dall'ordine:
 1. variante.image_url
 2. variante.id
 3. prodotto.nome
 4. variante.colore
 5. variante.quantita
 6. variante.is_gift (mdi mdi-gift)
 7. variante.prezzo
 8. variante.totale
*/
if(!isset($_GET['order_id']) && !isset($_POST['order_id'])) {
    die("Id dell'ordine non specificato!");
}

$id_ordine = $_GET['order_id'] ?? '';
$id_ordine = $_POST['order_id'] ?? $id_ordine;

$statement = DB::getInstance()->prepare(
    "SELECT 
    v.url_immagine as variante_image_url,
    v.id as variante_id,
    v.colore as variante_colore,
    p.nome as prodotto_nome,
    c.quantita as variante_quantita,
    c.is_regalo as variante_is_gift,
    o.spedizione as ordine_spedizione,
    v.prezzo as variante_prezzo
    FROM ordine o
    JOIN compone c ON c.ordine = o.id
    JOIN variante v ON v.id = c.variante
    JOIN prodotto p ON v.prodotto = p.id
    WHERE o.id = ?");
$statement->bind_param('i', $id_ordine);
$statement->execute();
$result = $statement->get_result()->fetch_assoc();

$body->setContent("variante.image_url", $result['variante_image_url']);
$body->setContent("variante.id", $result['variante_id']);
$body->setContent("prodotto.nome", $result['prodotto_nome']);
$body->setContent("variante.colore", $result['variante_colore']);
$body->setContent("variante.quantita", $result['variante_quantita']);
$body->setContent("variante.is_gift", $result['variante_is_gift']);
$body->setContent("variante.prezzo", $result['variante_prezzo']);
$body->setContent("variante.totale", floatval($result['variante_prezzo']) * intval($result['variante_quantita']));
$body->setContent("order_id", $id_ordine);

// Controllo se è già presente una richiesta di reso
$statement = DB::getInstance()->prepare("SELECT * FROM reso WHERE ordine = ?");
$statement->bind_param('i', $id_ordine);
$statement->execute();
$result = $statement->get_result();
if($result->num_rows > 0) {
    try {
        $row = $result->fetch_assoc();
        $body->setContent("no_motivazione", "none");
        $body->setContent("si_motivazione", "block");
        $body->setContent("motivazione.testo", $row['motivazione']);
        $body->setContent("motivazione.stato", $row['stato']);
        $data_richiesta = new DateTime($row['data_richiesta']);
        $body->setContent("motivazione.data", $data_richiesta->format('d/m/Y'));
        switch ($row['stato']) {
            case "In elaborazione":
                $body->setContent("text_stato", "badge badge-warning");
                break;
            case "Accettato":
                $body->setContent("text_stato", "badge badge-success");
                break;
            case "Rifiutato":
                $body->setContent("text_stato", "badge badge-danger");
                break;
        }
    } catch (Exception $e) {
        throw new Exception("Unable to format date!");
    }
}

if(isset($_POST['order_id']) && isset($_POST['motivazione-text'])) {
    // Array ( [order_id] => 2 [motivazione-text] => motivazione )

    $codice = rand(100000, 999999);
    $stato = "In elaborazione";
    $motivazione = $_POST['motivazione-text'];
    $data_richiesta = date('Y-m-d H:i:s');
    $ordine = intval($_POST['order_id']);
    $utente = $_SESSION['user']['id'];

    // Salvo nel database la motivazione
    $statement = DB::getInstance()->prepare("INSERT INTO reso (codice, stato , motivazione, data_richiesta, ordine, utente) VALUES (?, ?, ?, ?, ?, ?)");
    $statement->bind_param('isssii', $codice, $stato, $motivazione, $data_richiesta, $ordine, $utente);
    $statement->execute();

    Header("Location: returned.php?order_id={$_POST['order_id']}");
}

$body->setContent("header", $header->get());
$body->setContent("footer", $footer->get());
$body->close();
