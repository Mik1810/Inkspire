<?php

    session_start();

    require "include/config.inc.php";
    require "include/auth.inc.php";

    Header("Location: index.php");

?>