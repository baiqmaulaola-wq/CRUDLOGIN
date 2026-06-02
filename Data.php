<?php
session_start();
include 'koneksi.php'; // WAJIB ADA

if(isset($_GET['status'])){

    if($_GET['status']=="aktif"){
        $data = mysqli_query($conn,
            "SELECT * FROM maulacrud WHERE status!='hapus'"
        );
    }else{
        $status = $_GET['status'];

        $data = mysqli_query($conn,
            "SELECT * FROM maulacrud WHERE status='$status'"
        );
    }

}else{

    $data = mysqli_query($conn,
        "SELECT * FROM maulacrud"
    );

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Mahasiswa</title>

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">
            <h2>Crud Login</h2>
        </div>

        <ul class="menu">
            <li>
                <a href="dashboard.php">Dashboard</a>
            </li>

            <li class="active">
                <a href="data.php">Data</a>
            </li>
            <li> <a href="logout.php">logout</a></li>
        </ul>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>

    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- TOPBAR -->
        <div class="topbar">

            <h2>Data Mahasiswa</h2>

            <input type="text"
                   placeholder="Search here..."
                   class="search">

        </div>

        <!-- TABLE -->
        <div class="table-box">

            <table>

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Jurusan</th>
                    <th>Email</th>
                    <th>Alamat</th>
                </tr>

                <?php
                $no = 1;

                while($row = mysqli_fetch_assoc($data)){
                ?>

                <tr>

                    <td><?= $no++; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['nim']; ?></td>
                    <td><?= $row['jurusan']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td><?= $row['alamat']; ?></td>

                </tr>

                <?php } ?>

            </table>

        </div>
        <div class="back-area">

<a href="dashboard.php" class="back-btn">
    ← Kembali ke Dashboard
</a>

</div> 

    </div>

</div>

</body>
</html>