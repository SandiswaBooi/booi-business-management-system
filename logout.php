<?php

session_start();

$_SESSION = array();

session_destroy();

header("Location: /Business%20Management%20and%20Invoicing%20System/login.php");
exit();

?> 