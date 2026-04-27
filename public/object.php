<?php

/**
 * Single object page controller - visar ett föremål
 */

// inkludera funktioner och databas
require "../src/functions.php";
require "../src/database.php";

// kräver id
if (!isset($_GET['id'])) {
    header("Location: objects.php");
    exit;
}

$id = (int)$_GET['id'];

// db
$db = connectToDatabase();

// hämta föremål
$object = getObjectById($db, $id);

// om saknas -> lista
if (!$object) {
    header("Location: objects.php");
    exit;
}

// relaterade artiklar
$relatedArticles = getRelatedArticles($db, $id);

// sida
$title = $object['title'];
$currentPage = "objects.php";

// render
include "../view/layout/header.php";
include "../view/template/object.php";
include "../view/layout/footer.php";
