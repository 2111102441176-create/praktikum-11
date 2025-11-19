<?php
// saldo_akhir.php
// Form input: saldo_awal, n (bulan)
// Menyimpan & menghitung saldo setelah N bulan dengan bunga p.a. yang dibagi 12 per bulan
function formatRp($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

$hasil = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ambil input
    $saldo_awal = floatval(str_replace([',', '.'], ['', '.'], $_POST['saldo_awal'] ?? '0'));
    $n = intval($_POST['n'] ?? 0);

    if ($saldo_awal <= 0 || $n <= 0) {
        $error = "Masukkan saldo awal > 0 dan N (bulan) > 0.";
    } else {
        // kebijakan bank:
        // jika saldo < 1.100.000 => 3% p.a.
        // jika saldo >= 1.100.000 => 4% p.a.
        $saldo = $saldo_awal;
        $catatan = [];
        $biaya_admin = 9000;
        for ($bulan = 1; $bulan <= $n; $bulan++) {
            // tentukan suku bunga tahunan berdasarkan saldo pada awal bulan
            if ($saldo < 1100000) {
                $suku_tahunan = 0.03; // 3% p.a.
            } else {
                $suku_tahunan = 0.04; // 4% p.a.
            }
            // bunga untuk 1 bulan (komponennya bulanan)
            $bunga_bulanan = $saldo * ($suku_tahunan / 12);
            $saldo = $saldo + $bunga_bulanan;
            // kurangi biaya admin
            $saldo = $saldo - $biaya_admin;
            // simpan ringkasan setiap bulan (opsional)
            $catatan[] = [
                'bulan' => $bulan,
                'bunga_persen_tahunan' => $suku_tahunan * 100,
                'bunga_bulanan' => $bunga_bulanan,
                'saldo_setelah' => $saldo
            ];
        }
        $hasil = [
            'saldo_awal' => $saldo_awal,
            'n' => $n,
            'saldo_akhir' => $saldo,
            'catatan' => $catatan
        ];
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Hitung Saldo Akhir</title>
<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    label { display:block; margin-top:10px; }
    input[type="text"], input[type="number"] { padding:6px; width:250px; }
    table { border-collapse: collapse; margin-top:15px; }
    table, th, td { border:1px solid #ccc; padding:8px; }
</style>
</head>
<body>
<h2>Hitung Saldo Akhir Setelah N Bulan</h2>

<form method="post" action="">
    <label>Saldo Awal (angka, contoh: 1000000):
        <input type="text" name="saldo_awal" required value="<?= isset($_POST['saldo_awal']) ? htmlspecialchars($_POST['saldo_awal']) : '1000000' ?>">
    </label>
    <label>Jangka waktu (N bulan):
        <input type="number" name="n" required min="1" value="<?= isset($_POST['n']) ? intval($_POST['n']) : 12 ?>">
    </label>
    <button type="submit">Hitung</button>
</form>

<?php if ($error): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if ($hasil): ?>
    <h3>Hasil</h3>
    <p>Saldo awal: <?= formatRp($hasil['saldo_awal']) ?></p>
    <p>Periode (bulan): <?= $hasil['n'] ?></p>
    <p><strong>Saldo akhir: <?= formatRp($hasil['saldo_akhir']) ?></strong></p>

    <h4>Rincian per bulan</h4>
    <table>
        <tr>
            <th>Bulan</th><th>Bunga p.a. (%)</th><th>Bunga bulan (Rp)</th><th>Saldo setelah (Rp)</th>
        </tr>
        <?php foreach ($hasil['catatan'] as $row): ?>
        <tr>
            <td><?= $row['bulan'] ?></td>
            <td><?= number_format($row['bunga_persen_tahunan'],2) ?></td>
            <td><?= formatRp($row['bunga_bulanan']) ?></td>
            <td><?= formatRp($row['saldo_setelah']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>