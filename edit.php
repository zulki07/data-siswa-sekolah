<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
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

        h2, h3 {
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
    <h2>si sekolah | edit siswa</h2>
    <a href="index.php">kembali</a>
    <h3>Edit data siswa</h3>

    <?php
    include 'koneksi.php';
    $id = $_GET['id'];
    $query = mysqli_query($koneksi,"SELECT * FROM siswa WHERE id='$id'");
    while($data = mysqli_fetch_array($query)){
    ?>

    <form method="post" action="edit_aksi.php">
        <table>
            <tr>
                <td>Nama</td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                    <input type="text" name="nama" value="<?php echo $data['nama']; ?>">
                </td>
            </tr>
            <tr>
                <td>NIM</td>
                <td><input type="text" name="nim" value="<?php echo $data['nim']; ?>"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $data['alamat']; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>

    <?php } ?>

</div>

</body>
</html>
