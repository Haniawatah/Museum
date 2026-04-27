<?php

// Initiera databasen (SQLite/MySQL)
header('Content-Type: text/html');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Initialization</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; line-height: 1.6; }
        pre { background: #f5f5f5; padding: 15px; border-radius: 4px; overflow: auto; }
        .success { color: green; }
        .error { color: red; }
        .query { color: blue; }
        .btn { display:inline-block; padding:10px 14px; background:#0078d4; color:#fff; text-decoration:none; border-radius:4px; }
    </style>
</head>
<body>
    <h1>Database Initialization</h1>

<?php
$driver = getenv('DB_DRIVER') ?: 'sqlite';
$baseDir = dirname(__DIR__);
$sqlFile = getenv('DB_SQL_FILE') ?: ($baseDir . "/db/create_database.sql");

// visa knapp om GET
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p>SQL-file: <strong>" . htmlspecialchars($sqlFile) . "</strong></p>";
    echo "<p>Tryck knappen för att återställa databasen från create_database.sql.</p>";
    echo '<form method="post"><button type="submit" name="reset" class="btn">Reset database</button></form>';
    echo '<p><a href="index.php">Avbryt</a></p>';
    exit;
}

// POST: kör
try {
    if (!file_exists($sqlFile)) {
        echo "<p class='error'>SQL file not found: $sqlFile</p>";
        exit;
    }

    if ($driver === 'mysql') {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $dbname = getenv('DB_DATABASE') ?: 'museum';
        $user = getenv('DB_USERNAME') ?: 'root';
        $pass = getenv('DB_PASSWORD') ?: '';
        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";

        $db = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        echo "<p class='success'>Connected to MySQL database.</p>";

        // Best-effort reset of known tables (optional)
        try {
            $db->exec("SET FOREIGN_KEY_CHECKS=0;
                       DROP TABLE IF EXISTS article, items, category;
                       SET FOREIGN_KEY_CHECKS=1;");
            echo "<p class='success'>Dropped existing tables (if any).</p>";
        } catch (PDOException $e) {
            echo "<p class='error'>Drop tables warning: " . htmlspecialchars($e->getMessage()) . "</p>";
        }

        // Execute SQL
        $sql = file_get_contents($sqlFile);
        $statements = array_filter(array_map('trim', preg_split('/;(\R|$)/', $sql)));
        $db->exec("SET FOREIGN_KEY_CHECKS=0;");
        foreach ($statements as $stmt) {
            if ($stmt === '' || preg_match('/^--|^\/\*/', $stmt)) {
                continue;
            }
            $db->exec($stmt);
        }
        $db->exec("SET FOREIGN_KEY_CHECKS=1;");

        $catCount = tableCount($db, 'category');
        $objCount = tableCount($db, 'items');
        $artCount = tableCount($db, 'article');

        echo "<h3>Results:</h3>";
        echo "<ul>";
        echo "<li><strong>Categories:</strong> $catCount records</li>";
        echo "<li><strong>Objects:</strong> $objCount records</li>";
        echo "<li><strong>Articles:</strong> $artCount records</li>";
        echo "</ul>";

        echo "<p class='success'>MySQL database has been initialized.</p>";
    } else {
        // SQLite
        $dbFile = getenv('DB_PATH') ?: ($baseDir . "/db/museum.sqlite");

        if (file_exists($dbFile)) {
            unlink($dbFile);
            echo "<p class='success'>Removed existing SQLite database file.</p>";
        }

        $db = new PDO("sqlite:$dbFile");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->exec("PRAGMA foreign_keys = ON;");
        echo "<p class='success'>Created new SQLite database.</p>";

        $sql = file_get_contents($sqlFile);
        $db->exec($sql);

        $catCount = $db->query("SELECT COUNT(*) FROM category")->fetchColumn();
        $objCount = $db->query("SELECT COUNT(*) FROM items")->fetchColumn();
        $artCount = $db->query("SELECT COUNT(*) FROM article")->fetchColumn();

        echo "<h3>Results:</h3>";
        echo "<ul>";
        echo "<li><strong>Categories:</strong> $catCount records</li>";
        echo "<li><strong>Objects:</strong> $objCount records</li>";
        echo "<li><strong>Articles:</strong> $artCount records</li>";
        echo "</ul>";

        echo "<p class='success'>SQLite database has been initialized.</p>";
    }
} catch (PDOException $e) {
    echo "<p class='error'>Database initialization error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

function tableCount(PDO $db, string $table): int
{
    // enkel count helper
    try {
        return (int) $db->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}
?>

    <p><a href="index.php">Return to homepage</a></p>
</body>
</html>