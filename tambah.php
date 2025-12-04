<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Siswa</title>
    <style>
        body {
            background: linear-gradient(to right, #5AE8FF, #FFF27F);
            font-family: Arial;
        }

        .container {
            width: 40%;
            background: white;
            padding: 20px;
            margin: auto;
            margin-top: 50px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
        }

        table {
            width: 100%;
            font-size: 18px;
        }

        td {
            padding: 10px;
        }

        input[type="text"] {
            width: 95%;
            padding: 10px;
            font-size: 16px;
        }

        input[type="submit"] {
            padding: 8px 20px;
            font-size: 16px;
            cursor: pointer;
        }

        h2 {
            text-align: center;
        }

        a {
            text-decoration: none;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>si sekolah | tambah siswa</h2>
    <a href="index.php">kembali</a>
    <br/><br/>

    <form method="post" action="tambah_aksi.php">
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td><input type="text" name="nim"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>
</div>

</body>
</html>
