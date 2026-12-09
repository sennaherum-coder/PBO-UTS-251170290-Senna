<?php
class DetailRental {
    // Constant milik class: nilainya tetap.
    public const NAMA_APLIKASI = "Rental Mobil Sederhana";

    // Property private tidak dapat diakses langsung dari luar class.
    private $hargaPerHari;

    public function __construct($harga) {
        $this->setHarga($harga);
    }

    // Setter mengatur nilai property dengan validasi.
    public function setHarga($harga) {
        if ($harga < 0) {
            throw new InvalidArgumentException("Harga tidak boleh negatif.");
        }
        $this->hargaPerHari = $harga;
    }

    // Getter mengambil nilai property private.
    public function getHarga() {
        return $this->hargaPerHari;
    }
}
$detail = new DetailRental(350000);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Encapsulation dan Constant</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container"><section class="panel">
<h2>03 - Encapsulation & Constant</h2>
<p>Constant aplikasi: <?= htmlspecialchars(DetailRental::NAMA_APLIKASI) ?></p>
<p>Harga per hari: Rp <?= number_format($detail->getHarga(), 0, ',', '.') ?></p>
<p>Property <code>$hargaPerHari</code> bersifat private. Nilainya diatur melalui setter dan dibaca melalui getter.</p>
<a href="index.php">Kembali ke CRUD</a>
</section></main></body></html>
