<?php

// Hem
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ladda hjälp + db
require "../src/functions.php";
require "../src/database.php";

// koppla db
$db = connectToDatabase();

// hämta 3 st
$featuredObjects = array_slice(getAllObjects($db), 0, 3);
$featuredArticles = array_slice(getAllArticles($db), 0, 3);

// titel och sida
$title = "Hem";
$currentPage = "home.php";

// header
include "../view/layout/header.php";

// innehåll
include "../view/template/home.php";

// footer
include "../view/layout/footer.php";
