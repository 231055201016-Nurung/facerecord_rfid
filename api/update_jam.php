<?php

include 'koneksi.php';


$jam_masuk = $_POST['jam_masuk'];

$batas_telat = $_POST['batas_telat'];

$jam_pulang = $_POST['jam_pulang'];



mysqli_query($conn,"
UPDATE pengaturan_jam

SET

jam_masuk='$jam_masuk',

batas_telat='$batas_telat',

jam_pulang='$jam_pulang'

WHERE id=1
");



header("location:pengaturan_jam.php");


?>