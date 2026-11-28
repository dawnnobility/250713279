<?php


require_once __DIR__ . "/auth.php";

if (sudah_masuk()) {
    alihkan(halaman("laporan"));
}

$kembali = halaman("login");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_periksa($kembali);

    $username = post_teks("username");
    $password = post_mentah("password");

    if ($username === "" || $password === "") {
        flash("galat", "Username dan kata sandi wajib diisi.");
        alihkan($kembali);
    }

    $kunci = db_teks(strtolower($username));
    $data = db_one("SELECT * FROM pengguna
                    WHERE (LOWER(username) = '" . $kunci . "' OR LOWER(email) = '" . $kunci . "')
                    LIMIT 1");

    if ($data === null) {
        flash("galat", "Akun tidak ditemukan. Periksa username atau email Anda.");
        alihkan($kembali);
    }

    if ((int) $data["aktif"] !== 1) {
        flash("galat", "Akun ini sedang dinonaktifkan. Hubungi admin fasilitas.");
        alihkan($kembali);
    }

    if (!password_verify($password, $data["password"])) {
        flash("galat", "Kata sandi belum sesuai. Silakan coba lagi.");
        alihkan($kembali);
    }

    session_regenerate_id(true);
    $_SESSION["pengguna_id"] = (int) $data["id"];
    flash("sukses", "Selamat datang, " . $data["nama"] . ".");
    alihkan(halaman("laporan"));
}

$judul_halaman = "Masuk";
$halaman_ini = "login";
$pesan_flash = ambil_flash();

require __DIR__ . "/login.xhtml";
