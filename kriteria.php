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
  <title>Kriteria - SPK SAW</title>
</head>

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
  .spk-description {
    background: linear-gradient(135deg, #e8f4f8 0%, #d4eef5 100%);
    border-left: 4px solid #167395;
    padding: 15px 20px;
    border-radius: 0 10px 10px 0;
    margin-bottom: 25px;
    color: #2c3e50;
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
  }
  .spk-table thead th {
    background: linear-gradient(135deg, #167395 0%, #1a8ab0 100%);
    color: white;
    padding: 15px 12px;
    text-align: center;
    font-weight: 600;
    font-size: 0.9rem;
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
    padding: 15px 12px;
    text-align: center;
    border-bottom: 1px solid #e9ecef;
    color: #2c3e50;
    vertical-align: middle;
  }
  .spk-table tbody tr:last-child td {
    border-bottom: none;
  }
  .no-cell {
    font-weight: 700;
    color: #167395;
    width: 60px;
  }
  .kriteria-cell {
    font-weight: 600;
    text-align: left !important;
    padding-left: 20px !important;
  }
  .bobot-cell {
    font-weight: 700;
    color: #28a745;
  }
  .atribut-benefit {
    background: linear-gradient(135deg, #167395 0%, #167395 100%);
    color: white;
    padding: 5px 15px;
    border-radius: 15px;
    font-weight: 600;
    font-size: 0.85rem;
  }
  .atribut-biaya {
    background: linear-gradient(135deg, #167395 0%, #167395 100%);
    color: white;
    padding: 5px 15px;
    border-radius: 15px;
    font-weight: 600;
    font-size: 0.85rem;
  }
.btn-action {
    padding: 8px 12px;
    border-radius: 8px;
    border: none;
    margin-right: 5px; /* jarak antar tombol */
    transition: all 0.3s ease;
    display: inline-block;
}
  .btn-edit {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
  }
  .btn-delete {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: white;
  }
  .btn-action:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  }

</style>

<body>
  <br>
  <div class="spk-container">
    <div class="spk-card">
      <div class="spk-card-header">
        <h3>Data Kriteria</h3>
        <div class="subtitle">Daftar kriteria beserta bobot dan kategori</div>
      </div>

      <div class="spk-card-body">
        <a href="dashboard.php?url=tambahkriteria" class="spk-btn">
          <i class="fas fa-plus-circle"></i> Tambah Kriteria Baru
        </a>

        <div class="spk-description">
          <strong>Keterangan:</strong> Tabel berikut menampilkan <strong>Bobot Preferensi</strong> dari setiap kriteria.
          Bobot menentukan tingkat kepentingan kriteria dalam perhitungan SAW.
        </div>

        <div class="table-responsive">
          <table class="spk-table">
            <thead>
              <tr>
                <th>No</th>
                <th style="text-align: left;">Kriteria</th>
                <th>Bobot</th>
                <th>Kategori</th>
                <th style="width: 300px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              require 'config/koneksi.php';
              $no = 0;
              $sql = mysqli_query($conn, "select * from kriteria ORDER BY id_kriteria");
              while ($data = mysqli_fetch_array($sql)) {
                $no++;
                $atribut_class = ($data['atribut'] == 'benefit') ? 'atribut-benefit' : 'atribut-biaya';
                $atribut_icon = ($data['atribut'] == 'benefit') ? '📈' : '📉';
              ?>
                <tr>
                  <td class="no-cell"><?php echo $no; ?></td>
                  <td class="kriteria-cell"><?php echo $data['kriteria']; ?></td>
                  <td class="bobot-cell"><?php echo number_format($data['bobot'], 3); ?></td>
                  <td>
                    <span class="<?php echo $atribut_class; ?>">
                      <?php echo $atribut_icon . ' ' . ucfirst($data['atribut']); ?>
                    </span>
                  <td>
                 <a href="dashboard.php?url=editkriteria&id=<?php echo $data['id_kriteria']; ?>" class="btn-action btn-edit">Edit</a>
                  <a href="hapuskriteria.php?id=<?php echo $data['id_kriteria']; ?>" class="btn-action btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
</html>