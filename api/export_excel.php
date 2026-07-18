<?php
session_start();
include "koneksi.php";

$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Absensi_$bulan-$tahun.xls");

echo "<table border='1'>";

echo "
<tr>
<th>No</th>
<th>Nama</th>
<th>NIM</th>
<th>Tanggal</th>
<th>Jam Masuk</th>
<th>Jam Keluar</th>
<th>Status</th>
<th>Liveness</th>
</tr>
";

$query = mysqli_query($conn,"
SELECT
k.nama,
k.nim,
a.tanggal,
a.jam_masuk,
a.jam_keluar,
a.status,
a.liveness_status

FROM absensi a

JOIN mahasiswa k
ON a.mahasiswa_id=k.id

WHERE MONTH(a.tanggal)='$bulan'
AND YEAR(a.tanggal)='$tahun'

ORDER BY a.tanggal DESC
");

$no=1;

while($d=mysqli_fetch_assoc($query)){

echo "<tr>";

echo "<td>".$no++."</td>";

echo "<td>".$d['nama']."</td>";

echo "<td>".$d['nim']."</td>";

echo "<td>".$d['tanggal']."</td>";

echo "<td>".$d['jam_masuk']."</td>";

echo "<td>".$d['jam_keluar']."</td>";

echo "<td>".$d['status']."</td>";

echo "<td>".$d['liveness_status']."</td>";

echo "</tr>";

}

echo "</table>";
?>