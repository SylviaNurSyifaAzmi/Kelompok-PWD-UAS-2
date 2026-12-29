<?php
require_once __DIR__ . '/config/database.php';

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $conn->prepare('SELECT * FROM transactions WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$transaction = $stmt->get_result()->fetch_assoc();

if (!$transaction) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Transaksi - KasKu</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="edit-container">
    <a href="index.php" class="back">← Kembali ke dashboard</a>
    <section class="panel">
        <span class="eyebrow">PERBARUI DATA</span>
        <h2>Edit Transaksi</h2>

        <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?= (int) $transaction['id'] ?>">

            <label>Jenis Transaksi</label>
            <div class="radio-row">
                <label>
                    <input type="radio" name="type" value="masuk"
                        <?= $transaction['type'] === 'masuk' ? 'checked' : '' ?>>
                    Uang Masuk
                </label>
                <label>
                    <input type="radio" name="type" value="keluar"
                        <?= $transaction['type'] === 'keluar' ? 'checked' : '' ?>>
                    Uang Keluar
                </label>
            </div>

            <label>Tanggal</label>
            <input type="date" name="transaction_date"
                   value="<?= e($transaction['transaction_date']) ?>" required>

            <label>Kategori / Nama</label>
            <input name="category" maxlength="100"
                   value="<?= e($transaction['category']) ?>" required>

            <label>Keterangan</label>
            <input name="description" maxlength="255"
                   value="<?= e($transaction['description']) ?>">

            <label>Nominal (Rp)</label>
            <input type="number" name="amount" min="1"
                   value="<?= (int) $transaction['amount'] ?>" required>

            <button class="button primary" type="submit">Simpan Perubahan →</button>
        </form>
    </section>
</div>
</body>
</html>
