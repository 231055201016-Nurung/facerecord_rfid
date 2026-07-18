<?php
session_start();

include "koneksi.php";
require('fpdf/fpdf.php');

$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');

$namaBulan = [
1=>"Januari",
2=>"Februari",
3=>"Maret",
4=>"April",
5=>"Mei",
6=>"Juni",
7=>"Juli",
8=>"Agustus",
9=>"September",
10=>"Oktober",
11=>"November",
12=>"Desember"
];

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

ORDER BY a.tanggal DESC,
a.jam_masuk ASC
");

$pdf = new FPDF('L','mm','A4');
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);

$pdf->Cell(0,10,'LAPORAN ABSENSI MAHASISWA',0,1,'C');

$pdf->SetFont('Arial','',11);

$pdf->Cell(0,8,
'Periode : '.$namaBulan[$bulan].' '.$tahun,
0,1,'C');

$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);

$pdf->SetFillColor(52,73,94);
$pdf->SetTextColor(255);

$pdf->Cell(10,8,'No',1,0,'C',true);
$pdf->Cell(55,8,'Nama',1,0,'C',true);
$pdf->Cell(35,8,'NIM',1,0,'C',true);
$pdf->Cell(30,8,'Tanggal',1,0,'C',true);
$pdf->Cell(30,8,'Jam Masuk',1,0,'C',true);
$pdf->Cell(30,8,'Jam Keluar',1,0,'C',true);
$pdf->Cell(30,8,'Status',1,0,'C',true);
$pdf->Cell(35,8,'Liveness',1,1,'C',true);

$pdf->SetFont('Arial','',10);

$pdf->SetTextColor(0);

$no=1;

while($d=mysqli_fetch_assoc($query)){

$pdf->Cell(10,8,$no++,1,0,'C');

$pdf->Cell(55,8,$d['nama'],1);

$pdf->Cell(35,8,$d['nim'],1);

$pdf->Cell(30,8,date('d-m-Y',strtotime($d['tanggal'])),1,0,'C');

$pdf->Cell(30,8,$d['jam_masuk'],1,0,'C');

$pdf->Cell(30,8,
$d['jam_keluar'] ? $d['jam_keluar'] : '-',
1,0,'C');

$pdf->Cell(30,8,$d['status'],1,0,'C');

$pdf->Cell(35,8,$d['liveness_status'],1,1,'C');

}

$pdf->Ln(10);

$pdf->SetFont('Arial','',11);

$pdf->Cell(230);

$pdf->Cell(40,7,'Administrator',0,1,'C');

$pdf->Ln(20);

$pdf->Cell(230);

$pdf->Cell(40,7,'(............................)',0,1,'C');

$pdf->Output(
'I',
'Laporan_Absensi_'.$bulan.'_'.$tahun.'.pdf'
);

?>