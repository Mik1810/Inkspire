<?php

    session_start();

    
    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/template2.inc.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $descrizione = $_POST['descrizione'];
        $categoria = $_POST['categoria'];
        $venditore_id = $_POST['venditore_id'];
    
        $statement = DB::getInstance()->prepare(
            "UPDATE prodotto SET nome = ?, descrizione = ?, categoria = ?, id_venditore = ? WHERE id = ?"
        );
        $statement->bind_param('sssii', $nome, $descrizione, $categoria, $venditore_id, $id);
    
        if ($statement->execute()) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false]);
        }
        exit;
    }
                                           
    $body = new Template("prodotti-admin");

    $statement = DB::getInstance()->prepare(
        "SELECT id, nome, descrizione, categoria, id_venditore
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
            $body->setContent("id_venditore", $row['id_venditore']);
            $statement_venditore = DB::getInstance()->prepare(
                "SELECT nome AS nome_venditore
                FROM venditore 
                WHERE id = ?"
            );
            $statement_venditore->bind_param('i', $row['id_venditore']);
            $statement_venditore->execute();
            $result_venditore = $statement_venditore->get_result();
            if($result_venditore->num_rows > 0)  {
                $row_venditore = $result_venditore->fetch_assoc();
                $body->setContent("venditore", $row_venditore['nome_venditore']);
            }
        }
    }

    $statement_categorie = DB::getInstance()->prepare(
        "SELECT nome FROM categoria"
    );
$statement_categorie->execute();
$result_categorie = $statement_categorie->get_result();
$categorie_options = "";
if($result_categorie->num_rows > 0) {
    for($i = 0; $i < $result_categorie->num_rows; $i++) {
        $row_categoria = $result_categorie->fetch_assoc();
        $categoria_nome = $row_categoria['nome'];
        $categorie_options .= "<option value='$categoria_nome'>$categoria_nome</option>";
    }
}
$body->setContent("foreach_categorie", $categorie_options);

$statement_venditori = DB::getInstance()->prepare(
    "SELECT id, nome FROM venditore"
);
$statement_venditori->execute();
$result_venditori = $statement_venditori->get_result();
$venditori_options = "";
if($result_venditori->num_rows > 0) {
    for($i = 0; $i < $result_venditori->num_rows; $i++){
        $row_venditore = $result_venditori->fetch_assoc();
        $venditore_id = $row_venditore['id'];
        $venditore_nome = $row_venditore['nome'];
        $venditori_options .= "<option value='$venditore_id'>$venditore_nome</option>";
    }
}
$body->setContent("foreach_venditori", $venditori_options);






    $body->close();

   // echo print_r($_SESSION);


?>