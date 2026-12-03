<?php
/* Nama: Neva Radin Nayaka
   Kelas: X SIJA 1
*/
$link = mysqli_connect("localhost", "root", "", "ujian_neva");
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

if(!isset($_GET['kode']) || $_GET['kode'] == ""){
    echo "Kode kompetensi belum dipilih.";
    exit;
}

$kode = mysqli_real_escape_string($link, $_GET['kode']);
$sql = "SELECT * FROM neva_xsija1 WHERE kode='$kode'";

if($result = mysqli_query($link, $sql)){

if(mysqli_num_rows($result) > 0){ 
       echo "<table align=center border=1>";
            echo "<tr>";
                echo "<th>no</th>";
                echo "<th>kode</th>";
                echo "<th>kompetensi</th>";
                echo "<th>nis</th>";
                echo "<th>nama</th>";
                echo "<th>tahun_angkatan</th>";
                echo "<th>file_foto</th>";
            echo "</tr>";
        while($row = mysqli_fetch_array($result)){
            echo "<tr>";
                echo "<td>" . $row['no'] . "</td>";
                echo "<td>" . $row['kode'] . "</td>";
                echo "<td>" . $row['kompetensi'] . "</td>";
                echo "<td>" . $row['nis'] . "</td>";
                echo "<td>" . $row['nama'] . "</td>";
                echo "<td>" . $row['tahun_angkatan'] . "</td>";
                echo "<td>" . $row['file_foto'] . "</td>";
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
