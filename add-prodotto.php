<?php
session_start();

require "include/config.inc.php";
require "include/db.inc.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descrizione = $_POST['descrizione'];
    $categoria = $_POST['categoria'];
    $venditore_id = $_POST['venditore_id'];

    $statement = DB::getInstance()->prepare(
        "INSERT INTO prodotto (nome, descrizione, categoria, id_venditore) VALUES (?, ?, ?, ?)"
    );
    $statement->bind_param('sssi', $nome, $descrizione, $categoria, $venditore_id);

    if ($statement->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false]);
    }
    exit;
}
?>
