<?php

$link = mysqli_connect("localhost", "root", "", "ujian_neva");
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

$no      = $_POST['no'] ?? '';
$kode    = $_POST['kode'] ?? '';
$kompetensi    = $_POST['kompetensi'] ?? '';
$nis   = $_POST['nis'] ?? '';
$nama = $_POST['nama'] ?? '';
$tahun_angkatan   = $_POST['tahun_angkatan'] ?? '';
$file_foto  = $_POST['file_foto'] ?? '';

$stmt = mysqli_prepare(
    $link,
    "INSERT INTO neva_xsija1 (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
     VALUES (?, ?, ?, ?, ?, ?)"
);

if ($stmt === false) {
    die("ERROR: Could not prepare query. " . mysqli_error($link));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssss",
    $kode,
    $kompetensi,
    $nis,
    $nama,
    $tahun_angkatan,
    $file_foto
);

if (mysqli_stmt_execute($stmt)) {
    echo "Data berhasil disimpan.";
    echo "<br><a href='tambah_database.php'>Kembali ke Form</a>";
    echo "<br><a href='main.php?kode=" . urlencode($kode) . "'>Lihat Data</a>";
} else {
    echo "ERROR: Could not insert records. " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($link);
?>