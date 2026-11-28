<?php


require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/install-inti.php";

$log_pasang = array();

if (!inti_pasang_otomatis_demo(DB_NAME, $log_pasang)) {
    $pesan = "Pemasangan basis data demo gagal.";

    if (count($log_pasang) > 0) {
        $pesan .= " " . implode(" ", $log_pasang);
    }

    die("<p style=\"font-family: Arial, sans-serif; padding: 24px;\">"
        . e($pesan) . "</p>");
}

$judul_halaman = "SIGAP UAJY";

require __DIR__ . "/index.xhtml";
