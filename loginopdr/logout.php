<?php
include_once "config.php";

session_unset();      // leegt de sessie-variabelen
session_destroy();    // vernietigt de sessie

header('Location: login.php');
exit;
?>