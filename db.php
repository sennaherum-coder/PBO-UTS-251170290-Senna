<?php
// Koneksi database SQLite. File rental_mobil.db dibuat otomatis saat pertama dijalankan.
$pdo = new PDO('sqlite:' . __DIR__ . '/rental_mobil.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec("
    CREATE TABLE IF NOT EXISTS mobil (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nama_mobil TEXT NOT NULL,
        merek TEXT NOT NULL,
        tahun INTEGER NOT NULL,
        harga_per_hari INTEGER NOT NULL,
        status TEXT NOT NULL DEFAULT 'Tersedia'
    )
");
