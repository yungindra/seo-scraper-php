<?php
session_start();

if (!isset($_SESSION['results']) || empty($_SESSION['results'])) {
    die("No data to export.");
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="seo_results.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['URL', 'H1', 'H2', 'H3', 'Meta Description']);

foreach($_SESSION['results'] as $row) {
    fputcsv($output, [
        $row['url'],
        $row['h1'],
        $row['h2'],
        $row['h3'],
        $row['meta']
    ]);
}

fclose($output);
exit;
