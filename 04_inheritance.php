<?php
// Parent class berisi properti dan method umum.
class Kendaraan {
    protected $merek;

    public function __construct($merek) {
        $this->merek = $merek;
    }

    public function info() {
        return "Merek kendaraan: " . $this->merek;
    }
}

// Child class mewarisi Kendaraan menggunakan extends.
class MobilRental extends Kendaraan {
    private $namaMobil;

    public function __construct($merek, $namaMobil) {
        parent::__construct($merek);
        $this->namaMobil = $namaMobil;
    }

    public function infoMobil() {
        return $this->info() . " | Nama mobil: " . $this->namaMobil;
    }
}
$mobil = new MobilRental("Honda", "Brio");
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Inheritance</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container"><section class="panel">
<h2>04 - Inheritance</h2>
<p><b>Inheritance</b> adalah pewarisan property dan method dari parent class ke child class.</p>
<p><?= htmlspecialchars($mobil->infoMobil()) ?></p>
<p><code>Kendaraan</code> adalah parent class, sedangkan <code>MobilRental</code> adalah child class.</p>
<a href="index.php">Kembali ke CRUD</a>
</section></main></body></html>
