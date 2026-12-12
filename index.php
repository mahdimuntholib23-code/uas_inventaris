
<?php

include 'koneksi.php';
include 'BARANG.php';

$barang = new Barang($conn);

// NILAI AWAL
$total = 0;
$totalStok = 0;
$cari = "";
$kata = "";
$query = [];

// JALANKAN FUNGSI
$total = $barang->hitungbarang();
$totalStok = $barang->hitungStok();

$cari = isset($_GET["cari"]) ? $_GET["cari"] : "";
$kata = "%$cari%";
$query = $barang->cariBarang($cari);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>INVENTRA - Inventaris Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f1f5f9;
    font-family: Arial, sans-serif;
}
.sidebar {
    background: #14213d;
    color: white;
    min-height: 100vh;
}
.brand {
    font-size: 25px;
    font-weight: bold;
    color: #60a5fa;
}
.menu {
    display: block;
    color: white;
    text-decoration: none;
    padding: 12px;
    border-radius: 10px;
}
.menu:hover {
    background: #263b60;
    color: white;
}
.stat-card {
    border: none;
    border-radius: 18px;
    box-shadow: 0 4px 15px rgba(0,0,0,.05);
}
.item-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 3px 12px rgba(0,0,0,.05);
}
</style>
</head>

<body>

<div class="container-fluid">
<div class="row">

<div class="col-md-3 col-lg-2 sidebar p-4">
    <div class="brand mb-4">📦 INVENTRA</div>
    <a href="index.php" class="menu">🏠 Dashboard</a>
    <a href="tambah.php" class="menu">➕ Tambah Barang</a>
    <hr>
    <small>APLIKASI INVENTARIS</small>
</div>

<div class="col-md-9 col-lg-10 p-4">

    <h3 class="fw-bold">Dashboard Inventaris</h3>
    <p class="text-secondary">Selamat datang di INVENTRA.</p>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card stat-card p-3">
                <p class="text-secondary mb-1">Total Jenis Barang</p>
                <h2 class="fw-bold text-primary"><?php echo $total; ?></h2>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card stat-card p-3">
                <p class="text-secondary mb-1">Total Seluruh Stok</p>
                <h2 class="fw-bold text-success"><?php echo $totalStok; ?></h2>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Daftar Barang</h5>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Barang</a>
    </div>

    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="cari" class="form-control"
            placeholder="Cari nama barang..."
            value="<?php echo htmlspecialchars($cari); ?>">
            <button class="btn btn-dark" type="submit">Cari</button>
            <a href="index.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="row g-3">

    <?php if (mysqli_num_rows($query) > 0) { ?>
        <?php while ($data = mysqli_fetch_assoc($query)) { 
            $status =
$barang->validasiBarang($data['stok'], $data['harga']);
?>

        <div class="col-12 col-md-6 col-xl-4">
            <div class="card item-card p-3 h-100">
                <h5 class="fw-bold">
                    <?php echo htmlspecialchars($data['nama_barang']); ?>
                </h5>

                <p class="text-secondary mb-2">
                    Kode: <?php echo htmlspecialchars($data['kode_barang']); ?>
                </p>

                <p class="mb-1">
                    Kategori: <?php echo htmlspecialchars($data['kategori']); ?>
                </p>

                <?php
$status = 
$barang->validasiBarang($data['stok'], $data['harga']);
?>

<p class="mb-1">
    Stok:
    <span class="badge bg-success">
        <?php echo $data['stok']; ?>
    </span>
</p>

<p class="mb-2">
    Status:
    <span class="badge bg-info">
        <?php echo $status; ?>
    </span>
</p>
                <p class="mb-3">
                    Harga: Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?>
                </p>

                <div class="mt-auto">
                    <a href="edit.php?id=<?php echo $data['id']; ?>"
                    class="btn btn-warning btn-sm">Edit</a>

                    <a href="hapus.php?id=<?php echo $data['id']; ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin menghapus barang ini?')">
                    Hapus</a>
                </div>
            </div>
        </div>

        <?php } ?>
    <?php } else { ?>

        <div class="col-12">
            <div class="alert alert-info">
                Belum ada barang atau barang tidak ditemukan.
            </div>
        </div>

    <?php } ?>

    </div>

</div>
</div>
</div>

</body>
</html>