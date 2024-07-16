<?php

function save_cart(): void
{
    if (isset($_SESSION['user'])) {
        if (isset($_SESSION['cart']['items'])) {
            $statement = DB::getInstance()->prepare("DELETE FROM carrello WHERE id_utente = ?");
            $statement->bind_param('i', $_SESSION['user']['id']);
            $statement->execute();
            foreach ($_SESSION['cart']['items'] as $id_variante => $item) {

                $statement = DB::getInstance()->prepare("
                            INSERT INTO carrello(id_variante, id_utente, quantita, is_regalo) 
                            VALUES(?, ?, ?, ?)");
                $statement->bind_param('iiii', $id_variante, $_SESSION['user']['id'], $item['quantity'], $item['is_regalo']);
                $statement->execute();
            }
        }
    }
}

function save_wishlist(): void
{
    if (isset($_SESSION['user'])) {
        if (isset($_SESSION['wishlist'])) {
            $statement = DB::getInstance()->prepare("DELETE FROM wishlist WHERE id_utente = ?");
            $statement->bind_param('i', $_SESSION['user']['id']);
            $statement->execute();
            foreach ($_SESSION['wishlist'] as $id_variante => $nothing) {

                $statement = DB::getInstance()->prepare("
                            INSERT INTO wishlist(id_variante, id_utente) 
                            VALUES(?, ?)");
                $statement->bind_param('ii', $id_variante, $_SESSION['user']['id']);
                $statement->execute();
            }
        }
    }
}