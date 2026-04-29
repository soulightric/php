<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman PHP Saya</title>
</head>
<body>
    <h1>Selamat Datang</h1>
    
    <?php
        // Ini adalah komentar satu baris
        $nama = "Pengunjung"; // Mendeklarasikan variabel
        
        // Menampilkan teks menggunakan echo
        echo "<p>Halo, " . $nama . "! Ini adalah halaman PHP sederhana.</p>";
        echo "<p>Hari ini tanggal: " . date('d-m-Y') . "</p>";
    ?>

</body>
</html>
