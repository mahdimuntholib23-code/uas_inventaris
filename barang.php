
<?php

class Barang {
    // Class untuk mengelola data inventaris barang.

    // Property
    private $conn;

    // Constructor
    public function __construct($koneksi) {
        $this->conn = $koneksi;
    }

    // Method untuk menampilkan semua barang
    public function tampilkanBarang() {
        $query = mysqli_query($this->conn, "SELECT * FROM barang");
        return $query;
    }

    // Method untuk menghitung jumlah barang
    public function hitungBarang() {
        $query = mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM barang");
        $data = mysqli_fetch_assoc($query);
        return $data['total'];
    }

    // Method untuk menghitung stok
    public function hitungStok() {
        $query = mysqli_query($this->conn, "SELECT SUM(stok) AS total FROM barang");
        $data = mysqli_fetch_assoc($query);
        return $data['total'] ?? 0;
    }

    // Method untuk mencari barang
    public function cariBarang($nama) {
        $nama = mysqli_real_escape_string($this->conn, $nama);

        $query = mysqli_query(
            $this->conn,
            "SELECT * FROM barang WHERE nama_barang LIKE '%$nama%'"
        );

        return $query;
    }

    // Method validasi data barang
    public function validasiBarang($stok, $harga) {

        if ($stok < 0) {
            return "Stok tidak boleh negatif";
        }

        if ($harga < 0) {
            return "Harga tidak boleh negatif";
        }

        switch (true) {
            case ($stok == 0):
                return "Stok barang habis";

            case ($stok > 0 && $stok <= 5):
                return "Stok barang menipis";

            default:
                return "Stok barang aman";
        }
    }

}

?>
