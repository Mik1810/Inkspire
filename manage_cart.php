<?php

session_start();
require "include/config.inc.php";
require "include/db.inc.php";

function increase_cart($id, $is_regalo, $quantity) {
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
    if(!isset($_SESSION['cart']['items'][$id]['quantity'])) {
        $_SESSION['cart']['items'][$id]['quantity'] = $quantity;
        $_SESSION['cart']['items'][$id]['is_regalo'] = $is_regalo;

    } else {
        $_SESSION['cart']['items'][$id]['quantity'] = $_SESSION['cart']['items'][$id]['quantity'] + $quantity;
        if($_SESSION['cart']['items'][$id]['is_regalo'] === 0 && $is_regalo) {
            $_SESSION['cart']['items'][$id]['is_regalo'] = 1;
        }
    }

    if (!isset($_SESSION['cart']['price'])) {
        $_SESSION['cart']['price'] = round($row['prezzo']*$quantity, 2);
    } else {
        $_SESSION['cart']['price'] = round($_SESSION['cart']['price'] + $row['prezzo']*$quantity, 2);
    }
    echo json_encode($_SESSION['cart']);
}
function decrease_cart($id, $is_regalo) {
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
    if(isset($_SESSION['cart']['items'][$id]['quantity'])) {
        $_SESSION['cart']['items'][$id]['quantity'] = $_SESSION['cart']['items'][$id]['quantity'] - 1;
        $_SESSION['cart']['price'] = round($_SESSION['cart']['price'] - $row['prezzo'], 2);

        if($_SESSION['cart']['items'][$id]['is_regalo'] === false && $is_regalo) {
            $_SESSION['cart']['items'][$id]['is_regalo'] = 1;
        }

        echo json_encode($_SESSION['cart']);
        if ($_SESSION['cart']['items'][$id]['quantity'] === 0) {
            unset($_SESSION['cart']['items'][$id]);
        }
        if(empty($_SESSION['cart']['items'])) {
            unset($_SESSION['cart']);
        }
    }

}

function remove_from_cart($id)
{
    if (isset($_SESSION['cart']['items'][$id])) {
        $statement = DB::getInstance()->prepare("SELECT prezzo FROM variante WHERE id = ?");
        $statement->bind_param('i', $id);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();

        // Tolgo dal prezzo totale il prezzo del prodotto per la sua quantità
        $_SESSION['cart']['price'] = round($_SESSION['cart']['price'] - $row['prezzo']*$_SESSION['cart']['items'][$id]['quantity'], 2);

        // Tolgo il prodotto dagli items del carrello
        unset($_SESSION['cart']['items'][$id]);

        if(empty($_SESSION['cart']['items'])) {
            unset($_SESSION['cart']);
            echo json_encode(array());
            return;
        }
    }
    echo json_encode($_SESSION['cart']);
}

function save_shipping() {
    if(intval($_POST['shipping']) == 1) {
        $_SESSION['cart']['shipping'] = 2;
    } elseif (intval($_POST['shipping']) == 2) {
        $_SESSION['cart']['shipping'] = 5;
    }
    echo json_encode($_SESSION['cart']);
}

//vedo se id e' stato passato e se e' valido
if (isset($_POST['id']) && is_numeric($_POST['id'])) {
    $id = intval($_POST['id']);
}

if(isset($_POST['action']) ) {
    if ($_POST['action'] == 'increase') {
        if(isset($_POST['is_regalo'])){
            $is_regalo = intval($_POST['is_regalo']);
            increase_cart($id, $is_regalo, intval($_POST['quantity']));
        } else if(isset($_SESSION['cart']['items'][$id]['is_regalo'])) {
            increase_cart($id, $_SESSION['cart']['items'][$id]['is_regalo'], intval($_POST['quantity']));
        } else {
            throw new Exception("Azione non valida");
        }
    } else if ($_POST['action'] == 'decrease') {
        if(isset($_POST['is_regalo'])){
            $is_regalo = intval($_POST['is_regalo']);
            decrease_cart($id, $is_regalo);
        } else if(isset($_SESSION['cart']['items'][$id]['is_regalo'])) {
            decrease_cart($id, $_SESSION['cart']['items'][$id]['is_regalo']);
        } else {
            throw new Exception("Azione non valida");
        }
    } else if($_POST['action'] == 'remove') {
        remove_from_cart($id);
    } else if($_POST['action'] == 'shipping') {
        save_shipping();
    }else {
        throw new Exception("Azione non valida");
    }
}

