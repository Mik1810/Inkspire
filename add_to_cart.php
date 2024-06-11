<?php

session_start();
require "include/config.inc.php";
require "include/db.inc.php";

function add_to_cart($id) {
    // Se non esiste la sessione cart la inizializzo
    if(!isset($_SESSION['cart']['items'])) {
        $_SESSION['cart'] = array();
    }

    $statement = DB::getInstance()->prepare("SELECT prezzo FROM variante WHERE id = ?");
    $statement->bind_param('i', $id);
    $statement->execute();
    $result = $statement->get_result();
    $row = $result->fetch_assoc();

    // Salvo nella sessione il prodotto
    if(!isset($_SESSION['cart']['items'][$id])) {
        $_SESSION['cart']['items'][$id] = 1;
        $_SESSION['cart']['price'] = $row['prezzo'];
    } else {
        $_SESSION['cart']['items'][$id] = $_SESSION['cart']['items'][$id] + 1;
        $_SESSION['cart']['price'] = $_SESSION['cart']['price'] + $row['prezzo'];
    }
    echo json_encode($_SESSION['cart']);
}
function remove_from_cart($id) {
    // Se non esiste la sessione cart la inizializzo
    if(!isset($_SESSION['cart']['items'])) {
        $_SESSION['cart']['items'] = array();
    }

    $statement = DB::getInstance()->prepare("SELECT prezzo FROM variante WHERE id = ?");
    $statement->bind_param('i', $id);
    $statement->execute();
    $result = $statement->get_result();
    $row = $result->fetch_assoc();

    // Salvo nella sessione il prodotto
    if(isset($_SESSION['cart']['items'][$id])) {
        $_SESSION['cart']['items'][$id] = $_SESSION['cart']['items'][$id] - 1;
        $_SESSION['cart']['price'] = $_SESSION['cart']['price'] - $row['prezzo'];
        echo json_encode($_SESSION['cart']);
        if ($_SESSION['cart']['items'][$id] == 0) {
            unset($_SESSION['cart']);
        }
    }

}

//vedo se id e' stato passato e se e' valido
if (isset($_POST['id']) && is_numeric($_POST['id'])) {
    $id = intval($_POST['id']);
} else {
    throw new Exception("Azione non valida");
}

if(isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        add_to_cart($id);
    } else if ($_POST['action'] == 'remove') {
        remove_from_cart($id);
    } else {
        throw new Exception("Azione non valida");
    }
}

?>
