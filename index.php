<?php
require_once __DIR__ . '/config/database.php';

function rupiah($number) {
    return 'Rp ' . number_format((float) $number, 0, ',', '.');
}
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$summary = $conn->query("
    SELECT
        COALESCE(SUM(CASE WHEN type = 'masuk' THEN amount ELSE 0 END), 0) AS total_masuk,
        COALESCE(SUM(CASE WHEN type = 'keluar' THEN amount ELSE 0 END), 0) AS total_keluar,
        COUNT(*) AS total_transaksi
    FROM transactions
")->fetch_assoc();

$saldo = $summary['total_masuk'] - $summary['total_keluar'];

$search = trim($_GET['q'] ?? '');
$type = $_GET['type'] ?? 'all';
$where = [];
$params = [];
$types = '';

if ($search !== '') {
    $where[] = '(category LIKE ? OR description LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'ss';
}
if (in_array($type, ['masuk', 'keluar'], true)) {
    $where[] = 'type = ?';
    $params[] = $type;
    $types .= 's';
}
if (!empty($_GET['start'])) {
    $where[] = 'transaction_date >= ?';
    $params[] = $_GET['start'];
    $types .= 's';
}
if (!empty($_GET['end'])) {
    $where[] = 'transaction_date <= ?';
    $params[] = $_GET['end'];
    $types .= 's';
}

$sql = 'SELECT * FROM transactions';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY transaction_date DESC, id DESC';

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$transactions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KasKu - Catatan Uang Kas</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <header class="topbar">
        <a class="brand" href="index.php">
            <span class="logo">K</span>
            <span><strong>KasKu</strong><small>Catatan uang kas jadi lebih mudah</small></span>
        </a>
        <a class="button outline" href="export.php">Ekspor CSV ↓</a>
    </header>

    <section class="summary">
        <article class="card">
            <span>Saldo Kas Saat Ini</span>
            <h2><?= rupiah($saldo) ?></h2>
            <small><?= (int) $summary['total_transaksi'] ?> transaksi tercatat</small>
        </article>
        <article class="card">
            <span>Total Uang Masuk</span>
            <h2 class="green"><?= rupiah($summary['total_masuk']) ?></h2>
            <small>Pemasukan kas</small>
        </article>
        <article class="card">
            <span>Total Uang Keluar</span>
            <h2 class="red"><?= rupiah($summary['total_keluar']) ?></h2>
            <small>Pengeluaran kas</small>
        </article>
    </section>

    <?php if (isset($_GET['success'])): ?>
        <div class="notice">Transaksi berhasil disimpan.</div>
    <?php elseif (isset($_GET['updated'])): ?>
        <div class="notice">Transaksi berhasil diperbarui.</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="notice">Transaksi berhasil dihapus.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="notice error">Terjadi kesalahan. Periksa kembali data.</div>
    <?php endif; ?>

    <main class="layout">
        <section class="panel">
            <span class="eyebrow">INPUT DATA</span>
            <h2>Catat Transaksi Baru</h2>
            <form action="save.php" method="post" id="transactionForm">
                <label>Jenis Transaksi</label>
                <div class="radio-row">
                    <label><input type="radio" name="type" value="masuk" checked> Uang Masuk</label>
                    <label><input type="radio" name="type" value="keluar"> Uang Keluar</label>
                </div>

                <label for="transaction_date">Tanggal</label>
                <input id="transaction_date" type="date" name="transaction_date"
                       value="<?= date('Y-m-d') ?>" required>

                <label for="category">Kategori / Nama</label>
                <input id="category" name="category" maxlength="100"
                       placeholder="Contoh: Iuran kelas" required>

                <label for="description">Keterangan</label>
                <input id="description" name="description" maxlength="255"
                       placeholder="Keterangan transaksi">

                <label for="amount">Nominal (Rp)</label>
                <input id="amount" type="number" name="amount" min="1"
                       placeholder="Contoh: 50000" required>

                <button class="button primary" type="submit">Simpan Transaksi →</button>
            </form>
        </section>

        <section class="panel history">
            <span class="eyebrow">RIWAYAT KEUANGAN</span>
            <h2>Riwayat Transaksi</h2>

            <form class="filters" method="get">
                <input type="search" name="q" value="<?= e($search) ?>"
                       placeholder="Cari transaksi...">
                <select name="type">
                    <option value="all">Semua Jenis</option>
                    <option value="masuk" <?= $type === 'masuk' ? 'selected' : '' ?>>Uang Masuk</option>
                    <option value="keluar" <?= $type === 'keluar' ? 'selected' : '' ?>>Uang Keluar</option>
                </select>
                <input type="date" name="start" value="<?= e($_GET['start'] ?? '') ?>">
                <input type="date" name="end" value="<?= e($_GET['end'] ?? '') ?>">
                <button class="button soft" type="submit">Filter</button>
                <a class="button outline" href="index.php">Reset</a>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$transactions): ?>
                        <tr><td colspan="6" class="empty">Belum ada transaksi yang cocok.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td><?= date('d-m-Y', strtotime($transaction['transaction_date'])) ?></td>
                            <td><strong><?= e($transaction['category']) ?></strong></td>
                            <td><?= e($transaction['description'] ?: '-') ?></td>
                            <td>
                                <span class="badge <?= $transaction['type'] ?>">
                                    <?= $transaction['type'] === 'masuk' ? 'Masuk' : 'Keluar' ?>
                                </span>
                            </td>
                            <td class="<?= $transaction['type'] === 'masuk' ? 'green' : 'red' ?>">
                                <?= $transaction['type'] === 'masuk' ? '+' : '-' ?>
                                <?= rupiah($transaction['amount']) ?>
                            </td>
                            <td class="actions">
                                <a href="edit.php?id=<?= (int) $transaction['id'] ?>">Edit</a>
                                <form action="delete.php" method="post"
                                      onsubmit="return confirm('Hapus transaksi ini?')">
                                    <input type="hidden" name="id" value="<?= (int) $transaction['id'] ?>">
                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <small class="table-note">Menampilkan <?= count($transactions) ?> transaksi.</small>
        </section>
    </main>

    <footer>KasKu · Kelola kas dengan rapi, transparan, dan nyaman ♡</footer>
</div>
<script src="assets/app.js"></script>
</body>
</html>
