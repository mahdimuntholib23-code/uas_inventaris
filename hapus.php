
<?php
//Memproses penghapusan data barang.
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "DELETE FROM barang WHERE id='$id'");

if ($query) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus barang!";
}
?>
