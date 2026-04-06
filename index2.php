<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        line-height: 1.5;
        margin: 0;
        padding-top: 100px;
        text-align: center;
        background-image: url('image.png');
        background-size: cover;
        background-attachment: fixed;
    }

    fieldset {
        width: 690px;
        background-color: white;
        margin: auto;
        padding: 20px;
        border: 2px solid rgb(0, 0, 0);
        border-radius: 10px;
    }

    p {
        color: black;
    }
    legend {
        font-weight: bold;
        font-size: 20px;
        color: black;
    }

    input[type="button"] {
        margin: 5px 5px;
        padding: 10px 10px;
        font-size: 14px;
        border: 1px solid #999;
        border-radius: 5px;
        background-color: #e0e0e0;
        cursor: pointer;
    }

    input[type="button"]:hover {
        background-color:rgb(189, 189, 189);
    }
    </style>
</head>
<body>

<fieldset><legend align="center">Sejarah Penemuan Dunia</legend>
<p align="left">Halo! Selamat datang di website data sejarah penemuan dari seluruh dunia.
Website ini saya buat untuk menyimpan informasi penting tentang penemuan-penemuan hebat, siapa tokohnya, asalnya dari mana, dan di bidang apa.
Tujuannya supaya kita bisa tahu dan menghargai penemuan yang telah membawa perubahan besar di dunia.
Kamu bisa input data dan lihat daftar penemuan, sealamat bergabung</p></fieldset>
    
<fieldset><legend>Database Penemuan Di Dunia</legend>
    <table width="376" border="0" align="center">
        <tr>
            <td>
                <input type="button" value="Input Data" onclick="window.location.href='halaman_input.php';">
                <input type="button"  value="Lihat Data" onclick="window.location.href='halaman_lihat.php';">
                <input type="button" value="Lihat Data Tahun" onclick="window.location.href='halaman_lihat_tahun.php';">
        </td></tr>
    </table>
</form>
</fieldset>
<?php echo "<br><br><input type='button' width='203' value='Exit' onclick=\"window.location.href='index.php'\">";?>
</body>
</html>