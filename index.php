<?php

// Redirect to /public
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$basePath = dirname($_SERVER['PHP_SELF']);
$redirectUrl = "$protocol://$host$basePath/public/home.php";

header("Location: $redirectUrl");
exit;
