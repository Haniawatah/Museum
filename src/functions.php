<?php

// Små hjälpfunktioner: bilder, bildtexter, utdrag, nav.

/**
 * Skapar img/figure
 */
function generateImage($src, $alt, $class = ""): string
{
    $transparent1x1 = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==';

    if (!$src) {
        $altEsc = htmlspecialchars($alt ?? '', ENT_QUOTES, 'UTF-8');
        $classAttr = $class ? ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"' : '';
        return "<img src=\"$transparent1x1\" alt=\"$altEsc\"$classAttr loading=\"lazy\">";
    }

    $resolved = resolveImageUrl($src);
    $useUrl = $resolved['url'] ?? $transparent1x1;

    if (getenv('DB_DEV') === '1' && !preg_match('#^data:#', $useUrl)) {
        $useUrl .= (strpos($useUrl, '?') === false ? '?' : '&') . 'v=' . time();
    }

    $classAttr = $class ? ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"' : '';
    $altEsc = htmlspecialchars($alt ?? '', ENT_QUOTES, 'UTF-8');

    $imgTag = "<img src=\"" . htmlspecialchars($useUrl, ENT_QUOTES, 'UTF-8') . "\" alt=\"$altEsc\"$classAttr loading=\"lazy\">";

    $captionData = getImageCaptionStructured($src);
    // return only img/figure, no debug comment
    return renderFigureIfNeeded($imgTag, $captionData, $src);
}

/* figure om bildtext finns */
function renderFigureIfNeeded(string $imgTag, array $captionData, string $src): string
{
    $captionText = $captionData['caption'] ?? '';
    $placeText = $captionData['place'] ?? '';

    if (!$captionText && !$placeText) {
        return $imgTag;
    }

    $figClass = 'figure-' . htmlspecialchars(preg_replace('/[^a-z0-9\-]/i', '-', pathinfo($src, PATHINFO_FILENAME)));
    $figCaption = htmlspecialchars($captionText, ENT_QUOTES, 'UTF-8');
    if ($placeText) {
        $figCaption .= '<br><small class="image-place">' . htmlspecialchars($placeText, ENT_QUOTES, 'UTF-8') . '</small>';
    }
    return "<figure class=\"{$figClass}\">{$imgTag}<figcaption>{$figCaption}</figcaption></figure>";
}

/* normalisera filnamn */
function normalizeImageFilename(string $filename): string
{
    $filename = ltrim($filename, '/');
    return preg_replace('#^(public/)?img/#i', '', $filename);
}

/* extern eller data-url? */
function isExternalOrData(string $filename): bool
{
    return preg_match('#^(?:https?:)?//#i', $filename) || strpos($filename, 'data:') === 0;
}

/* testa olika filändelser */
function tryExtensions(string $imgFsDir, string $base, array $tryExts): ?array
{
    foreach ($tryExts as $e) {
        $tryFs = $imgFsDir . '/' . $base . '.' . $e;
        if (is_file($tryFs)) {
            return ['url' => 'img/' . $base . '.' . $e, 'file' => $tryFs];
        }
    }
    return null;
}

/* leta case-insensitivt */
function findByBaseNameCaseInsensitive(string $imgFsDir, string $base, string $filename): ?array
{
    if (!is_dir($imgFsDir)) {
        return null;
    }
    $files = scandir($imgFsDir);
    $needleBase = strtolower($base);
    foreach ($files as $f) {
        if ($f === '.' || $f === '..') {
            continue;
        }
        $fBase = strtolower(pathinfo($f, PATHINFO_FILENAME));
        if ($needleBase !== '' && $fBase === $needleBase) {
            return ['url' => 'img/' . $f, 'file' => $imgFsDir . '/' . $f];
        }
        if (strtolower($f) === strtolower($filename)) {
            return ['url' => 'img/' . $f, 'file' => $imgFsDir . '/' . $f];
        }
    }
    return null;
}

/* resolveImageUrl */
function resolveImageUrl(string $filename): array
{
    $transparent1x1 = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==';

    if ($filename === null || $filename === '') {
        return ['url' => $transparent1x1, 'file' => null];
    }

    if (isExternalOrData($filename)) {
        return ['url' => $filename, 'file' => null];
    }

    $filename = normalizeImageFilename($filename);
    $imgFsDir = dirname(__DIR__) . '/public/img';
    $candidateFs = $imgFsDir . '/' . $filename;

    if (is_file($candidateFs)) {
        return ['url' => 'img/' . $filename, 'file' => $candidateFs];
    }

    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    $base = $ext ? substr($filename, 0, -(strlen($ext) + 1)) : $filename;
    $tryExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

    $found = tryExtensions($imgFsDir, $base, $tryExts);
    if ($found) {
        return $found;
    }

    $found = findByBaseNameCaseInsensitive($imgFsDir, $base, $filename);
    if ($found) {
        return $found;
    }

    return ['url' => $transparent1x1, 'file' => null];
}

/* Hämta bildtext (JSON/MD) */
function getImageCaptionStructured(string $filename): array
{
    $key = strtolower(basename($filename));
    $capsFile = __DIR__ . '/../db/captions.json';

    // captions.json
    if (file_exists($capsFile)) {
        $data = json_decode(file_get_contents($capsFile), true);
        if (is_array($data) && isset($data[$key])) {
            $val = $data[$key];
            if (is_string($val)) {
                return ['caption' => $val, 'place' => null];
            } elseif (is_array($val)) {
                return [
                    'caption' => $val['caption'] ?? ($val[0] ?? null),
                    'place' => $val['place'] ?? null
                ];
            }
        }
    }

    // bildtexter.md mapping
    $mdFile = __DIR__ . '/../db/bildtexter.md';
    $imgDir = __DIR__ . '/../public/img';
    $mapping = parseBildtexterMdMapping($mdFile, $imgDir);
    if (isset($mapping[$key])) {
        return ['caption' => $mapping[$key], 'place' => null];
    }

    // no caption available
    return ['caption' => null, 'place' => null];
}

/* Läs md och para mot bilder (alfabetiskt) */
function parseBildtexterMdMapping(string $mdFile, string $imgDir): array
{
    $result = [];
    if (!file_exists($mdFile) || !is_dir($imgDir)) {
        return $result;
    }

    // read captions from md (after "Bildtexter" heading)
    $mdContent = file_get_contents($mdFile);
    $pos = stripos($mdContent, "Bildtexter");
    if ($pos !== false) {
        $mdContent = substr($mdContent, $pos + strlen("Bildtexter"));
    }
    // split into paragraphs and clean
    $parts = preg_split('/\R\R+/', trim($mdContent));
    $captions = [];
    foreach ($parts as $p) {
        $p = trim(strip_tags($p));
        if ($p === '' || preg_match('/^[-=#\s]+$/', $p)) {
            continue;
        }
        $captions[] = $p;
    }

    // list image files alphabetically (case-insensitive natural sort)
    $files = array_values(array_filter(scandir($imgDir), function ($f) use ($imgDir) {
        return !in_array($f, ['.','..']) && preg_match('/\.(jpe?g|png|gif)$/i', $f);
    }));
    natcasesort($files);
    $files = array_values($files);

    // Pair by index
    $max = min(count($files), count($captions));
    for ($i = 0; $i < $max; $i++) {
        $result[strtolower($files[$i])] = $captions[$i];
    }
    return $result;
}

/* Kort text */
function getExcerpt($text, $length = 150): string
{
    if (strlen($text) <= $length) {
        return $text;
    }

    // Tar bara med första delen av texten + lite prickar
    $excerpt = substr($text, 0, $length);
    return $excerpt . "...";
}

/* Datumformat */
function formatDate($dateStr): string
{
    if (!$dateStr) {
        return "";
    }
    try {
        $date = new DateTime($dateStr);
        return $date->format('j F Y'); //j=dag utan inledande nolla, F=månad som text, Y=år med 4 siffror
    } catch (Throwable $e) {
        return "";
    }
}

/* Nav-länk */
function navLink($url, $text, $currentPage): string
{
    $class = basename($currentPage) === basename($url) ? " class=\"active\"" : "";
    return "<a href=\"$url\"$class>$text</a>";
}
