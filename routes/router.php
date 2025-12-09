<?php
require 'config/koneksi.php';

$jumlahKriteria = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kriteria"));
$jumlahAlternatif = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM alternatif"));
if (isset($_GET['url']))
{
	$url=$_GET['url'];

	switch($url)
	{  
		case 'alternatif';
		include 'alternatif.php';
		break;

		case 'tambahalternatif';
		include 'tambahalternatif.php';
		break;

		case 'editalternatif';
		include 'editalternatif.php';
		break;

        case 'kriteria';
		include 'kriteria.php';
		break;

		case 'tambahkriteria';
		include 'tambahkriteria.php';
		break;

		case 'editkriteria';
		include 'editkriteria.php';
		break;

		case 'mtrxkeputusan';
		include 'mtrx_keputusan.php';
		break;

		case 'tambahnilai';
		include 'tambahnilai.php';
		break;

		case 'mtrxternormalisasi';
		include 'mtrx_ternormalisasi.php';
		break;

		case 'nilaipreferensi';
		include 'nilaipreferensi.php';
		break;

		case 'bobot':
    	require 'bobot.php';
    	break;

  		case 'ahp_hitung':
   	 	require 'ahp_hitung.php';
    	break;
	}
}
else
{
	?>
    <br>
<div class="mb-4 text-center">
    <h3 style="font-weight:bold; color:#154a6e;">SISTEM PENDUKUNG KEPUTUSAN UNIVERSITAS TERBAIK DI INDONESIA</h3>
    <p style="font-size:1.1rem; color:#0d4f66; margin-bottom:5px;">Metode SAW (Simple Additive Weighting)</p>
    <p style="font-size:1.2rem;">Selamat Datang <strong style="color:#154a6e;"><?php echo $_SESSION['username']; ?></strong>!</p>
</div>

<div class="row text-center" style="margin-top:30px;">
    <div class="col-md-6 mb-3">
        <div style="background: linear-gradient(135deg, #167395, #1a8ab0); color:white; padding:25px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1);">
            <h4 style="margin:0; font-weight:bold;"><?php echo $jumlahKriteria; ?></h4>
            <p style="margin:0; font-size:1rem;">Kriteria</p>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div style="background: linear-gradient(135deg, #167395, #1a8ab0); color:white; padding:25px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1);">
            <h4 style="margin:0; font-weight:bold;"><?php echo $jumlahAlternatif; ?></h4>
            <p style="margin:0; font-size:1rem;">Alternatif</p>
        </div>
    </div>
</div>

<?php  
}
?>