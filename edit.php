
<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    $sql = "UPDATE barang SET
        kode_barang='$kode',
        nama_barang='$nama',
        kategori='$kategori',
        stok='$stok',
        harga='$harga'
        WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal mengubah data: " . mysqli_error($conn);
    }
}
?>

<h2>Edit Barang</h2>

<form method="POST">
    Kode Barang:<br>
    <input type="text" name="kode_barang" value="<?php echo htmlspecialchars($data['kode_barang']); ?>" required><br><br>

    Nama Barang:<br>
    <input type="text" name="nama_barang" value="<?php echo htmlspecialchars($data['nama_barang']); ?>" required><br><br>

    Kategori:<br>
    <input type="text" name="kategori" value="<?php echo htmlspecialchars($data['kategori']); ?>" required><br><br>

    Stok:<br>
    <input type="number" name="stok" value="<?php echo $data['stok']; ?>" required><br><br>

    Harga:<br>
    <input type="number" name="harga" value="<?php echo $data['harga']; ?>" required><br><br>

    <button type="submit" name="update">Update Barang</button>
</form>
