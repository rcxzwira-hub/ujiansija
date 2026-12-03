<?php
$conn = mysqli_connect("localhost", "root", "", "ujian_banyu");

$data_kompetensi = explode("|", $_POST['kompetensi']);
$kode = $data_kompetensi[0] ?? '';
$kompetensi = $data_kompetensi[1] ?? '';

$nis = $_POST['nis'];
$nama = $_POST['nama'];
$tahun_angkatan = (int) $_POST['tahun_angkatan'];

$file_foto = basename($_FILES['file_foto']['name']);
$tmp = $_FILES['file_foto']['tmp_name'];

if (move_uploaded_file($tmp, "foto/" . $file_foto)) {
    $file_db = $file_foto;
    
    $simdb = "INSERT INTO nama_kelas (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
              VALUES ('$kode', '$kompetensi', '$nis', '$nama', '$tahun_angkatan', '$file_db')";

    if (mysqli_query($conn, $simdb)) {
        echo "Data sudah tersimpan.<br>";
    } else {
        echo "Gagal simpan: " . mysqli_error($conn);
    }
} else {
    echo "Upload file gagal.";
}
?>