<!DOCTYPE html>
<html>
<body align="center">
<?php
/* Nama : Neva radin nayaka
   Kelas : X SIJA 1 */
$link = mysqli_connect("localhost", "root", "", "ujian_neva");
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

$no = "";
$kode = "";
$kompetensi = "";
$nis = "";
$nama = "";
$tahun_angkatan = "";
$file_foto = "";

$id_edit = isset($_GET['edit_id']) ? $_GET['edit_id'] : 0;

$query = mysqli_prepare($link, "SELECT * FROM neva_xsija1 WHERE no = ?");
mysqli_stmt_bind_param($query, "i", $id_edit);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);

while($data = mysqli_fetch_assoc($result)) {
    $no = $data["no"];
    $kode = $data["kode"];
    $kompetensi = $data['kompetensi'];
    $nis = $data["nis"];
    $nama = $data["nama"];
    $tahun_angkatan = $data["tahun_angkatan"];
    $file_foto = $data["file_foto"];
}
?>

<form action="proses_simpan.php" method="post" enctype="multipart/form-data">
    <table align="center" border="1">
        <input type="hidden" name="no" value="<?php echo $no; ?>">
        <tr>
            <td colspan="3"><h3>Form Input Profil</h3></td>
        </tr>
        <tr>
            <td>kode</td>
            <td>:</td>
            <td><input type="text" name="kode" id="kode" value="<?php echo $kode; ?>" readonly></td>
        </tr>
        <tr> 
            <td>kompetensi</td>
            <td>:</td>
            <td>
                <select name="kompetensi" id="kompetensi" onchange="isiKode()">
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="SIJA" <?php echo ($kompetensi == 'SIJA') ? 'selected' : ''; ?>>SIJA</option>
                    <option value="TKJ" <?php echo ($kompetensi == 'TKJ') ? 'selected' : ''; ?>>TKJ</option>
                    <option value="RPL" <?php echo ($kompetensi == 'RPL') ? 'selected' : ''; ?>>RPL</option>
                    <option value="DKV" <?php echo ($kompetensi == 'DKV') ? 'selected' : ''; ?>>DKV</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>nis</td>
            <td>:</td>
            <td><input type="text" name="nis" value="<?php echo $nis; ?>"></td>
        </tr>
        <tr>
            <td>nama</td>
            <td>:</td>
            <td><input type="text" name="nama" value="<?php echo $nama; ?>"></td>
        </tr>
        <tr>
            <td>tahun_angkatan</td>
            <td>:</td>
            <td><input type="text" name="tahun_angkatan" value="<?php echo $tahun_angkatan; ?>"></td>
        </tr>
        <tr>
            <td>file_foto</td>
            <td>:</td>
            <td><input type="text" name="file_foto" value="<?php echo $file_foto; ?>"></td>
        </tr>
        <tr>
            <td colspan="3">
                <input type="submit" name="submit" value="send">
                <input type="reset" name="reset" value="clear">
            </td>     
        </tr>
    </table>
</form> 

<script>
function isiKode() {
    var jurusan = document.getElementById("kompetensi").value;
    var inputKode = document.getElementById("kode");

    if (jurusan == "SIJA") {
        inputKode.value = "K01";
    } else if (jurusan == "TKJ") {
        inputKode.value = "Ko2";
    } else if (jurusan == "RPL") {
        inputKode.value = "Ko3";
    } else if (jurusan == "DKV") {
        inputKode.value = "Ko4";
    } else {
        inputKode.value = "";
    }
}
</script>

</body>
</html>
