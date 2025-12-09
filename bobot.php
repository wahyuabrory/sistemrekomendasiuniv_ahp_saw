<?php if (!isset($_SESSION['username'])) return; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  body {
  font-family: Verdana;
  background: #f8f9fc;
  padding: 0px;
}
.bobot-container {
  background: linear-gradient(135deg, #167395 0%, #0d4f6b 100%);
  padding: 20px 10px;       
  border-radius: 15px;
  margin: 20px 0;
  box-shadow: none;
  text-align: center;
}
.bobot-title {
  color: white;
  font-weight: 700;
  margin: 5;             
  font-size: 1.3rem;
  line-height: 1.1;       
}
.bobot-subtitle {
  color: rgba(255, 255, 255, 0.9);
  margin: 2px 0 0 0;       
  font-size: 0.9rem;
  line-height: 1.1;
}
.alert-success {
  background: #28a745;
  color: #fff;
  padding: 20px;
  border-radius: 15px;
  text-align: center;
  font-weight: 600;
  margin: 20px auto;
  width: fit-content;
  box-shadow: none;   
}
.matrix-card {
  background: #fff;
  border-radius: 15px;
  padding: 25px;
  margin-top: 20px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  border: 1px solid #dee2e6;
}
.matrix-header {
  background: linear-gradient(135deg, #167395 0%, #0d4f6b 100%);
  color: white;
  padding: 10px 20px;
  border-radius: 10px;
  margin-bottom: 20px;
  text-align: center;
  font-weight: 600;
  box-shadow: none; 
}
.matrix-table {
  width: 100%;
  border-collapse: collapse;
  border: 1px solid #dee2e6;
  table-layout: fixed;  
}
.matrix-table th,
.matrix-table td {
  padding: 12px;
  text-align: center;
  border: 1px solid #dee2e6;
  font-size: 0.95rem;
  overflow: hidden;       
  white-space: nowrap;    
}
.matrix-table th {
  background: #0d4f6b;
  color: white;
  font-weight: 600;
}
.matrix-table td:first-child {
  font-weight: 600;
  background: #0d4f6b;
  color: white;
}
.matrix-table tbody tr:nth-child(odd) {
  background-color: #f8f9fa;
}
.matrix-table tbody tr:nth-child(even) {
  background-color: #ffffff;
}
.matrix-table tbody tr:hover {
  background-color: #e3f2fd;
  transition: all 0.3s ease;
}
.matrix-table input {
  border: 2px solid #167395;
  border-radius: 8px;
  padding: 5px;
  text-align: center;
  width: 100%;
  font-size: 0.9rem;
  transition: all 0.3s ease;
}
.matrix-table input:focus {
  outline: none;
  border-color: #0d4f6b;
  box-shadow: 0 0 10px rgba(22,115,149,0.2);
  transform: scale(1.03);
}
.diagonal-cell {
  background: #fff3cd;
  font-weight: 700;
  color: #856404;
  font-size: 1.1rem;
}
.btn-calculate {
  background: #167395;
  color: white;
  padding: 12px 30px;
  border-radius: 25px;
  border: none;
  font-weight: 600;
  display: block;
  margin: 30px auto 0 auto;
  transition: all 0.3s ease;
}
.btn-calculate:hover {
  background: #0d4f6b;
}

</style>
</head>
<body>

  <div class="bobot-container">
    <h4 class="bobot-title">Perhitungan Bobot Kriteria</h4>
    <p class="bobot-subtitle">Metode Analytical Hierarchy Process (AHP)</p>
  </div>

  <!-- Matrix Form -->
  <form action="?url=ahp_hitung" method="POST">
    <div class="matrix-card">
<h5 class="matrix-header">Matriks Perbandingan Berpasangan Kriteria</h5>

      <table id="ahpTable" class="matrix-table">
        <thead>
          <tr>
            <th>Kriteria</th>
            <th>Akreditasi</th>
            <th>Fasilitas</th>
            <th>Biaya</th>
            <th>Lokasi</th>
            <th>Dosen S3</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Akreditasi</td>
            <td class="diagonal-cell">1</td>
            <td><input type="number" name="m01" value="5" min="0.1" step="0.01"></td>
            <td><input type="number" name="m02" value="5" min="0.1" step="0.01"></td>
            <td><input type="number" name="m03" value="7" min="0.1" step="0.01"></td>
            <td><input type="number" name="m04" value="9" min="0.1" step="0.01"></td>
          </tr>
          <tr>
            <td>Fasilitas</td>
            <td class="auto"></td>
            <td class="diagonal-cell">1</td>
            <td><input type="number" name="m12" value="1" min="0.1" step="0.01"></td>
            <td><input type="number" name="m13" value="3" min="0.1" step="0.01"></td>
            <td><input type="number" name="m14" value="5" min="0.1" step="0.01"></td>
          </tr>
          <tr>
            <td>Biaya</td>
            <td class="auto"></td>
            <td class="auto"></td>
            <td class="diagonal-cell">1</td>
            <td><input type="number" name="m23" value="3" min="0.1" step="0.01"></td>
            <td><input type="number" name="m24" value="5" min="0.1" step="0.01"></td>
          </tr>
          <tr>
            <td>Lokasi</td>
            <td class="auto"></td>
            <td class="auto"></td>
            <td class="auto"></td>
            <td class="diagonal-cell">1</td>
            <td><input type="number" name="m34" value="3" min="0.1" step="0.01"></td>
          </tr>
      <td>Dosen S3</td>
            <td class="auto"></td>
            <td class="auto"></td>
            <td class="auto"></td>
            <td class="auto"></td>
            <td class="diagonal-cell">1</td>
          </tr>

        </tbody>
      </table>

      <button class="btn-calculate" type="submit">Hitung Bobot AHP</button>
    </div>
  </form>

<script>
// Script otomatis isi reciprocal
const table = document.getElementById('ahpTable');
const n = 5;

function updateReciprocals() {
  for (let i = 0; i < n; i++) {
    for (let j = 0; j < n; j++) {
      if (i > j) { 
        const rightInput = table.rows[j+1].cells[i].querySelector('input');
        const leftInput = table.rows[i+1].cells[j].querySelector('input');
        if (rightInput && rightInput.value != 0 && leftInput) {
          leftInput.value = (1 / parseFloat(rightInput.value)).toFixed(3);
        } else if (leftInput) {
          leftInput.value = '';
        }
      }
    }
  }
}

// Event listener untuk semua input
const inputs = table.querySelectorAll('input');
inputs.forEach(input => input.addEventListener('input', updateReciprocals));

// Inisialisasi pertama
updateReciprocals();
</script>

</body>
</html>
