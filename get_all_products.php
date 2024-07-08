<?php

require "include/config.inc.php";
require "include/db.inc.php";

//vedo se start e' stato passato e se e' valido
if (isset($_POST['page']) && is_numeric($_POST['page'])) {
    $page = intval($_POST['page']); // to be sure
} else {
    echo "Errore: parametro start non valido.";
    exit;
}

$offset = 8; // max prodotti caricati per volta
$start = $page*$offset;

$statement = DB::getInstance()->prepare(
        "SELECT variante.id as id_variante, 
       variante.colore, 
       variante.url_immagine, 
       variante.prezzo, 
       prodotto.nome, 
       prodotto.id,
       promozione.prezzo_nuovo
        FROM variante 
        JOIN prodotto ON variante.prodotto = prodotto.id 
        LEFT JOIN promozione ON variante.prodotto = promozione.prodotto
        ORDER BY prodotto.nome, variante.colore
                LIMIT ?, ?");


$statement->bind_param('ii', $start, $offset);

$statement->execute();
$result = $statement->get_result();

$output = '';
if ($result->num_rows > 0) {
    $response = array();
    while ($row = $result->fetch_assoc()) {
        $response[] = $row;
    }
    echo json_encode($response);
} else {
    
    $output = '';
}

echo $output;
