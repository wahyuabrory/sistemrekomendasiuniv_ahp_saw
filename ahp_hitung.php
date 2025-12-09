<?php
session_start();
if (!isset($_SESSION['username'])) die("Anda harus login untuk mengakses halaman ini.");

// Kriteria
$kriteria = ['Akreditasi', 'Fasilitas', 'Biaya', 'Lokasi', 'Dosen S3'];
$n = count($kriteria);

// Fungsi convert pecahan ke desimal
function convertToDecimal($value) {
    $value = trim($value);
    if (strpos($value, '/') !== false) {
        $parts = explode('/', $value);
        if (count($parts) == 2 && $parts[1] != 0) return floatval($parts[0]) / floatval($parts[1]);
    }
    return floatval($value);
}

// Ambil input POST & konversi
$input = [];
foreach ($_POST as $key => $value) {
    if (strpos($key, 'm') === 0) $input[$key] = convertToDecimal($value);
}

// Isi matriks 5x5 dengan validasi default 1 jika kosong
$m = [];
for ($i=0;$i<$n;$i++){
    for($j=0;$j<$n;$j++){
        if($i==$j) $m[$i][$j] = 1;
        else {
            $key = "m{$i}{$j}";
            $recip = "m{$j}{$i}";
            if(isset($input[$key])) $m[$i][$j] = $input[$key];
            elseif(isset($input[$recip])) $m[$i][$j] = 1 / $input[$recip];
            else $m[$i][$j] = 1;
        }
    }
}

// Total kolom
$total = [];
for($j=0;$j<$n;$j++){
    $sum = 0;
    for($i=0;$i<$n;$i++) $sum += $m[$i][$j];
    $total[$j] = $sum;
}

// Matriks normalisasi & bobot
$norm = [];
$bobot = [];
for($i=0;$i<$n;$i++){
    $sum_row = 0;
    for($j=0;$j<$n;$j++){
        $norm[$i][$j] = $m[$i][$j]/$total[$j];
        $sum_row += $norm[$i][$j];
    }
    $bobot[$i] = $sum_row/$n;
}

// Weighted Sum Vector & lambda max
$wsv = [];
$lambda_max = 0;
for($i=0;$i<$n;$i++){
    $sum = 0;
    for($j=0;$j<$n;$j++) $sum += $m[$i][$j]*$bobot[$j];
    $wsv[$i] = $sum;
    if($bobot[$i]!=0) $lambda_max += $wsv[$i]/$bobot[$i];
}
$lambda_max /= $n;

// Consistency
$CI = ($lambda_max - $n)/($n-1);
$RI = 1.12;
$CR = $CI/$RI;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hasil Bobot AHP</title>

<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="result-container">

<h2 style="text-align:center; color:var(--primary-color); margin-top:20px;">
  Hasil Perhitungan Bobot AHP
</h2>

<div class="result-card">
<h5 class="section-header">Matriks Perbandingan Berpasangan</h5>
<table class="result-table">
<tr>
    <th>Kriteria</th>
    <?php foreach($kriteria as $k) echo "<th>$k</th>"; ?>
</tr>

<?php 
$jumlahKolom = array_fill(0, $n, 0);
?>

<?php for($i=0; $i<$n; $i++): ?>
<tr>
    <th><?= $kriteria[$i] ?></th>
    <?php for($j=0; $j<$n; $j++): 
        $nilai = round($m[$i][$j],3);
        $jumlahKolom[$j] += $nilai; 
    ?>
        <td><?= $nilai ?></td>
    <?php endfor; ?>
</tr>
<?php endfor; ?>

<tr>
    <th><b>Jumlah</b></th>
    <?php foreach($jumlahKolom as $jk): ?>
        <td><b><?= round($jk,3) ?></b></td>
    <?php endforeach; ?>
</tr>

</table>
</div>


<!-- Matriks Normalisasi & Bobot -->
<div class="result-card">
<h5 class="section-header">Matriks Normalisasi & Bobot</h5>
<table class="result-table">
<tr>
    <th>Kriteria</th>
    <?php foreach($kriteria as $k) echo "<th>$k</th>"; ?>
    <th>Bobot</th>
</tr>
<?php for($i=0;$i<$n;$i++): ?>
<tr>
    <th><?= $kriteria[$i] ?></th>
    <?php for($j=0;$j<$n;$j++): ?>
    <td><?= round($norm[$i][$j],3) ?></td>
    <?php endfor; ?>
    <td class="highlight-cell"><?= round($bobot[$i],3) ?></td>
</tr>
<?php endfor; ?>
</table>
</div>

<!-- Hasil Bobot Kriteria -->
<div class="result-card">
<h5 class="section-header">Hasil Bobot Kriteria</h5>
<table class="result-table">
<tr><th>No</th><th>Kriteria</th><th>Bobot</th></tr>
<?php $rank=1; foreach($bobot as $i=>$b): ?>
<tr>
    <td><?= $rank++ ?></td>
    <td><?= $kriteria[$i] ?></td>
    <td><?= round($b,3) ?></td>
</tr>
<?php endforeach; ?>
<tr class="total-row"><th colspan="2">TOTAL</th><th><?= round(array_sum($bobot),3) ?></th></tr>
</table>
</div>

<!-- Uji Konsistensi -->
<div class="consistency-box">
<h5 class="section-header">Uji Konsistensi AHP</h5>
<table class="result-table">
<tr><td>λ Max</td><td><?= round($lambda_max,3) ?></td></tr>
<tr><td>CI</td><td><?= round($CI,3) ?></td></tr>
<tr><td>RI</td><td><?= $RI ?></td></tr>
<tr><td>CR</td><td><?= round($CR,3) ?></td></tr>
</table>
</div>

<!-- Hasil Konsistensi -->
<?php if($CR<0.1): ?>
<div class="alert-success">
  ✅ Matriks KONSISTEN <br>
  Bobot siap digunakan untuk SAW
</div>
<?php
require_once 'config/koneksi.php';
for($i=0;$i<$n;$i++){
    $id = $i+1;
    $val = $bobot[$i];
    mysqli_query($conn,"UPDATE kriteria SET bobot='$val' WHERE id_kriteria='$id'");
}
?>
<?php else: ?>
<div class="alert-danger">
  ⚠️ Matriks TIDAK KONSISTEN <br> 
  Periksa kembali input
</div>
<?php endif; ?>

<div style="text-align:center; margin-bottom:30px;">
    <a href="?url=bobot" class="btn-action btn-secondary">Hitung Lagi</a>
    <a href="?url=kriteria" class="btn-action btn-primary">Lihat Bobot Kriteria</a>
    <a href="dashboard.php" class="btn-action btn-primary">Dashboard</a>
</div>
</div> 
</body>
</html>
