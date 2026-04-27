<?php

// Föremål (lista)
require "../src/functions.php";
require "../src/database.php";

// db
$db = connectToDatabase();

// alla + kategorier
$objects = getAllObjects($db);
$categories = getAllCategories($db);

// enkel filtrering
$filterCategory = isset($_GET['category']) ? (int)$_GET['category'] : null;
if ($filterCategory) {
    $objects = array_filter($objects, function ($object) use ($filterCategory) {
        return $object['category_id'] == $filterCategory;
    });
}

// sida
$title = "Museiföremål";
$currentPage = "objects.php";

// render
include "../view/layout/header.php";
include "../view/template/objects.php";
include "../view/layout/footer.php";
