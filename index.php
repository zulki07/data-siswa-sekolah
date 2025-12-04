<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <style>
        body {
            background: linear-gradient(to right, #5AE8FF, #FFF27F);
            font-family: Arial;
        }

        table {
            border-collapse: collapse;
            background: white;
            width: 80%;      /* Perbesar ukuran tabel */
            font-size: 18px; /* Perbesar ukuran tulisan */
            margin: auto;    /* Tabel di tengah */
        }

        th {
            background: #00b7ff;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
        }

        a {
            text-decoration: none;
            font-weight: bold;
            color: blue;
        }

        h2 {
            text-align: center;
        }

        .btn-add {
            display: block;
            margin-left: 10%;
            margin-bottom: 15px;
            font-size: 18px;
        }

    </style>
</head>
<body>

    <h2>si sekolah | data siswa</h2>

    <a class="btn-add" href="tambah.php">+ Tambah Data Siswa</a>

    <table border="1">
        <tr>
            <th>no</th>
            <th>nama</th>
            <th>nim</th>
            <th>alamat</th>
            <th>opsi</th>
        </tr>
        <?php
        include 'koneksi.php';
        $no = 1;
        $data = mysqli_query($koneksi,"SELECT * FROM siswa");
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $d['nama']; ?></td>
            <td><?php echo $d['nim']; ?></td>
            <td><?php echo $d['alamat']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $d['id']; ?>">EDIT</a> |
                <a href="hapus.php?id=<?php echo $d['id']; ?>">HAPUS</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>
