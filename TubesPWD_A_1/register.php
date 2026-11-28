<?php

require_once __DIR__ . "/auth.php";

if (sudah_masuk()) {
    alihkan(halaman("laporan"));
}

$kembali = halaman("register");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_periksa($kembali);

    $nama = post_teks("nama");
    $username = post_teks("username");
    $email = strtolower(post_teks("email"));
    $sandi = post_mentah("password");
    $sandi2 = post_mentah("password2");
    $setuju = isset($_POST["setuju"]);

    if ($nama === "" || strlen($nama) > 100) {
        flash("galat", "Nama lengkap wajib diisi dan tidak boleh lebih dari 100 karakter.");
        alihkan($kembali);
    }

    if (strlen($username) < 4 || strlen($username) > 40) {
        flash("galat", "Username harus 4 sampai 40 karakter.");
        alihkan($kembali);
    }

    if (!preg_match("/^[A-Za-z0-9_]+$/", $username)) {
        flash("galat", "Username hanya boleh memakai huruf, angka, dan garis bawah.");
        alihkan($kembali);
    }

    if (!preg_match("/^[^@\s]+@[^@\s]+\.[^@\s]+$/", $email)) {
        flash("galat", "Format email belum benar.");
        alihkan($kembali);
    }

    if (strlen($sandi) < 8) {
        flash("galat", "Kata sandi minimal 8 karakter.");
        alihkan($kembali);
    }

    if ($sandi !== $sandi2) {
        flash("galat", "Ulangi kata sandi belum sama.");
        alihkan($kembali);
    }

    if (!$setuju) {
        flash("galat", "Centang pernyataan kebenaran data sebelum mendaftar.");
        alihkan($kembali);
    }

    $username_db = db_teks($username);
    $email_db = db_teks($email);

    $ada_username = db_one("SELECT id FROM pengguna
                            WHERE LOWER(username) = LOWER('" . $username_db . "') LIMIT 1");

    if ($ada_username !== null) {
        flash("galat", "Username " . $username . " sudah dipakai. Pilih nama lain.");
        alihkan($kembali);
    }

    $ada_email = db_one("SELECT id FROM pengguna
                         WHERE LOWER(email) = LOWER('" . $email_db . "') LIMIT 1");

    if ($ada_email !== null) {
        flash("galat", "Email " . $email . " sudah terdaftar. Gunakan email lain atau masuk.");
        alihkan($kembali);
    }

    $sandi_hash = password_hash($sandi, PASSWORD_DEFAULT);

    $sql = "INSERT INTO pengguna (nama, username, email, password, role, aktif, dibuat)
            VALUES ('" . db_teks($nama) . "',
                    '" . $username_db . "',
                    '" . $email_db . "',
                    '" . db_teks($sandi_hash) . "',
                    'pelapor',
                    1, NOW())";

    db_insert($sql);

    flash("sukses", "Akun berhasil dibuat. Silakan masuk dengan username " . $username . ".");
    alihkan(halaman("login"));
}

$daftar_akun = db_all("SELECT username, email FROM pengguna ORDER BY username ASC");
$daftar_username = array();
$daftar_email = array();

foreach ($daftar_akun as $akun) {
    $daftar_username[] = $akun["username"];
    $daftar_email[] = $akun["email"];
}

$judul_halaman = "Daftar akun";
$halaman_ini = "register";
$pesan_flash = ambil_flash();

require __DIR__ . "/register.xhtml";
