<?php
session_start();

// Ambil input dari AJAX
$website = isset($_POST['website']) ? trim($_POST['website']) : '';
$keyword = isset($_POST['keyword']) ? trim($_POST['keyword']) : '';
$byfolder = isset($_POST['byfolder']) ? trim($_POST['byfolder']) : '';
$maxPages = isset($_POST['maxPages']) ? intval($_POST['maxPages']) : 20;

// Pastikan base URL benar
if (!preg_match('#^https?://#', $website)) {
    $website = "https://" . $website;
}

// Inisialisasi session pertama kali
if (!isset($_SESSION['queue'])) {
    $_SESSION['queue'] = [$website]; 
    $_SESSION['visited'] = [];       
    $_SESSION['results'] = [];     
    $_SESSION['total'] = $maxPages;
}

$batchSize = 2; // jumlah halaman per request AJAX
$processed = 0;

while ($processed < $batchSize && count($_SESSION['queue']) > 0 && count($_SESSION['visited']) < $_SESSION['total']) {
    $url = array_shift($_SESSION['queue']);
    if (in_array($url, $_SESSION['visited'])) {
        continue;
    }
    $_SESSION['visited'][] = $url;
    $processed++;

    // Ambil HTML
    $html = @file_get_contents($url);
    if ($html === false) continue;

    // Parsing
    $doc = new DOMDocument();
    @$doc->loadHTML($html);

    $h1 = getTagContent($doc, 'h1');
    $h2 = getTagContent($doc, 'h2');
    $h3 = getTagContent($doc, 'h3');
    $meta = '';
    foreach ($doc->getElementsByTagName('meta') as $metaTag) {
        if (strtolower($metaTag->getAttribute('name')) == 'description') {
            $meta = $metaTag->getAttribute('content');
            break;
        }
    }

    $_SESSION['results'][] = [
        'url'  => $url,
        'h1'   => $h1,
        'h2'   => $h2,
        'h3'   => $h3,
        'meta' => $meta
    ];

    // Cari link baru
    foreach ($doc->getElementsByTagName('a') as $link) {
        $href = $link->getAttribute('href');
        if (!$href) continue;
        $absolute = makeAbsoluteUrl($url, $href);
        if (!in_array($absolute, $_SESSION['visited']) && !in_array($absolute, $_SESSION['queue'])) {
            if ($keyword && stripos($absolute, $keyword) === false) continue;
            if ($byfolder && stripos($absolute, $byfolder) === false) continue;
            $_SESSION['queue'][] = $absolute;
        }
    }
}

// Hitung progress
$total = $_SESSION['total'];
$doneCount = count($_SESSION['visited']);
$progress = min(100, ($doneCount / $total) * 100);

// Kirim JSON ke frontend
echo json_encode([
    'progress' => $progress,
    'data'     => $_SESSION['results'],
    'done'     => ($doneCount >= $total || count($_SESSION['queue']) == 0)
]);

// Helper functions
function getTagContent($doc, $tag) {
    $nodes = $doc->getElementsByTagName($tag);
    $listItems = [];
    foreach ($nodes as $node) {
        $listItems[] = '<li>' . trim($node->textContent) . '</li>';
    }
    return '<ol>' . implode("", $listItems) . '</ol>';
}

function makeAbsoluteUrl($base, $rel) {
    if (parse_url($rel, PHP_URL_SCHEME) != '') return $rel;
    if ($rel[0] == '#' || $rel[0] == '?') return $base . $rel;
    extract(parse_url($base));
    $path = preg_replace('#/[^/]*$#', '', $path);
    if ($rel[0] == '/') $path = '';
    $abs = "$host$path/$rel";
    $abs = preg_replace("/(\/\.?\/)/", "/", $abs);
    $abs = preg_replace("/\/(?!\.\.)[^\/]+\/\.\.\//", "/", $abs);
    return $scheme . '://' . $abs;
}