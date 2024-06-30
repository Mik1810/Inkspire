<?php

    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/cart.inc.php";

    session_start();
    save_cart();
    session_destroy();
    Header("Location: index.php");

?>