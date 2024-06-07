<?php

    session_destroy();
    session_start();

    require "include/config.inc.php";
    require "include/auth.inc.php";

    print_r($_SESSION['user']);

?>