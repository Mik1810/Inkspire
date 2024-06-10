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
        "WITH first_variants AS (
          SELECT 
              variante.prodotto, 
              variante.url_immagine, 
              variante.prezzo,
              ROW_NUMBER() OVER (PARTITION BY variante.prodotto ORDER BY variante.colore) AS rn
          FROM 
              variante
      )
      SELECT 
          prodotto.id
          prodotto.nome AS nome, 
          fv.url_immagine AS url_immagine, 
          fv.prezzo AS prezzo
      FROM 
          prodotto
      JOIN 
          first_variants fv ON prodotto.id = fv.prodotto
      WHERE 
          fv.rn = 1
      ORDER BY 
          prodotto.nome, fv.colore
                LIMIT ?, ?");


$statement->bind_param('ii', $start, $offset);

$statement->execute();
$result = $statement->get_result();

$output = '';
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        //print_r($row);
        $output .= '<div class="col-sm-6 col-md-4 col-lg-3">';
        $output .= '<div class="box">';
        $output .= '<a href="detail.php?id="'. $row['id'] . '">';
        $output .= '<div class="img-box">';
        $output .= '<img src="inkspire-html/images/' . $row['url_immagine'] . '" alt="">';
        $output .= '</div>';
        $output .= '<div class="detail-box">';
        $output .= '<h6>' . $row['nome'] . '-' . $row['colore'] . '</h6>';
        $output .= '<h6>Price <span>' . $row['prezzo'] . '</span></h6>';
        $output .= '</div>';
        $output .= '<div class="new"><span>New</span></div>';
        $output .= '</a>';
        $output .= '</div>';
        $output .= '</div>';
    }
} else {
    
    $output = '';
}

echo $output;
?>
