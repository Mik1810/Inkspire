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
    session_destroy();
}