<?php
//sambungan ke database
$conn = mysqli_connect("localhost", "root", "", "tempahan_makanan");

if (!$conn) {
    die("Connection failed:" . mysqli_connect_error());
}

$nama = $_POST['nama'];
$menu = $_POST['menu'];

//masukkan data dalam table tempahan
$tempahan = "INSERT INTO tempahan (nama, menu)
VALUES ('$nama', '$menu')";
$result = mysqli_query($conn,$tempahan);

echo "<script>
    alert('Tempahan berjaya!');
    window.location='index.php';
    </script>";
?>