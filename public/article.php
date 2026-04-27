<?php

// Artiklar
require "../src/functions.php";
require "../src/database.php";

$db = connectToDatabase();

// id om enstaka artikel
$articleId = isset($_GET['id']) ? $_GET['id'] : null;

if ($articleId) {
    // hämta en
    $article = getArticleById($db, $articleId);

    // 404 om saknas
    if (!$article) {
        header("HTTP/1.0 404 Not Found");
        $title = "404 Not Found";
        $currentPage = "articles.php";
        include "../view/layout/header.php";
        include "../view/template/404.php";
        include "../view/layout/footer.php";
        exit;
    }

    $title = $article['title'] ?? "Artikel";
    $currentPage = "articles.php";
    include "../view/layout/header.php";
    include "../view/template/article-single.php";
} else {
    // lista alla
    $articles = getAllArticles($db);
    $title = "Artiklar";
    $currentPage = "articles.php";
    include "../view/layout/header.php";
    include "../view/template/articles.php";
}

// footer
include "../view/layout/footer.php";
