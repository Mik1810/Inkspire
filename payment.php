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

// Una persona per entrare qui deve essere per forza loggata, quindi prima di
// farlo entrare qui devo reindirizzarla al login nel caso in cui non sia loggata

if(isset($_POST['buy']) ) {

    $id_indirizzo = $_POST['address_id'];

    /*
     * Array ( [nome_cognome] => Michael Piccirilli
     *         [numero_carta] => 1234 5678 9012 3456
     *         [data_di_scadenza] => 12/25
     *         [cvv] => 123
     *         [buy] =>
     *       )
     */
    print_r($_SESSION);
    
    $nome = $_SESSION['user']['nome'];
    $cognome = $_SESSION['user']['cognome'];

     /* Possibili problemi: IL codice ordine potrebbe esistere e potrebbe non riuscire la query di inserimento
     * ma con una probabilità piccolissima
     * Possibili problemi: Dovrei salvare il metodo di pagamento nella relativa tabella se l'utente
     * sceglie di salvare con una select la carta
     */

    // 1. Mi prendo l'id dell'utente dato il nome e il cognome della persona salvata in sessione
    $statement = DB::getInstance()->prepare("SELECT id FROM utente WHERE nome = ? AND cognome = ?");
    $statement->bind_param('ss', $nome, $cognome);
    $statement->execute();
    $id_utente = $statement->get_result()->fetch_assoc()['id'];

    // 2. Genero un codice ordine randomico di 6 cifre numeriche
    $codice_ordine = rand(100000, 999999);

    // 3. Lo stato iniziale è "In elaborazione"
    $stato = "In elaborazione";

    // 4. La data di emissione è la data attuale
    $data_emissione = date('Y-m-d H:i:s');

    // 5. Mi prendo l'id del metodo di pagamento dato il nome e il cognome della persona salvata in sessione
    $statement = DB::getInstance()->prepare("SELECT id FROM metodo_di_pagamento WHERE nome_titolare = ? AND cognome_titolare = ?");
    $statement->bind_param('ss', $nome, $cognome);
    $statement->execute();
    $id_metodo_di_pagamento = $statement->get_result()->fetch_assoc()['id'];

    // 6. Devo calcolare il prezzo totale dell'ordine
    $prezzo = floatval($_SESSION['cart']['price']) + floatval($_SESSION['cart']['shipping']);
    $spedizione = floatval($_SESSION['cart']['shipping']);

    // 7. Ora devo salvare l'ordine
    $statement = DB::getInstance()->prepare(
        "INSERT INTO ordine (codice_ordine, stato, data_emissione, prezzo, spedizione, id_indirizzo, id_metodo_di_pagamento, id_utente) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $statement->bind_param('issddiii', $codice_ordine, $stato, $data_emissione, $prezzo, $spedizione, $id_indirizzo, $id_metodo_di_pagamento, $id_utente);
    $statement->execute();

    // 8. Mi prendo l'id dell'ordine appena inserito
    $id_ordine = $statement->insert_id;

    /*
     * Array (
     *      [user] => Array (
     *                      [id] => 2
     *                      [email] => michael@example.com
     *                      [nome] => Michael
     *                      [cognome] => Piccirilli
     *                      [service] => Array (
     *                                      [logged-in.php] => 1
     *                                   )
     *                    )
     *       [login_time] => 1719665114
     *       [cart] => Array (
     *                     [items] => Array (
     *                                    [18] => Array (
     *                                               [quantity] => 1
     *                                               [is_regalo] => 0
     *                                               )
     *                                     [4] => Array (
     *                                               [quantity] => 2
     *                                               [is_regalo] => 0
     *                                                )
     *                                       )
     *                      [price] => 18.97
     *                      [shipping] => 2
     *                   )
     *     )
     * */

    // 9. Ora devo salvare i prodotti dell'ordine dentro compone
    $cart = $_SESSION['cart']['items'];
    // compone(id, ordine, variante, quantita, is_regalo)
    foreach($cart as $id => $item) {
        $statement = DB::getInstance()->prepare(
            "INSERT INTO compone (ordine, variante, quantita, is_regalo) VALUES (?, ?, ?, ?)");
        $statement->bind_param('iiii', $id_ordine, $id, $item['quantity'], $item['is_regalo']);
        $statement->execute();
    }

    // 10. Ora devo ripulire il carrello e reindirizzare l'utente alla pagina di successo
    unset($_SESSION['cart']);
    $statement = DB::getInstance()->prepare("DELETE FROM carrello WHERE id_utente = ?");
    $statement->bind_param('i', $id_utente);
    $statement->execute();

    Header("Location: order-summary.php?order_id=".$id_ordine);
}

$body = new Template("payment");

$body->setContent("address_id", $_GET['address_id']);


if(isset($_SESSION['user']['nome']) && isset($_SESSION['user']['cognome'])){
    $statement = DB::getInstance()->prepare("SELECT * FROM metodo_di_pagamento WHERE nome_titolare = ? AND cognome_titolare = ?");
    $statement->bind_param('ss', $_SESSION['user']['nome'], $_SESSION['user']['cognome']);
    $statement->execute();
    $result = $statement->get_result();

    $nome_titolare = "";
    $cognome_titolare = "";
    $numero_carta = "";
    $scadenza = "";
    $cvv = "";

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nome_titolare = $row['nome_titolare'];
        $cognome_titolare = $row['cognome_titolare'];
        $numero_carta = $row['numero_carta'];
        $scadenza = $row['scadenza'];
        $cvv = $row['CVV'];
        $date = DateTime::createFromFormat('Y-m-d', $scadenza);

        $scadenza = $date->format('m/y');

        $formattedString = chunk_split($numero_carta, 4, ' ');

        $numero_carta = trim($formattedString);

    }

    $body->setContent("data_di_scadenza", $scadenza);
    $body->setContent("cvv", $cvv);
    $body->setContent("numero_carta", $numero_carta);
    $body->setContent("nome_cognome", $nome_titolare." ".$cognome_titolare);

}



$body->close();
