<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Anda Belum Login');window.location='index.php';</script>";
    exit;
}

require_once 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Nilai Preferensi - SPK SAW</title>
<style>
body {font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f4f6f8;}
.spk-container {font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.spk-card {background: #ffffff;border-radius: 15px;box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);overflow: hidden;margin-bottom: 30px;}
.spk-card-header {background: linear-gradient(135deg, #167395 0%, #0d4f66 100%);color: white;padding: 10px 25px;text-align: center;}
.spk-card-header h3 {margin: 0;font-weight: 700;font-size: 1.3rem;letter-spacing: 1px;}
.spk-card-header .subtitle {font-size: 0.9rem;opacity: 0.9;}
.spk-card-body {padding: 25px;}
.spk-description {background:linear-gradient(135deg,#e8f4f8 0%,#d4eef5 100%); border-left:4px solid #167395; padding:15px 20px; border-radius:0 10px 10px 0; margin-bottom:25px; color:#2c3e50;}
.spk-table { width:100%; border-collapse:separate; border-spacing:0; border-radius:10px; overflow:hidden; box-shadow:0 5px 20px rgba(0,0,0,0.08); }
.spk-table thead th { background:linear-gradient(135deg,#167395 0%,#1a8ab0 100%); color:white; padding:15px 12px; text-align:center; font-weight:600; font-size:0.85rem; text-transform:uppercase; letter-spacing:0.5px; border:none; }
.spk-table tbody tr:nth-child(even) { background-color:#f8f9fa; }
.spk-table tbody tr:hover { background-color:#e3f2fd; transform:scale(1.01); transition:all 0.3s ease; }
.spk-table tbody td { padding:12px 10px; text-align:center; border-bottom:1px solid #e9ecef; color:#2c3e50; vertical-align:middle; font-size:0.9rem; }
.rank-cell {font-size: 1.3rem;font-weight: 700;color: #0d3b66; }
.score-badge {display: inline-block;background: #0d3b66; color: white;padding: 8px 15px;border-radius: 20px;font-weight: 600;font-size: 0.95rem;}
.alt-name {font-weight:500; text-align:left !important;}
.medal-icon {font-size:1.5rem; margin-left:5px;}
</style>
</head>
<body>
<br>
<div class="spk-container">
<div class="spk-card">
  <div class="spk-card-header">
    <h3>Hasil Perangkingan SAW</h3>
    <div class="subtitle">Nilai Preferensi (P) - Simple Additive Weighting</div>
  </div>
  <div class="spk-card-body">
    <div class="spk-description">
      <strong>Keterangan:</strong> Nilai Preferensi dihitung dari perkalian matriks ternormalisasi (R) dengan bobot (W). Nilai tertinggi adalah yang terbaik.
    </div>

<?php
// =================== AMBIL BOBOT ===================
$sql_bobot = mysqli_query($conn,"SELECT bobot FROM kriteria ORDER BY id_kriteria");
$W = array();
while($b = mysqli_fetch_assoc($sql_bobot)){
    $W[] = $b['bobot'];
}
$m = count($W); 

// =================== AMBIL ALTERNATIF & X ===================
$sql_alt = mysqli_query($conn,"SELECT id_alternatif, nama_alternatif FROM alternatif ORDER BY id_alternatif");
$alt_names = array();
$X = array();
$alt_list = array();
$index = 0;
while($alt = mysqli_fetch_object($sql_alt)){
    $alt_names[$alt->id_alternatif] = $alt->nama_alternatif;
    $alt_list[] = $alt;
    $sql_val = mysqli_query($conn,"SELECT id_kriteria, nilai FROM matriks WHERE id_alternatif={$alt->id_alternatif} ORDER BY id_kriteria");
    $X[$index] = array();
    while($val = mysqli_fetch_assoc($sql_val)){
        $X[$index][$val['id_kriteria']] = $val['nilai'];
    }
    $index++;
}

// =================== HITUNG R SESUAI RUMUS SEBELUMNYA ===================
$R = array();
for($i=0;$i<$index;$i++){
    for($j=1;$j<=$m;$j++){
        $sql_attr = mysqli_query($conn,"SELECT atribut FROM kriteria WHERE id_kriteria=$j");
        $attr = mysqli_fetch_assoc($sql_attr)['atribut'];
        if($attr=='biaya'){
            $rij = !empty($X[$i][$j]) ? min(array_column($X,$j))/($X[$i][$j]>0?$X[$i][$j]:1) : 0;
        } else {
            $rij = !empty($X[$i][$j]) ? $X[$i][$j]/max(array_column($X,$j)) : 0;
        }
        $R[$i][$j] = round($rij,4);
    }
}

// =================== HITUNG PREFERENSI ===================
$P = array();
for($i=0;$i<$index;$i++){
    $P[$i] = 0;
    for($j=1;$j<=$m;$j++){
        $P[$i] += $R[$i][$j]*$W[$j-1];
    }
    $P[$i] = round($P[$i],4);
}

// =================== URUTKAN DESCENDING ===================
arsort($P);
?>
<div class="table-responsive">
<table class="spk-table">
<thead>
<tr>
  <th style="width:100px;">Rank</th>
  <th style="width:auto;">Alternatif (Universitas)</th>
  <th style="width:180px;">SAW Score</th>
</tr>
</thead>
<tbody>
<?php
$rank = 0;
foreach($P as $i => $score){
    $rank++;
    $row_class=''; $medal='';
    if($rank==1){ $row_class='rank-1'; }
    elseif($rank==2){ $row_class='rank-2'; }
    elseif($rank==3){ $row_class='rank-3'; }

    $id_alt = array_keys($alt_names)[$i];
?>
<tr class="<?php echo $row_class; ?>">
<td class="rank-cell"><?php echo $rank.' '.$medal; ?></td>
<td class="alt-name"><?php echo $alt_names[$id_alt]; ?></td>
<td><span class="score-badge"><?php echo number_format($score,3); ?></span></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</body>
</html>
