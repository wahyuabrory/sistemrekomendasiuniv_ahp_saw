<?php
if (!isset($_SESSION['username'])) {
?>
  <script type="text/javascript">
    alert('Anda Belum Login');
    window.location = 'index.php';
  </script>
<?php
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Matriks Keputusan - SPK SAW</title>
</head>

<?php
if (!isset($conn)) {
  require_once 'config/koneksi.php';
}
?>

<style>
.spk-container {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  .spk-card {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    margin-bottom: 30px;
  }
  .spk-card-header {
    background: linear-gradient(135deg, #167395 0%, #0d4f66 100%);
    color: white;
    padding: 10px 25px;
    text-align: center;
  }
  .spk-card-header h3 {
    margin: 0;
    font-weight: 700;
    font-size: 1.3rem;
    letter-spacing: 1px;
  }
  .spk-card-header .subtitle {
    font-size: 0.9rem;
    opacity: 0.9;
  }
  .spk-card-body {
    padding: 25px;
  }
  .spk-btn {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    margin-bottom: 20px;
  }
  .spk-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    margin-top: 20px; 
  }
  .spk-table thead th {
    background: linear-gradient(135deg, #167395 0%, #1a8ab0 100%);
    color: white;
    padding: 15px 12px;
    text-align: center;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
  }
  .spk-table tbody tr {
    transition: all 0.3s ease;
  }
  .spk-table tbody tr:nth-child(even) {
    background-color: #f8f9fa;
  }
  .spk-table tbody tr:hover {
    background-color: #e3f2fd;
    transform: scale(1.01);
  }
  .spk-table tbody td {
    padding: 12px 10px;
    text-align: center;
    border-bottom: 1px solid #e9ecef;
    color: #2c3e50;
    vertical-align: middle;
    font-size: 0.9rem;
  }
  .spk-table tbody tr:last-child td {
    border-bottom: none;
  }
  .no-cell {
    font-weight: 700;
    color: #167395;
    width: 50px;
  }
  .alt-cell {
    font-weight: 500;
    text-align: left !important;
    padding-left: 15px !important;
  }
  .nilai-cell {
    font-weight: 600;
    color: #2c3e50;
  }
 .btn-delete {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
     color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 8px;
    transition: all 0.3s ease;
  }
.spk-description {
  background: #e7f4fa;
  padding: 14px 18px;
  border-left: 5px solid #167395;
  margin-bottom: 20px;
  font-size: 15px;
  border-radius: 10px;
  color: #0d4f66;
  font-weight: 500;
}
.criteria-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr); /* 2 kolom */
  gap: 20px;
}
.criteria-card {
  background: #fff;
  border-radius: 15px;
  padding: 18px 20px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  border: 1px solid #e3e3e3;
}
.criteria-title {
  background: linear-gradient(135deg,#167395,#0d4f66);
  padding: 10px 14px;
  color: white;
  border-radius: 10px;
  margin-bottom: 12px;
  font-size: 15px;
  text-align: center;
  font-weight: 600;
}
.criteria-card ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.criteria-card li {
  font-size: 14px;
  padding: 6px 0;
  border-bottom: 1px dashed #d6d6d6;
  display: flex;
  justify-content: space-between;
}
.criteria-card li span {
  background: #167395;
  color: white;
  padding: 2px 10px;
  border-radius: 8px;
  font-weight: 600;
  font-size: 13px;
}


</style>

<body>
  <br>
  <div class="spk-container">
    <div class="spk-card">
      <div class="spk-card-header">
        <h3>Matriks Keputusan (X)</h3>
        <div class="subtitle">Data nilai alternatif untuk setiap kriteria</div>
      </div>

      <div class="spk-card-body">
        <a href="dashboard.php?url=tambahnilai" class="spk-btn">
          <i class="fas fa-plus-circle"></i> Isi Nilai Baru
        </a>
<div class="spk-description">
  <strong>Keterangan:</strong> Berikut adalah <strong>kategori penilaian</strong> untuk setiap kriteria
  yang digunakan dalam metode SAW.
</div>

<div class="criteria-grid">
  <div class="criteria-card">
    <div class="criteria-title">AKREDITASI (Benefit)</div>
    <ul>
      <li>Unggul <span>4</span></li>
      <li>Baik Sekali <span>3</span></li>
      <li>Baik <span>2</span></li>
      <li>Cukup <span>1</span></li>
    </ul>
  </div>

  <div class="criteria-card">
    <div class="criteria-title">FASILITAS (Benefit)</div>
    <ul>
      <li>Sangat Memadai <span>5</span></li>
      <li>Memadai <span>4</span></li>
      <li>Sedang <span>3</span></li>
      <li>Kurang <span>2</span></li>
      <li>Tidak Memadai <span>1</span></li>
    </ul>
  </div>

  <div class="criteria-card">
    <div class="criteria-title">BIAYA (Cost — dibalik)</div>
    <ul>
      <li>Murah <span>1</span></li>
      <li>Cukup Murah <span>2</span></li>
      <li>Sedang <span>3</span></li>
      <li>Mahal <span>4</span></li>
      <li>Sangat Mahal <span>5</span></li>
    </ul>
  </div>

  <div class="criteria-card">
    <div class="criteria-title">LOKASI (Benefit)</div>
    <ul>
      <li>Sangat Strategis <span>5</span></li>
      <li>Strategis <span>4</span></li>
      <li>Cukup Strategis <span>3</span></li>
      <li>Kurang Strategis <span>2</span></li>
      <li>Tidak Strategis <span>1</span></li>
    </ul>
  </div>

  <div class="criteria-card">
    <div class="criteria-title">Pendidikan Dosen S3 (Benefit)</div>
    <ul>
      <li>Sangat Banyak (≥70%) <span>5</span></li>
      <li>Banyak (50–69%) <span>4</span></li>
      <li>Sedang (30–49%) <span>3</span></li>
      <li>Sedikit (10–29%) <span>2</span></li>
      <li>Sangat Sedikit (&lt;10%) <span>1</span></li>
    </ul>
  </div>

</div>


        <div class="table-responsive">
          <table class="spk-table">
            <thead>
              <tr>
                <th style="width: 60px;">No</th>
                <th style="width: 200px; text-align: left;">Alternatif</th>
                <?php
                $krit_header = mysqli_query($conn, "SELECT kriteria, atribut FROM kriteria ORDER BY id_kriteria");
                while ($k = mysqli_fetch_array($krit_header)) {
                  $icon = ($k['atribut'] == 'benefit') ? '📈' : '📉';
                  echo "<th>" . $k['kriteria'] . "<br><small style='font-weight:normal;opacity:0.8;'>(" . $k['atribut'] . ") " . $icon . "</small></th>";
                }
                ?>
                <th style="width: 80px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 0;

              // Get number of criteria dynamically
              $count_krit = mysqli_query($conn, "SELECT COUNT(*) as total FROM kriteria");
              $total_krit = mysqli_fetch_array($count_krit)['total'];

              // Build dynamic SQL
              $select_parts = array("x.id_alternatif", "y.nama_alternatif");
              $X = array();
              for ($i = 1; $i <= $total_krit; $i++) {
                $select_parts[] = "SUM(IF(x.id_kriteria=$i,x.nilai,0)) AS C$i";
                $X[$i] = array();
              }

              $sql_query = "SELECT " . implode(", ", $select_parts) . "
                            FROM matriks x JOIN alternatif y
                            USING (id_alternatif)
                            GROUP BY x.id_alternatif
                            ORDER BY x.id_alternatif";

              $sql = mysqli_query($conn, $sql_query);

              while ($data = mysqli_fetch_object($sql)) {
                $no++;
                for ($i = 1; $i <= $total_krit; $i++) {
                  $col = "C$i";
                  array_push($X[$i], round($data->$col, 2));
                }
              ?>
                <tr>
                  <td class="no-cell"><?php echo $no; ?></td>
                  <td class="alt-cell"><?php echo $data->nama_alternatif; ?></td>
                  <?php
                  for ($i = 1; $i <= $total_krit; $i++) {
                    $col = "C$i";
                    echo "<td class='nilai-cell'>" . round($data->$col, 2) . "</td>";
                  }
                  ?>
                  <td>
                    <a href="hapusnilai.php?id=<?php echo $data->id_alternatif; ?>" 
                    class="btn-delete" 
                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                    Hapus
                    </a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>

</html>