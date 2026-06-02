<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
include 'koneksi.php';
// TAMPILKAN DATA KE TABEL
$data = mysqli_query(
    $conn,
    "SELECT * FROM maulacrud WHERE status != 'hapus'"
);

/* TAMBAH DATA */
if(isset($_POST['tambah'])){

    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn,"INSERT INTO maulacrud(nama,nim,jurusan,email,alamat,status)
    VALUES('$nama','$nim','$jurusan','$email','$alamat','aktif')");

    header("Location: dashboard.php");
}

/* HAPUS */
if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"UPDATE maulacrud SET status='hapus' WHERE id='$id'");

    header("Location: dashboard.php");
    exit;
}

/* EDIT */
$edit = false;

if(isset($_GET['edit'])){

    $edit = true;

    $id = $_GET['edit'];

    $ambil = mysqli_query($conn,"SELECT * FROM maulacrud WHERE id='$id'");

    $rowEdit = mysqli_fetch_assoc($ambil);
}

/* UPDATE */
if(isset($_POST['update'])){

    $id = $_POST['id'];

    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn,"UPDATE maulacrud SET
    nama='$nama',
    nim='$nim',
    jurusan='$jurusan',
    email='$email',
    alamat='$alamat'
    
    WHERE id='$id'
    ");

    header("Location: dashboard.php");
    exit;
}
// TOTAL MAHASISWA
$totalMahasiswa = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM maulacrud")
);

// TOTAL AKTIF
$totalAktif = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM maulacrud WHERE status!='hapus'")
);

// TOTAL EDIT
$totalEdit = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM maulacrud WHERE status='edit'")
);

// TOTAL HAPUS
$totalHapus = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM maulacrud WHERE status='hapus'")
);

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">
            <h2>Crud Login</h2>
            <span></span>
        </div>

        <ul class="menu">
            <li class="active"><a href="dashboard.php">Dashboard</a></li>
            <li> <a href="data.php">Data</a></li>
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

            <h2>Welcome Back 👋</h2>

            <input type="text"
                   placeholder="Search here..."
                   class="search">

        </div>

        <!-- CARDS -->
        <div class="cards">

            <a href="data.php" class="card pink">
                <h3><?= $totalMahasiswa; ?> Data</h3>
                <p>Total Mahasiswa</p>
            </a>

            <a href="data.php?status=aktif" class="card purple">
                <h3><?= $totalAktif; ?> Data</h3>
                <p>Data Aktif</p>
            </a>

            <a href="data.php?status=edit" class="card yellow">
                <h3><?= $totalEdit; ?> Data</h3>
                <p>Data Edit</p>
            </a>
            
            <a href="data.php?status=hapus" class="card red">
                <h3><?= $totalHapus; ?> Data</h3>
                <p>Data Hapus</p>
            </a>
        </div>

        <!-- FORM -->
        <form method="POST" class="form">

            <input type="hidden"
                   name="id"
                   value="<?= $edit ? $rowEdit['id'] : '' ?>">

            <input type="text"
                   name="nama"
                   placeholder="Nama"
                   required
                   value="<?= $edit ? $rowEdit['nama'] : '' ?>">

            <input type="text"
                   name="nim"
                   placeholder="NIM"
                   required
                   value="<?= $edit ? $rowEdit['nim'] : '' ?>">

            <input type="text"
                   name="jurusan"
                   placeholder="Jurusan"
                   required
                   value="<?= $edit ? $rowEdit['jurusan'] : '' ?>">

            <input type="email"
                   name="email"
                   placeholder="Email"
                   required
                   value="<?= $edit ? $rowEdit['email'] : '' ?>">

            <textarea name="alamat"
                      placeholder="Alamat"
                      required><?= $edit ? $rowEdit['alamat'] : '' ?></textarea>

            <?php if($edit){ ?>

                <button type="submit" name="update">
                    Update Data
                </button>

            <?php } else { ?>

                <button type="submit" name="tambah">
                    Tambah Data
                </button>

            <?php } ?>

        </form>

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
                    <th>Aksi</th>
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

                    <td>

                        <a href="?edit=<?= $row['id']; ?>" class="edit">
                            Edit
                        </a>

                        <a href="?hapus=<?= $row['id']; ?>"
                           class="hapus">

                            Hapus

                        </a>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>