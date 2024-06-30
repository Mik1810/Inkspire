<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "include/config.inc.php";
require "include/db.inc.php";

$mysqli = DB::getInstance();

$response = [];

// categories
$result = $mysqli->query("SELECT nome FROM categorie");
$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}
$response['categories'] = $categories;

// vendors
$result = $mysqli->query("SELECT id, nome FROM venditori");
$vendors = [];
while ($row = $result->fetch_assoc()) {
    $vendors[] = $row;
}
$response['vendors'] = $vendors;

header('Content-Type: application/json');
echo json_encode($response);

?>
