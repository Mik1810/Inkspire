<?php

    session_start();

    
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $descrizione = $_POST['descrizione'];
    
        $statement = DB::getInstance()->prepare(
            "UPDATE prodotto SET nome = ?, descrizione = ? WHERE id = ?"
        );
        $statement->bind_param('ssi', $nome, $descrizione, $id);
    
        if ($statement->execute()) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false]);
        }
        exit;
    }
                                           
    $body = new Template("prodotti-admin");

    $statement = DB::getInstance()->prepare(
        "SELECT id, nome, descrizione, categoria
        FROM prodotto 
        ORDER BY prodotto.nome
        ");

    $statement->execute();
    $result = $statement->get_result();

    if($result->num_rows > 0)  {
        for($i = 0; $i < $result->num_rows; $i++) {
            $row = $result->fetch_assoc();
            $body->setContent("nome", $row['nome']);
            $body->setContent("descrizione",  $row['descrizione']);
            $body->setContent("categoria", $row['categoria']);
            $body->setContent("id", $row['id']);
        }
    }


    $body->close();

   // echo print_r($_SESSION);


?>