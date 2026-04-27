<?php

// Header
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Begravningsmuseum Online (BMO) - Utforska begravningsseder och bruk från 1800-talet och tidigt 1900-tal">
    <title><?= $title ?? "Begravningsmuseum" ?> | BMO</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="img/favicon.png">
    <!-- Google Fonts preload -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
    <header>
        <div class="site-header">
            <div class="logo">
                <a href="home.php">
                    <h1>BMO</h1>
                    <span>Begravningsmuseum Online</span>
                </a>
            </div>
            <nav>
                <ul>
                    <li><?= navLink("home.php", "Hem", $currentPage) ?></li>
                    <li><?= navLink("objects.php", "Föremål", $currentPage) ?></li>
                    <li><?= navLink("articles.php", "Artiklar", $currentPage) ?></li>
                    <li><?= navLink("about.php", "Om", $currentPage) ?></li>
                    <li><?= navLink("doc.php", "Dokumentation", $currentPage) ?></li>
                </ul>
            </nav>
        </div>
    </header>
    <main id="main-content">