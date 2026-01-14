<?php 

session_start();
// membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('login dulu');
            document.location.href = 'login.php';
            </script>";
    exit;        
}

$title = 'Kirim Email';

include 'layout/header.php';
require_once 'config/database.php';   // koneksi
require_once 'config/controller.php'; // fungsi CRUD



// check apakah tombol kirim ditekan
// if (isset($_POST['tambah'])) {
//     if (create_email($_POST) > 0) {
//         echo "<script>
//                 alert('Data Berhasil Ditambahkan');
//                 document.location.href = 'index.php';
//                 </script>";
//     } else {
//         echo "<script>
//                 alert('Data Barang Gagal Ditambahkan');
//                 document.location.href = 'index.php';
//                 </script>";
//     }
// }

?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-envelope"></i> Kirim Email
                    </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Data Barang</a></li>
                        <li class="breadcrumb-item active">Kirim Email</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <form action="" method="post">
                <div class="form-group">
                    <label for="email_penerima" class="form-label">Email Penerima</label>
                    <input type="text" class="form-control" id="email_penerima" name="email_penerima" placeholder="Email penerima..." required>
                </div>

                <div class="form-group">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="number" class="form-control" id="Subject" name="subject" 
                    placeholder="Subject..." required>
                </div>

                <div class="form-group">
                    <label for="pesan" class="form-label">Pesan</label>
                    <textarea name="pesanr" id="pesan" cols="30" rows="10" class="form-control"></textarea>
                </div>

                <button type="submit" name="kirim" class="btn btn-primary" style="float: right;">
                    <i class="fas fa-envelope"></i>Kirim
                </button>
            </form>
        </div>
    </section>
</div>
<?php include 'layout/footer.php'; ?>