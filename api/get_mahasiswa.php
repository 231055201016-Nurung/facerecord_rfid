<?php

include 'koneksi.php';

$data = [];

$query = mysqli_query($conn, "SELECT id,nama,nim,descriptor FROM mahasiswa");

while($row = mysqli_fetch_assoc($query)){

    $row['descriptor'] = json_decode($row['descriptor']);

    $data[] = $row;
}

echo json_encode($data);

?>