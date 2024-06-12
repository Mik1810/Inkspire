<?php
    session_start();

    require "include/config.inc.php";
    require "include/db.inc.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = $_POST['id'];

        
        $statement = DB::getInstance()->prepare(
            "DELETE FROM prodotto WHERE id = ?"
        );
        $statement->bind_param('i', $id);

        if ($statement->execute()) {
            
            echo json_encode(["success" => true]);
        } else {
            
            echo json_encode(["success" => false]);
        }
        exit;
    }
?>
