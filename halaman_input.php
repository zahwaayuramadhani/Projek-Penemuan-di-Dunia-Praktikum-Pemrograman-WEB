<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
        background-image: url('image.png');
        background-size: cover;
        background-attachment: fixed;        font-family: Arial, sans-serif;
        line-height: 1.5;
        margin: 0;
        padding-top: 100px;
        text-align: left;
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

    input[type="button"]:hover {
        background-color:rgb(189, 189, 189);
    }

    input[type="button"] {
    margin: 1px;
    padding: 10px 20px;
    font-size: 14px;
    border: 1px solid #999;
    border-radius: 5px;
    background-color: #e0e0e0;
    cursor: pointer;
    margin-left: 29%;
    }
    
    </style>
</head>
<body>
    
<fieldset><legend>Silahkan Isi Sejarah Penemuan</legend>
<form action="proses_data.php" method="post">
    <table width="376" border="0" align="left">
        <tr>
            <td width="143">Tahun </td>
            <td width="8">:</td>
            <td width="203"><input type="number" name="tahun" id="textfield"></td>
        </tr>
        <tr>
            <td>Nama Penemuan</td>
            <td>:</td>
            <td><input type="text" name="penemuan" id="textfield2"></td>
        </tr>
        <tr>
            <td>Bidang</td>
            <td>:</td>
            <td><select name="bidang" id="select">
                <option>Ilmu Pengetahuan</option>
                <option>Teknologi</option>
                <option>Transportasi</option>
                <option>Kesehatan & Kedokteran</option>
                <option>Komunikasi & Informasi</option>
                <option>Energi</option>
                <option>Matematika & Logika</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Nama Tokoh</td>
            <td>:</td>
            <td><input type="text" name="nama_tokoh" id="textfield4"></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td><input type="radio" name="jk" id="radio" value="Laki-laki">Laki-laki<br>
            <input type="radio" name="jk" id="radio" value="Perempuan">Perempuan<br></td>
        </tr>
        <tr>
            <td>Asal Tokoh</td>
            <td>:</td>
            <td><input type="text" name="asal_tokoh" id="textfield6"></td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td><input type="submit" name="button" id="button" value="Simpan">
            <input type="reset" name="button2" id="button2" value="Batal">
        </tr>
    </table>
</form>
</fieldset>
<?php echo "<br><br><input type='button' width='203' value='Kembali' onclick=\"window.location.href='index2.php'\">";?>

</body>
</html>