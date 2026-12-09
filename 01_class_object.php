<?php
// CLASS adalah cetakan; OBJECT adalah hasil nyata dari class.
class Mobil {
    public $nama;
    public $merek;

    public function tampilkanInfo() {
        return "Mobil: {$this->merek} {$this->nama}";
    }
}

$mobil1 = new Mobil(); // Membuat object dari class Mobil
$mobil1->nama = "Avanza";
$mobil1->merek = "Toyota";
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Class dan Object</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container"><section class="panel">
<h2>01 - Class & Object</h2>
<p><b>Class</b> adalah cetakan untuk membuat object. <b>Object</b> adalah hasil yang dibuat dari class.</p>
<p><?= htmlspecialchars($mobil1->tampilkanInfo()) ?></p>
<p>Contoh: <code>Mobil</code> merupakan class, sedangkan <code>$mobil1</code> merupakan object.</p>
<a href="index.php">Kembali ke CRUD</a>
</section></main></body></html>
