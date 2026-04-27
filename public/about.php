<?php

// Om-sidan
require "../src/functions.php";
require "../src/database.php";

$db = connectToDatabase();

// enkel statistik
$itemCount = (int) $db->query("SELECT COUNT(*) FROM items")->fetchColumn();
$articleCount = (int) $db->query("SELECT COUNT(*) FROM article")->fetchColumn();
$categoryCount = (int) $db->query("SELECT COUNT(*) FROM category")->fetchColumn();

// kategorier + sista föremål
$categories = getAllCategories($db);
$latestItem = $db->query("SELECT * FROM items ORDER BY id DESC LIMIT 1")->fetch();
$featuredImage = $latestItem['image'] ?? null;
$featuredTitle = $latestItem['title'] ?? '';

// sida
$title = "Om";
$currentPage = "about.php";

// hämta "Om BMO" från DB (enkelt fallback-flöde)
$aboutHtml = null;
try {
    $stmt = $db->prepare("SELECT content FROM article WHERE title = :t ORDER BY id DESC LIMIT 1");
    $stmt->execute([':t' => 'Om BMO']);
    $row = $stmt->fetch();
    if ($row && !empty($row['content'])) {
        $aboutHtml = $row['content'];
    }
    if (!$aboutHtml) {
        $row = $db->query("SELECT content FROM article WHERE title LIKE 'Om %' ORDER BY created DESC, id DESC LIMIT 1")->fetch();
        if ($row && !empty($row['content'])) {
            $aboutHtml = $row['content'];
        }
    }
    if (!$aboutHtml) {
        $row = $db->query("SELECT content FROM article WHERE content IS NOT NULL AND trim(content) <> '' ORDER BY created DESC, id DESC LIMIT 1")->fetch();
        if ($row && !empty($row['content'])) {
            $aboutHtml = $row['content'];
        }
    }
} catch (Throwable $e) {
    // tyst fallback
}

// header
include "../view/layout/header.php";

// mall
include "../view/template/about.php";

// footer
include "../view/layout/footer.php";
