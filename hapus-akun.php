<?php

session_start();

include 'config/app.php';
$id_akun = (int)$_GET['id_akun'];





if (delete_akun($id_akun) > 0) {
        echo"<script>
                        alert('Data Akun Berhasil Di Hapus');
                        document.location.href='crud-modal.php';
                    </script>";
            }else {
                echo"<script>
                        alert('Data Akun Gagal Di Hapus');
                        document.location.href='crud-modal.php';
                    </script>";
}
?>