<?php


require_once __DIR__ . "/auth.php";

// Jalur ini hanya untuk demo. Jangan aktifkan di lingkungan produksi.
if (!defined("DEMO_LOGIN_CEPAT") || !DEMO_LOGIN_CEPAT) {
    flash("galat", "Masuk cepat hanya tersedia dalam mode demo.");
    alihkan(halaman("login"));
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    alihkan(halaman("login"));
}

csrf_periksa(halaman("login"));

$peran = post_teks("peran");
$akun_demo = array(
    "admin" => "admin",
    "teknisi" => "teknisi",
    "pelapor" => "mahasiswa"
);

if (!isset($akun_demo[$peran])) {
    flash("galat", "Peran login cepat tidak dikenal.");
    alihkan(halaman("login"));
}

$username = db_teks($akun_demo[$peran]);
$data = db_one("SELECT * FROM pengguna
                WHERE username = '" . $username . "'
                  AND role = '" . db_teks($peran) . "'
                  AND aktif = 1
                LIMIT 1");

if ($data === null) {
    flash("galat", "Akun demo untuk peran " . peran_label($peran) . " tidak tersedia.");
    alihkan(halaman("login"));
}

session_regenerate_id(true);
$_SESSION["pengguna_id"] = (int) $data["id"];
flash("sukses", "Masuk cepat sebagai " . peran_label($peran)
    . ". Selamat datang, " . $data["nama"] . ".");
alihkan(halaman("laporan"));
