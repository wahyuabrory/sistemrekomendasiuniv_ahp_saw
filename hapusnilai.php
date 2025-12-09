<?php 
require 'config/koneksi.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']); 

    $sql = mysqli_query($conn, "DELETE FROM matriks WHERE id_alternatif = $id");

    if($sql){
        echo "<script>alert('Data Berhasil Dihapus'); window.location = 'dashboard.php?url=mtrx_keputusan';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location = 'dashboard.php?url=mtrx_keputusan';</script>";
}
?>
