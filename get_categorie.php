<?php
require_once "include/config.inc.php";
require_once "include/db.inc.php";

$statement = DB::getInstance()->prepare("SELECT id, nome FROM categoria");
$statement->execute();
$result = $statement->get_result();

$options = "";
while ($categoria = $result->fetch_assoc()) {
    $options .= '<option value="' . $categoria['id'] . '">' . $categoria['nome'] . '</option>';
}

echo $options;
?>
