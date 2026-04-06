<?php
include_once "koneksi.php";
$server=$_SERVER['PHP_SELF'];
?>

<style>
    body {
        background-image: url('image.png');
        background-size: cover;
        background-attachment: fixed;        font-family: Arial, sans-serif;
        line-height: 1.5;
        margin: 0;
        padding-top: 100px;
        text-align: center;
    }

    fieldset {
        width: 500px;
        margin: auto;
        padding: 20px;
        background-color: white;
        border: 2px solid rgb(0, 0, 0);
        border-radius: 10px;
        box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
    }

    legend {
        font-weight: bold;
        font-size: 18px;
    }

    input[type="button"] {
        margin: 10px 5px;
        padding: 10px 20px;
        font-size: 14px;
        border: 1px solid #999;
        border-radius: 5px;
        background-color: #e0e0e0;
        cursor: pointer;
    }

    input[type="button"]:hover {
        background-color:rgb(189, 189, 189);
    }

        table {
        width: 800px;
        margin: auto;
        padding: 20px;
        background-color: white;
        border-collapse: collapse;
    }

    h4 {
        font-weight: bold;
        font-size: 18px;
        text-align: center;
    }

    </style>

<fieldset><legend>Cari Penemuan berdasarkan tahun</legend>
<form action="<?php echo $server;?>" method="post">
    <table width="376" border="0" align="left">
        <tr>
            <td>Tahun Penemuan</td>
            <td>:</td>
            <td><input type="number" name="tahun" id="fieldset" required></td>
            <td><input type="submit" name="button" id="button" value="Cari"></td>
        </tr>
    </table>
</form>
</fieldset>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tahun'])){
    $tahun = $_POST['tahun'];
    $query = "SELECT * FROM sj_penemuan WHERE tahun = '$tahun'";
    $hasil = mysqli_query($conn, $query);

    if (mysqli_num_rows($hasil)>0){
        echo "<fieldset><legend>Penemuan pada tahun $tahun</legend>
        <table width='376' border='1'>
        <tr>
        <th>No</th>
        <th>Tahun</th>
        <th>Penemuan</th>
        <th>Bidang</th>
        <th>Nama Tokoh</th>
        <th>Jenis Kelamin</th>
        <th>Asal Tokoh</th>
        </tr>";
        
        $no = 1;
        while ($tampil=mysqli_fetch_array($hasil)){
            echo "<tr>
            <td>$no</td>
            <td>{$tampil['tahun']}</td>
            <td>{$tampil['penemuan']}</td>
            <td>{$tampil['bidang']}</td>
            <td>{$tampil['nama_tokoh']}</td>
            <td>{$tampil['jk']}</td>
            <td>{$tampil['asal_tokoh']}</td>
            </tr>";
            $no++;
        }
        echo "</table>
        </fieldset>";
    } else {
        echo "<fieldset><legend>Penemuan pada tahun $tahun</legend>
        <p><b>Tidak ada data penemuan pada tahun $tahun</b></p></fieldset>";
    } echo "<br><br><input type='button' width='203' value='Kembali' onclick=\"window.location.href='index2.php'\">";

}
?>