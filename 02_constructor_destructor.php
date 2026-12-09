<?php
class Rental {
    public $namaPelanggan;

    // Constructor otomatis dipanggil saat object dibuat.
    public function __construct($nama) {
        $this->namaPelanggan = $nama;
        echo "<p>Constructor: data rental untuk " . htmlspecialchars($nama) . " dibuat.</p>";
    }

    // Destructor dipanggil ketika object dihancurkan/skrip selesai.
    public function __destruct() {
        echo "<p></p>";
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Constructor dan Destructor</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container"><section class="panel">
<h2>02 - Constructor & Destructor</h2>
<p>Constructor berjalan saat object dibuat, sedangkan destructor berjalan saat object selesai digunakan.</p>
<?php $rental = new Rental("Budi"); ?>
<p>Nama pelanggan pada object: <?= htmlspecialchars($rental->namaPelanggan) ?></p>
<a href="index.php">Kembali ke CRUD</a>
</section></main></body></html>
