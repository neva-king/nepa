<?php

$link = mysqli_connect("localhost", "root", "", "ujian_neva");
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
$id = $_GET['hapus_id'];

$query = mysqli_prepare(
    $link,
    "DELETE FROM neva_xsija1 WHERE no =?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);
echo "Data berhasil dihapus"; 
echo "<br> <a href='tampil_modi_database.php'>Lihat Tabel</a>";
?>