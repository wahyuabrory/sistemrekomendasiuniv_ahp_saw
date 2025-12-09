# Sistem Pendukung Keputusan (SPK) - Rekomendasi Universitas Terbaik

Project ini adalah aplikasi berbasis web yang dibangun untuk memenuhi **Tugas Akhir (UAS) Mata Kuliah Sistem Pendukung Keputusan**. Aplikasi ini bertujuan untuk membantu calon mahasiswa dalam menentukan universitas terbaik berdasarkan kriteria-kriteria tertentu menggunakan metode ilmiah.

## 🧠 Metode yang Digunakan

Sistem ini menggabungkan dua metode SPK yang populer untuk mendapatkan hasil yang akurat:

1.  **AHP (Analytical Hierarchy Process):** Digunakan untuk menentukan **Bobot Kriteria**. Pengguna membandingkan tingkat kepentingan antar kriteria (Pairwise Comparison) untuk mendapatkan nilai bobot yang konsisten.
2.  **SAW (Simple Additive Weighting):** Digunakan untuk **Perangkingan Alternatif**. Metode ini mencari penjumlahan terbobot dari rating kinerja pada setiap alternatif pada semua atribut.

## ⚙️ Mekanisme & Alur Kerja Sistem

Berikut adalah langkah-langkah penggunaan aplikasi ini:

1.  **Manajemen Data (CRUD):**
    *   **Alternatif:** Input data universitas yang akan dinilai.
    *   **Kriteria:** Input kriteria penilaian (contoh: Akreditasi, Fasilitas, Biaya, Lokasi, Dosen S3) dan tentukan atributnya (Benefit/Cost).

2.  **Pembobotan Kriteria (AHP):**
    *   Masuk ke menu "Pembobotan Kriteria".
    *   Isi matriks perbandingan berpasangan antar kriteria.
    *   Sistem akan menghitung bobot prioritas dan melakukan **Uji Konsistensi (CR)**. Jika konsisten (CR < 0.1), bobot akan disimpan ke database.

3.  **Penilaian Matriks Keputusan:**
    *   Isi nilai untuk setiap universitas berdasarkan kriteria yang ada.
    *   Sistem menyediakan panduan nilai (skala 1-5) untuk memudahkan input.

4.  **Normalisasi & Perangkingan (SAW):**
    *   **Matriks Ternormalisasi (R):** Sistem mengubah nilai input menjadi skala 0-1.
        *   *Benefit:* Nilai dibagi Nilai Max.
        *   *Cost:* Nilai Min dibagi Nilai.
    *   **Nilai Preferensi (P):** Matriks ternormalisasi dikalikan dengan Bobot AHP.
    *   Hasil akhir berupa urutan ranking universitas dari nilai tertinggi ke terendah.

## 🛠️ Teknologi

*   **Bahasa Pemrograman:** PHP (Native)
*   **Database:** MySQL / MariaDB
*   **Frontend:** HTML, CSS, Bootstrap (SB Admin 2 Template)
*   **Server:** Apache (XAMPP/Laragon)

## 🚀 Cara Instalasi

1.  Pastikan Web Server (Apache) dan MySQL sudah berjalan.
2.  Import database `database/spksaw.sql` ke phpMyAdmin.
3.  Sesuaikan konfigurasi database di `config/koneksi.php` jika diperlukan.
4.  Buka aplikasi di browser (misal: `localhost/spk-uas`).
5.  Login dengan akun default (lihat tabel `users` di database).

---

## 👥 Anggota Kelompok

Project ini disusun oleh:

1.  **Puti Tsabita Najwa Arief** - 22082010048
2.  **Muhammad Rakha Naufal** - 22082010060
3.  **Marisca Amanda Hidayat** - 22082010065
4.  **Moh. Wahyu Abrory** - 22082010075

