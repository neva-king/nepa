<?php
/* Nama: Neva Radin Nayaka
   Kelas: X SIJA 1
*/
$link = mysqli_connect("localhost", "root", "", "ujian_neva");

if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

$sql = "SELECT * FROM kategori_kelompok";
if($result = mysqli_query($link, $sql)){
    if(mysqli_num_rows($result) > 0){
        echo "<table border=0 cellpadding=5>";
        while($row = mysqli_fetch_array($result)){
            echo "<tr>";
            echo "<td><a href='main.php?kode=" . urlencode($row['kode']) . "'>" . $row['kompetensi'] . "</a></td>";
            echo "</tr>";
        }
        echo "</table>";
        mysqli_free_result($result);
    } else{
        echo "No records matching your query were found.";
    }
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
}

?>