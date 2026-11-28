<?php


require_once __DIR__ . "/auth.php";

wajib_masuk();

$kembali = halaman("profil");
$pengguna = pengguna_aktif();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_periksa($kembali);

    $aksi = post_teks("aksi");

    if ($aksi === "simpan") {
        $nama = post_teks("nama");
        $email = strtolower(post_teks("email"));

        if ($nama === "" || strlen($nama) > 100) {
            flash("galat", "Nama lengkap wajib diisi dan maksimal 100 karakter.");
            alihkan($kembali);
        }

        if (!preg_match("/^[^@\s]+@[^@\s]+\.[^@\s]+$/", $email)) {
            flash("galat", "Format email belum benar.");
            alihkan($kembali);
        }

        $duplikat = db_one("SELECT id FROM pengguna
            WHERE LOWER(email) = '" . db_teks($email) . "'
              AND id <> " . (int) $pengguna["id"] . " LIMIT 1");

        if ($duplikat !== null) {
            flash("galat", "Email " . $email . " sudah dipakai akun lain.");
            alihkan($kembali);
        }

        db_query("UPDATE pengguna SET
            nama = '" . db_teks($nama) . "',
            email = '" . db_teks($email) . "'
            WHERE id = " . (int) $pengguna["id"]);

        flash("sukses", "Data profil diperbarui.");
        alihkan($kembali);
    }

    if ($aksi === "sandi") {
        $sandi_lama = post_mentah("sandi_lama");
        $sandi_baru = post_mentah("sandi_baru");
        $sandi_ulang = post_mentah("sandi_ulang");

        if (!password_verify($sandi_lama, $pengguna["password"])) {
            flash("galat", "Kata sandi sekarang belum sesuai.");
            alihkan($kembali);
        }

        if (strlen($sandi_baru) < 8) {
            flash("galat", "Kata sandi baru minimal 8 karakter.");
            alihkan($kembali);
        }

        if ($sandi_baru !== $sandi_ulang) {
            flash("galat", "Ulangi kata sandi baru belum sama.");
            alihkan($kembali);
        }

        $hash = password_hash($sandi_baru, PASSWORD_DEFAULT);

        db_query("UPDATE pengguna SET password = '" . db_teks($hash) . "'
            WHERE id = " . (int) $pengguna["id"]);

        flash("sukses", "Kata sandi berhasil diubah.");
        alihkan($kembali);
    }

    flash("galat", "Tindakan tidak dikenali.");
    alihkan($kembali);
}

$jumlah_laporan = 0;
$jumlah_tugas = 0;

if ($pengguna["role"] === "pelapor") {
    $jumlah_laporan = (int) db_value("SELECT COUNT(*) FROM laporan
        WHERE pelapor_id = " . (int) $pengguna["id"]);
} elseif ($pengguna["role"] === "teknisi") {
    $jumlah_tugas = (int) db_value("SELECT COUNT(*) FROM laporan
        WHERE teknisi_id = " . (int) $pengguna["id"]);
} else {
    $jumlah_laporan = (int) db_value("SELECT COUNT(*) FROM laporan");
}

$judul_halaman = "Profil";
$halaman_ini = "profil";
$nav_aktif = "profil";
$keterangan_halaman = "Perbarui data akun dan kata sandi Anda.";

require __DIR__ . "/head.php";
require __DIR__ . "/profil.xhtml";
require __DIR__ . "/foot.php";
