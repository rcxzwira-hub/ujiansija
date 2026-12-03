<table border="1">
<tr>
    <th>no</th>
    <th>kode</th>
    <th>kompetensi</th>
    <th>nis</th>
    <th>nama</th>
    <th>tahun_angkatan</th>
    <th>file_foto</th>
    <th>modify</th>
</tr>

<?php
$conn = mysqli_connect("localhost", "root", "", "ujian_banyu");

$database = "select * from nama_kelas";

$datres = mysqli_query($conn, $database);

if ( $datres=mysqli_query($conn,$database)) {
if (mysqli_num_rows($datres)) {

while ($datarr = mysqli_fetch_array($datres)) {

    echo "<tr>
        <td> $datarr[0] </td>
        <td> $datarr[1] </td>
        <td> $datarr[2] </td>
        <td> $datarr[3] </td>
        <td> $datarr[4] </td>
        <td> $datarr[5] </td>
      <td><img src='foto/" . $datarr[6] . "' width='50' height='50'></td>

        <td> <a href='delete.php?pilno=" . $datarr[0] . "'> delete </td>
     </tr>";
    }
} else {
    echo "data baris kosong" ;
}

}
else {
    echo "data base dan conection error" ;
}

?>

</table>