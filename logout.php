<?php

    require "include/config.inc.php";
    require "include/db.inc.php";
    require "include/cart_wishlist.inc.php";

    session_start();
    save_cart();
    save_wishlist();
    session_destroy();
    Header("Location: index.php");

?>