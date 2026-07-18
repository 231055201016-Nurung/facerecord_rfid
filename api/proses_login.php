<?php

session_start();

include 'koneksi.php';



$username = $_POST['username'];

$password = $_POST['password'];



$query=mysqli_query($conn,"
SELECT *
FROM admin
WHERE username='$username'
AND password='$password'
");



$data=mysqli_fetch_assoc($query);



if($data){


$_SESSION['admin'] = $data['username'];

$_SESSION['nama_admin'] = $data['nama_lengkap'];



header("location:dashboard.php");


}else{


echo "
<script>

alert('Username atau password salah');

window.location='login.php';

</script>
";


}


?>