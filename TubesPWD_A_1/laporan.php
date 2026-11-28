<?php


require_once __DIR__ . "/auth.php";

wajib_masuk();

$pengguna = pengguna_aktif();
$peran = $pengguna["role"];

// ------------------------------------------------------------- Batas peran
if ($peran === "admin") {
    $batas = "1 = 1";
} elseif ($peran === "teknisi") {
    $batas = "(l.status = 'diverifikasi' OR l.teknisi_id = " . (int) $pengguna["id"] . ")";
} else {
    $batas = "l.pelapor_id = " . (int) $pengguna["id"];
}

$syarat = $batas;

// ------------------------------------------------------------------ Query
$daftar = db_all("SELECT l.*, f.gedung, f.lantai,
        p.nama AS nama_pelapor, t.nama AS nama_teknisi
    FROM laporan l
    LEFT JOIN fasilitas f ON f.id = l.fasilitas_id
    LEFT JOIN pengguna p ON p.id = l.pelapor_id
    LEFT JOIN pengguna t ON t.id = l.teknisi_id
    WHERE " . $syarat . "
    ORDER BY l.dibuat DESC");

$jumlah = count($daftar);

$bisa_buat = $peran !== "admin";

$judul_halaman = "Laporan";
$halaman_ini = "laporan";
$nav_aktif = "laporan";

if ($peran === "admin") {
    $keterangan_halaman = "Seluruh tiket gangguan fasilitas kampus.";
} elseif ($peran === "teknisi") {
    $keterangan_halaman = "Antrian terbuka dan tiket yang Anda kerjakan.";
} else {
    $keterangan_halaman = "Tiket yang Anda laporkan beserta statusnya.";
}

require __DIR__ . "/head.php";
require __DIR__ . "/laporan.xhtml";
require __DIR__ . "/foot.php";
