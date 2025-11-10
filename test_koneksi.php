<?php
require "db.php";

if ($conn) {
    echo "Koneksi ke database crud_user berhasil!";
} else {
    echo "Gagal koneksi ke database.";
}
?>
