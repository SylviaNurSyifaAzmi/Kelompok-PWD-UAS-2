<?php
require_once __DIR__ . '/config/database.php';

$result = $conn->query(
    'SELECT transaction_date, category, description, type, amount
     FROM transactions
     ORDER BY transaction_date DESC, id DESC'
);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="laporan-kas-kasku.csv"');

$output = fopen('php://output', 'w');
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

fputcsv($output, [
    'Tanggal',
    'Kategori',
    'Keterangan',
    'Jenis',
    'Nominal (Rp)'
]);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
