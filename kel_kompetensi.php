<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_banyu";

$link = mysqli_connect($host, $user, $pass, $database);
$sql = "SELECT * FROM kategori_kelompok";

if ($result = mysqli_query($link, $sql)) {
    while ($row = mysqli_fetch_array($result)) {
        $jurusan_bersih = trim($row['kompetensi'], "[] ");
        
        // Mengirim parameter menggunakan nama 'pilno'
        echo "<a href='?pilno=" . $jurusan_bersih . "'>[" . $jurusan_bersih . "]</a><br>";
    }
}
?>