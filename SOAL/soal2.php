<?php
// cari_triple_25.php
// Menampilkan semua solusi x+y+z=25 dengan x,y,z bilangan asli (>=1)

$target = 25;
$count = 0;
$solutions = [];

for ($x = 1; $x <= $target-2; $x++) {         // minimal sisanya 1+1
    for ($y = 1; $y <= $target-1-$x; $y++) {   // minimal z = 1
        $z = $target - $x - $y;
        if ($z >= 1) {
            $solutions[] = ['x' => $x, 'y' => $y, 'z' => $z];
            $count++;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Solusi x+y+z=25</title>
<style> body { font-family: Arial; padding: 20px; } pre { background:#f7f7f7; padding:10px; }</style>
</head>
<body>
<h2>Semua pasangan x, y, z (bilangan asli) yang memenuhi x + y + z = 25</h2>

<pre>
<?php
foreach ($solutions as $s) {
    echo "x = {$s['x']}, y = {$s['y']}, z = {$s['z']}\n";
}
?>
</pre>

<p><strong>Jumlah penyelesaian: <?= $count ?></strong></p>

</body>
</html>