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
<title>Matriks Ternormalisasi - SPK SAW</title>
<style>
.spk-container {font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.spk-card {background: #ffffff;border-radius: 15px;box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);overflow: hidden;margin-bottom: 30px;}
.spk-card-header {background: linear-gradient(135deg, #167395 0%, #0d4f66 100%);color: white;padding: 10px 25px;text-align: center;}
.spk-card-header h3 {margin: 0;font-weight: 700;font-size: 1.3rem;letter-spacing: 1px;}
.spk-card-header .subtitle {font-size: 0.9rem;opacity: 0.9;}
.spk-card-body {padding: 25px;}
.spk-table { width:100%; border-collapse:separate; border-spacing:0; border-radius:10px; overflow:hidden; box-shadow:0 5px 20px rgba(0,0,0,0.08); }
.spk-table thead th { background:linear-gradient(135deg,#167395 0%,#1a8ab0 100%); color:white; padding:15px 12px; text-align:center; font-weight:600; font-size:0.85rem; text-transform:uppercase; letter-spacing:0.5px; border:none; }
.spk-table tbody tr:nth-child(even) { background-color:#f8f9fa; }
.spk-table tbody tr:hover { background-color:#e3f2fd; transform:scale(1.01); transition:all 0.3s ease; }
.spk-table tbody td { padding:12px 10px; text-align:center; border-bottom:1px solid #e9ecef; color:#2c3e50; vertical-align:middle; font-size:0.9rem; }
.no-cell { font-weight:700; color:#167395; width:50px; }
.alt-cell { font-weight:500; text-align:left !important; padding-left:15px !important; }
.nilai-cell { font-weight:600; color:#28a745; }

</style>
</head>
<body>
<br>
<div class="spk-container">
  <div class="spk-card">
    <div class="spk-card-header">
      <h3>Matriks Ternormalisasi (R)</h3>
      <div class="subtitle">Normalisasi menggunakan metode SAW (Simple Additive Weighting)</div>
    </div>

    <div class="spk-card-body">
      <div class="table-responsive">
        <table class="spk-table">
          <thead>
            <tr>
              <th style="width:60px;">No</th>
              <th style="width:200px; text-align:left;">Alternatif</th>
              <?php
              $krit_header = mysqli_query($conn, "SELECT id_kriteria, kriteria, atribut FROM kriteria ORDER BY id_kriteria");
              $total_krit = mysqli_num_rows($krit_header); 
              $atribut = array(); 
              while($k = mysqli_fetch_array($krit_header)){
                  $icon = ($k['atribut']=='benefit')?'📈':'📉';
                  $atribut[$k['id_kriteria']] = $k['atribut'];
                  echo "<th>{$k['kriteria']}<br><small style='font-weight:normal;opacity:0.8;'>({$k['atribut']}) {$icon}</small></th>";
              }
              ?>
            </tr>
          </thead>
          <tbody>
          <?php
          // Ambil matriks keputusan X
          $X = array(); // array X[j][i] => j=kriteria, i=alternatif
          $select_parts = array("x.id_alternatif","y.nama_alternatif");
          for($i=1;$i<=$total_krit;$i++){
              $select_parts[] = "SUM(IF(x.id_kriteria=$i,x.nilai,0)) AS C$i";
              $X[$i] = array(); // inisialisasi array per kriteria
          }

          $sql_query = "SELECT ".implode(",", $select_parts)." FROM matriks x 
                        JOIN alternatif y USING(id_alternatif)
                        GROUP BY x.id_alternatif
                        ORDER BY x.id_alternatif";

          $sql = mysqli_query($conn, $sql_query);
          $alternatif_list = array();
          while($row = mysqli_fetch_object($sql)){
              $alternatif_list[] = $row; // simpan objek alternatif
              for($i=1;$i<=$total_krit;$i++){
                  $col = "C$i";
                  $X[$i][] = round($row->$col,2); // simpan nilai X[j][i]
              }
          }

          // Loop tampilkan tabel ternormalisasi
          $no = 0;
          foreach($alternatif_list as $alt){
              $no++;
              echo "<tr>";
              echo "<td class='no-cell'>{$no}</td>";
              echo "<td class='alt-cell'>{$alt->nama_alternatif}</td>";

              for($j=1;$j<=$total_krit;$j++){
                  $index = $no-1;
                  $nilai_xij = isset($X[$j][$index]) ? $X[$j][$index] : 0;

                  // hitung R[i][j]
                  if($atribut[$j]=='biaya'){
                      $rij = !empty($X[$j]) ? min($X[$j])/($nilai_xij>0?$nilai_xij:1) : 0;
                  } else {
                      $rij = !empty($X[$j]) ? $nilai_xij/max($X[$j]) : 0;
                  }

                  $rij = round($rij,4);
                  $color = '#2c3e50';
                  echo "<td class='nilai-cell' style='color:{$color}'>".number_format($rij,3)."</td>";
              }
              echo "</tr>";
          }
          ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>
</body>
</html>
