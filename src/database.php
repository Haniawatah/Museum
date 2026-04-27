<?php

// Enkel PDO (SQLite som standard)
function connectToDatabase(): PDO
{
    $baseDir = dirname(__DIR__);

    // välj fil via env, annars bmo.sqlite/museum.sqlite
    $dbFile = getenv('DB_PATH');
    if (!$dbFile) {
        $bmo = $baseDir . "/db/bmo.sqlite";
        $museum = $baseDir . "/db/museum.sqlite";
        $dbFile = file_exists($bmo) ? $bmo : $museum;
    }

    $sqlFile = getenv('DB_SQL_FILE') ?: ($baseDir . "/db/create_database.sql");

    $firstTime = !file_exists($dbFile);
    if (!is_dir(dirname($dbFile))) {
        mkdir(dirname($dbFile), 0777, true);
    }

    $db = new PDO("sqlite:" . $dbFile);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec("PRAGMA foreign_keys = ON;");

    if ($firstTime && file_exists($sqlFile)) {
        $db->exec(file_get_contents($sqlFile));
    }

    // skapa schema om saknas
    try {
        $db->query("SELECT 1 FROM category LIMIT 1");
    } catch (Throwable $e) {
        if (file_exists($sqlFile)) {
            $db->exec(file_get_contents($sqlFile));
        }
    }

    return $db;
}

// hämta alla föremål
function getAllObjects(PDO $db): array
{
    $sql = "SELECT i.id, i.title AS title, i.description, i.image, i.category_id, c.name as category_name
            FROM items i
            LEFT JOIN category c ON i.category_id = c.id";
    $stmt = $db->query($sql);
    return $stmt->fetchAll();
}

// hämta ett föremål
function getObjectById(PDO $db, int $id): array
{
    $sql = "SELECT i.id, i.title AS title, i.description, i.image, i.category_id, c.name as category_name
            FROM items i
            LEFT JOIN category c ON i.category_id = c.id
            WHERE i.id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch() ?: [];
}

// hämta alla artiklar
function getAllArticles(PDO $db): array
{
    $sql = "SELECT a.*, i.title as object_title
            FROM article a
            LEFT JOIN items i ON a.related_object_id = i.id";
    $stmt = $db->query($sql);
    return $stmt->fetchAll();
}

// hämta en artikel
function getArticleById(PDO $db, $id): array
{
    $sql = "SELECT a.*, i.title as object_title, i.image as object_image
            FROM article a
            LEFT JOIN items i ON a.related_object_id = i.id
            WHERE a.id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":id", (int) $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch() ?: [];
}

// hämta kategorier
function getAllCategories(PDO $db): array
{
    $stmt = $db->query("SELECT * FROM category");
    return $stmt->fetchAll();
}

// relaterade artiklar
function getRelatedArticles(PDO $db, int $objectId): array
{
    $sql = "SELECT * FROM article WHERE related_object_id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":id", $objectId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
