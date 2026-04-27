<?php
// Skapa db/captions.json från db/bildtexter.md + public/img
$mdFile = __DIR__ . '/../db/bildtexter.md';
$imgDir = __DIR__ . '/img';
$capsFile = __DIR__ . '/../db/captions.json';

function readCaptionsFromMd($mdFile)
{
    if (!file_exists($mdFile)) {
        return [];
    }
    $mdContent = file_get_contents($mdFile);
    // hitta "Bildtexter"-delen
    $pos = stripos($mdContent, "Bildtexter");
    if ($pos !== false) {
        $mdContent = substr($mdContent, $pos + strlen("Bildtexter"));
    }
    // dela i stycken
    $parts = preg_split('/\R\R+/', trim($mdContent));
    $captions = [];
    foreach ($parts as $p) {
        $p = trim($p);
        // hoppa över tomt och rubriker
        if ($p === '' || preg_match('/^[-=#\s]+$/', $p)) {
            continue;
        }
        // hoppa över länkar
        if (preg_match('/^https?:\/\//i', $p)) {
            continue;
        }
        $captions[] = $p;
    }
    return $captions;
}

function listImages($imgDir)
{
    if (!is_dir($imgDir)) {
        return [];
    }
    $files = array_values(array_filter(scandir($imgDir), function ($f) use ($imgDir) {
        return !in_array($f, ['.', '..']) && preg_match('/\.(jpg|jpeg|png|gif)$/i', $f);
    }));
    // naturlig sortering
    natcasesort($files);
    return array_values($files);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    // bygg map från post
    $posted = $_POST['caption'] ?? [];
    $normalized = [];
    foreach ($posted as $file => $captionText) {
        $file = trim($file);
        $captionText = trim($captionText);
        if ($captionText !== '') {
            // tillåt JSON-objekt
            $maybeJson = json_decode($captionText, true);
            if (json_last_error() === 0 && is_array($maybeJson) && isset($maybeJson['caption'])) {
                $normalized[strtolower($file)] = $maybeJson;
            } else {
                $normalized[strtolower($file)] = $captionText;
            }
        }
    }
    file_put_contents($capsFile, json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $saved = true;
}

$captions = readCaptionsFromMd($mdFile);
$images = listImages($imgDir);

// enkel matchning: nyckelord i filnamn, annars indexvis
$suggested = [];

// normalisera text
$normalize = function ($s) {
    $s = mb_strtolower($s, 'UTF-8');
    $s = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $s);
    $s = preg_replace('/\s+/', ' ', $s);
    return trim($s);
};

// bygg nyckelord
$captionKeywords = [];
foreach ($captions as $idx => $cap) {
    $norm = $normalize($cap);
    $words = explode(' ', $norm);
    $keywords = array_values(array_filter($words, function ($w) {
        return mb_strlen($w, 'UTF-8') >= 4;
    }));
    $captionKeywords[$idx] = $keywords;
}

// markera använda
$assignedCaptionIndex = [];

// poängsätt per filnamn
foreach ($images as $img) {
    $imgBase = strtolower(pathinfo($img, PATHINFO_FILENAME));
    $bestScore = 0;
    $bestIdx = null;
    foreach ($captionKeywords as $cidx => $keywords) {
        if (in_array($cidx, $assignedCaptionIndex, true)) {
            continue;
        }
        $score = 0;
        foreach ($keywords as $kw) {
            if ($kw !== '' && mb_stripos($imgBase, $kw) !== false) {
                $score += 2;
            }
            if ($kw !== '' && mb_stripos($captions[$cidx], $kw) !== false) {
                $score += 0.5;
            }
        }
        if ($score > $bestScore) {
            $bestScore = $score;
            $bestIdx = $cidx;
        }
    }
    if ($bestIdx !== null && $bestScore > 0) {
        $suggested[$img] = $captions[$bestIdx];
        $assignedCaptionIndex[] = $bestIdx;
    } else {
        $suggested[$img] = null;
    }
}

// fyll resten i ordning
$remainingCaptions = [];
foreach ($captions as $i => $c) {
    if (!in_array($i, $assignedCaptionIndex, true)) {
        $remainingCaptions[] = $c;
    }
}
$ri = 0;
foreach ($suggested as $img => $cap) {
    if ($cap === null) {
        $suggested[$img] = $remainingCaptions[$ri] ?? '';
        $ri++;
    }
}

// Om det finns fler bildtexter än bilder, ignorera överskjutande
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Update captions</title><style>body{font-family:Arial,Helvetica,sans-serif;max-width:900px;margin:20px} textarea{width:100%;height:60px}</style></head>
<body>
    <h1>Generate captions.json</h1>
    <?php if (!empty($saved)) : ?>
        <p style="color:green">Saved to db/captions.json</p>
    <?php endif; ?>
    <p>Images found: <strong><?= count($images) ?></strong>, captions found: <strong><?= count($captions) ?></strong>.</p>
    <form method="post">
        <p>Review/edit captions. Empty ones will be skipped.</p>
        <?php foreach ($suggested as $file => $cap) : ?>
            <div style="margin-bottom:12px">
                <strong><?= htmlspecialchars($file) ?></strong><br>
                <textarea name="caption[<?= htmlspecialchars($file) ?>]"><?= htmlspecialchars($cap) ?></textarea>
            </div>
        <?php endforeach; ?>
        <button type="submit" name="save">Save captions to db/captions.json</button>
    </form>
    <p><a href="index.php">Back to site</a></p>
</body>
</html>
