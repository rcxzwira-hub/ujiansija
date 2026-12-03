<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_banyu";

$link = mysqli_connect($host, $user, $pass, $database);

if (isset($_GET['pilno']) && $_GET['pilno'] != '') {
    $pilno = mysqli_real_escape_string($link, $_GET['pilno']);
    
    // Menghapus data berdasarkan kolom 'no' yang dikirim lewat 'pilno'
    $sql = "DELETE FROM nama_kelas WHERE no = '$pilno'";
    
    if (mysqli_query($link, $sql)) {
        
            header("Location: " . $_SERVER['HTTP_REFERER']);
       ;
    } else {
        echo "Gagal menghapus: " . mysqli_error($link);
    }
}
?>