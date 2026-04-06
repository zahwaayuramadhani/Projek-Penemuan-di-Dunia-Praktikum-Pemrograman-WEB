<?php
include_once "koneksi.php";

if (isset($_GET['kode_sjp'])) {
    $kode_sjp = $_GET['kode_sjp'];

    $query = "SELECT * FROM sj_penemuan WHERE kode_sjp=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $kode_sjp);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);

    if ($tampil = mysqli_fetch_array($hasil)) {
?>

<fieldset><legend>Silahkan Ubah Isi Data Sejarah Penemuan</legend>
<form method="post">
    <!-- KODE SJP UNTUK EDIT -->
    <input type="hidden" name="kode_sjp" value="<?php echo $kode_sjp; ?>">
    
    <table width="376" border="0" align="left">
        <tr>
            <td width="143">Tahun</td>
            <td width="8">:</td>
            <td width="203"><input type="text" name="tahun" value="<?php echo $tampil['tahun']; ?>"></td>
        </tr>
        <tr>
            <td>Nama Penemuan</td>
            <td>:</td>
            <td><input type="text" name="penemuan" value="<?php echo $tampil['penemuan']; ?>"></td>
        </tr>
        <tr>
            <td>Bidang</td>
            <td>:</td>
            <td>
                <select name="bidang">
                    <?php
                    $bidang_opsi = [
                        "Ilmu Pengetahuan",
                        "Teknologi",
                        "Transportasi",
                        "Kesehatan & Kedokteran",
                        "Komunikasi & Informasi",
                        "Energi",
                        "Matematika & Logika"
                    ];
                    foreach ($bidang_opsi as $bidang) {
                        $selected = ($tampil['bidang'] == $bidang) ? "selected" : "";
                        echo "<option value='$bidang' $selected>$bidang</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Nama Tokoh</td>
            <td>:</td>
            <td><input type="text" name="nama_tokoh" value="<?php echo $tampil['nama_tokoh']; ?>"></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td>
                <input type="radio" name="jk" value="Laki-laki" <?php if ($tampil['jk'] == 'Laki-laki') echo 'checked'; ?>>Laki-laki<br>
                <input type="radio" name="jk" value="Perempuan" <?php if ($tampil['jk'] == 'Perempuan') echo 'checked'; ?>>Perempuan
            </td>
        </tr>
        <tr>
            <td>Asal Tokoh</td>
            <td>:</td>
            <td><input type="text" name="asal_tokoh" value="<?php echo $tampil['asal_tokoh']; ?>"></td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>
                <input type="submit" name="button" value="Simpan">
                <input type="reset" value="Batal">
            </td>
        </tr>
    </table>
</form>
</fieldset>

<br><br>
<input type="button" value="Kembali" onclick="window.location.href='halaman_lihat.php'">

</body>
</html>

<?php
include_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['button'])) {
    $kode_sjp=$_POST['kode_sjp'];
    $tahun = $_POST['tahun'];
    $penemuan = $_POST['penemuan'];
    $bidang = $_POST['bidang'];
    $nama_tokoh = $_POST['nama_tokoh'];
    $jk = $_POST['jk'];
    $asal_tokoh = $_POST['asal_tokoh'];

    if (!empty($_POST['kode_sjp'])) {
        $kode_sjp = $_POST['kode_sjp'];
        $query = "UPDATE sj_penemuan SET tahun=?, penemuan=?, bidang=?, nama_tokoh=?, jk=?, asal_tokoh=? WHERE kode_sjp=?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssssss", $tahun, $penemuan, $bidang, $nama_tokoh, $jk, $asal_tokoh, $kode_sjp);
    } else {
        $query = "INSERT INTO sj_penemuan (tahun, penemuan, bidang, nama_tokoh, jk, asal_tokoh) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssss", $tahun, $penemuan, $bidang, $nama_tokoh, $jk, $asal_tokoh);
    }

    if ($stmt) {
        $hasil = mysqli_stmt_execute($stmt);
        if ($hasil) {
            echo "<p>Data Berhasil Di Ubah</p>";
        } else {
            echo "<p>Gagal menyimpan data: " . mysqli_error($conn) . "</p>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<p>Gagal mempersiapkan query: " . mysqli_error($conn) . "</p>";
    }

    mysqli_close($conn);
}
    }}
?>