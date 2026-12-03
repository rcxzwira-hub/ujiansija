<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_banyu";

$link = mysqli_connect($host, $user, $pass, $database);

$filter_kompetensi = '';
if (isset($pilno) && $pilno !== '') {
    $filter_kompetensi = $pilno;
} elseif (isset($_GET['pilno']) && $_GET['pilno'] !== '') {
    $filter_kompetensi = $_GET['pilno'];
}

if ($filter_kompetensi !== '') {
    $filter_kompetensi = trim($filter_kompetensi, "[] ");
    $filter_kompetensi_escaped = mysqli_real_escape_string($link, $filter_kompetensi);
    $sql = "SELECT * FROM nama_kelas WHERE kompetensi = '$filter_kompetensi_escaped'";
} else {
    $sql = "SELECT * FROM nama_kelas";
}

if ($result = mysqli_query($link, $sql)) {
    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='10' cellspacing='0' width='100%'>";
        echo "<tr>";
        echo "<th>No</th>";
        echo "<th>kode</th>";
        echo "<th>kompetensi</th>";
        echo "<th>nis</th>";
        echo "<th>nama</th>";
        echo "<th>tahun_angkatan</th>";
        echo "<th>file_foto</th>";
        echo "<th colspan='2'></th>";
        echo "</tr>";

        while ($row = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>" . $row['no'] . "</td>";
            echo "<td>" . $row['kode'] . "</td>";
            echo "<td>" . $row['kompetensi'] . "</td>";
            echo "<td>" . $row['nis'] . "</td>";
            echo "<td>" . $row['nama'] . "</td>";
            echo "<td>" . $row['tahun_angkatan'] . "</td>";
            echo "<td>" . $row['file_foto'] . "</td>";
            echo "<td><img src='foto/" . $row['file_foto'] . "' width='100' height='100'></td>";
            // Tombol delete juga mengirim parameter 'pilno' berisi nomor baris
            echo "<td><a href='delete.php?pilno=" . $row['no'] . "'>Delete</a></td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Data tidak ditemukan.";
    }
}
?>