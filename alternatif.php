<style>

.spk-container {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin-top: 20px; 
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
    margin-bottom: 20px;
    color: #2c3e50;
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
    padding: 12px 10px;
    text-align: center;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
}
.spk-table tbody tr:nth-child(even) {
    background-color: #f8f9fa;
}
.spk-table tbody tr:hover {
    background-color: #e3f2fd;
    transform: scale(1.01);
    transition: all 0.3s ease;
}
.spk-table tbody td {
    padding: 12px 10px;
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
    width: 50px;
}
.alt-cell {
    font-weight: 500;
    text-align: left !important;
    padding-left: 10px !important;
}
.btn-action {
    padding: 8px 12px;
    border-radius: 8px;
    border: none;
    margin: 0 3px;
    transition: all 0.3s ease;
    display: inline-block;
    text-decoration: none;
    color: white;
}
.btn-edit {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}
.btn-delete {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
}
.btn-action:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}
.spk-btn {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    margin-bottom: 20px;
}
.table-responsive {
    overflow-x: auto;
}
</style>

<div class="spk-container">
    <div class="spk-card">
        <div class="spk-card-header">
            <h3>Data Alternatif</h3>
            <div class="subtitle">Daftar Universitas yang akan dievaluasi</div>
        </div>
        <div class="spk-card-body">
            <a href="dashboard.php?url=tambahalternatif" class="spk-btn">
                <i class="fas fa-plus-circle"></i> Tambah Universitas Baru
            </a>

            <div class="spk-description">
                <strong>Keterangan:</strong> Tabel berikut menampilkan <strong>nama-nama universitas</strong> yang akan dievaluasi menggunakan metode SAW (Simple Additive Weighting).
            </div>

            <div class="table-responsive">
                <table class="spk-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th style="text-align: left;">Nama Universitas</th>
                            <th style="width: 300px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require 'config/koneksi.php';
                        $no = 0;
                        $sql = mysqli_query($conn, "select * from alternatif");
                        while ($data = mysqli_fetch_array($sql)) {
                            $no++;
                        ?>
                        <tr>
                            <td class="no-cell"><?php echo $no; ?></td>
                            <td class="alt-cell"><?php echo $data['nama_alternatif']; ?></td>
                            <td>
                                <a href="dashboard.php?url=editalternatif&id=<?php echo $data['id_alternatif']; ?>" class="btn-action btn-edit">Edit</a>
                                <a href="hapusalternatif.php?id=<?php echo $data['id_alternatif']; ?>" class="btn-action btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
