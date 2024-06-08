<?php

require "include/config.inc.php";
require "include/db.inc.php";

$statement = DB::getInstance()->prepare("SELECT variante.colore, variante.url_immagine, variante.prezzo, prodotto.nome FROM variante JOIN prodotto ON variante.prodotto = prodotto.id");
$statement->execute();
$result = $statement->get_result();


$output = '';
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $output .= '<div class="col-sm-6 col-md-4 col-lg-3">';
    $output .= '<div class="box">';
    $output .= '<a href="">';
    $output .= '<div class="img-box">';
    $output .= '<img src="inkspire-html/images/dog1.jpg' . '" alt="">';
    $output .= '</div>';
    $output .= '<div class="detail-box">';
    $output .= '<h6>' . $row['nome'].'-'.$row['colore'] . '</h6>';
    $output .= '<h6>Price <span>' . $row['prezzo'] . '</span></h6>';
    $output .= '</div>';
    $output .= '<div class="new"><span>New</span></div>';
    $output .= '</a>';
    $output .= '</div>';
    $output .= '</div>';
  }
}

echo $output;
?>
