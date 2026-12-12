
<?php
include 'koneksi.php';
include 'Barang.php';

$barang = new Barang($conn);
//Memproses penambahan barang baru.
if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $pesan =
    $barang->validasibarang($stok,$harga);

    if ($stok < 0 || $harga < 0) {
        die($pesan);
    }

    $query = "INSERT INTO barang
    (kode_barang, nama_barang, kategori, stok, harga)
    VALUES ('$kode', '$nama', '$kategori', '$stok', '$harga')";

    if (mysqli_query($conn, $query)) {
        echo "Barang berhasil ditambahkan!";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<h2>Tambah Barang</h2>

<form method="POST">
    Kode Barang:<br>
    <input type="text" name="kode_barang" required><br><br>

    Nama Barang:<br>
    <input type="text" name="nama_barang" required><br><br>

    Kategori:<br>
    <input type="text" name="kategori" required><br><br>

    Stok:<br>
    <input type="number" name="stok" required><br><br>

    Harga:<br>
    <input type="number" name="harga" required><br><br>

    <button type="submit" name="simpan">Simpan Barang</button>
</form>
