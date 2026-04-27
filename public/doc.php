<?php

// Dokumentation
require "../src/functions.php";
require "../src/database.php";

$db = connectToDatabase();

$baseDir = dirname(__DIR__);
$dbPath = getenv('DB_PATH') ?: ($baseDir . "/db/museum.sqlite");
$sqlFile = getenv('DB_SQL_FILE') ?: ($baseDir . "/db/create_database.sql");

// enkel statistik
$itemCount = 0;
$articleCount = 0;
$categoryCount = 0;
try {
    $itemCount = (int) $db->query("SELECT COUNT(*) FROM items")->fetchColumn();
    $articleCount = (int) $db->query("SELECT COUNT(*) FROM article")->fetchColumn();
    $categoryCount = (int) $db->query("SELECT COUNT(*) FROM category")->fetchColumn();
} catch (Throwable $e) {
    // ok om tom
}

$title = "Dokumentation";
$currentPage = "doc.php";

// header
include "../view/layout/header.php";

// mall
include "../view/template/doc.php";

// footer
include "../view/layout/footer.php";
