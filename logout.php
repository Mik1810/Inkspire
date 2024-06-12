<?php

    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/cart.inc.php";

    session_start();
    save_cart();
    Header("Location: index.php");

?>