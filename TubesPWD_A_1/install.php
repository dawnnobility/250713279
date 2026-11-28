<?php


require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/install-inti.php";

mysqli_report(MYSQLI_REPORT_OFF);

$log = array();
$galat = "";
$terpasang = false;
$sebagian = false;
$ulang = isset($_GET["ulang"]);
$jalankan = false;
$bisa_pasang = false;
$status_pasang = "";

$hub = @mysqli_connect(DB_HOST, DB_USER, DB_PASS);

if (!$hub) {
    $galat = "Tidak dapat terhubung ke MySQL. Pastikan modul MySQL pada XAMPP sudah berjalan. "
        . "Pesan: " . mysqli_connect_error();
} else {
    $status_pasang = inti_status_pemasangan($hub, DB_NAME);
    $sebagian = ($status_pasang === "sebagian");
    $terpasang = ($status_pasang === "lengkap");

    if ($status_pasang === "galat") {
        $galat = "Status basis data tidak dapat diperiksa. Periksa koneksi dan hak akses MySQL.";
    } else {
        $bisa_pasang = true;
    }
}

if (isset($_POST["pasang"]) && $_POST["pasang"] === "1" && $bisa_pasang) {
    csrf_periksa(halaman("install"));
    $jalankan = true;
}

if ($jalankan) {
    $berhasil = inti_pasang_ulang($hub, DB_NAME, $log, $ulang);

    if (!$berhasil) {
        $galat = "Pemasangan belum selesai. Periksa pesan pada hasil pemasangan.";
    }

    $terpasang = $berhasil;
    $sebagian = false;
}

require __DIR__ . "/install.xhtml";
