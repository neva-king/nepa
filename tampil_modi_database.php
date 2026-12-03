<!DOCTYPE html>
<html>
<head>
    <title>Tabel Hasil</title>
</head>
<body>

<?php
$link = mysqli_connect("localhost", "root", "", "ujian_neva");
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

$sql = "SELECT * FROM neva_xsija1";

if ($result = mysqli_query($link, $sql)) {

    if (mysqli_num_rows($result) > 0) {

        echo "<table border='1' cellpadding='8'>";
        echo "<tr>";
        echo "<th>no</th>";
        echo "<th>kode</th>";
        echo "<th>kompetensi</th>";
        echo "<th>nis</th>";
        echo "<th>nama</th>";
        echo "<th>tahun_angkatan</th>";
        echo "<th>file_foto</th>";
        echo "<th>Modify</th>";
        echo "</tr>";

        while ($row = mysqli_fetch_assoc($result)) {

            echo "<tr>";
            echo "<td>" . $row['no'] . "</td>";
            echo "<td>" . htmlspecialchars($row['kode']) . "</td>";
            echo "<td>" . htmlspecialchars($row['kompetensi']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nis']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
            echo "<td>" . htmlspecialchars($row['tahun_angkatan']) . "</td>";
            echo "<td>" . htmlspecialchars($row['file_foto']) . "</td>";

            echo "<td>";
            echo "<a href='edit.php?edit_id=" . $row['no'] . "'>Edit  </a>";
            echo " / ";
            echo "<A href='delete.php?hapus_id=" . $row['no'] . "'>hapus</a>";
            echo "</td>";
            
            echo "</tr>";
        }

        echo "</table>";

        mysqli_free_result($result);

    } else {
        echo "Belum ada data.";
    }

} else {
    echo "ERROR: " . mysqli_error($link);
}

mysqli_close($link);
?>

<p>Untuk mengisi tabel silahkan
<a href="tambah_database.php">klik di sini</a>
</p>

</body>
</html>
