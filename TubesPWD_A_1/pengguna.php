<?php

require_once __DIR__ . "/auth.php";

wajib_peran(array("admin"));

$kembali = halaman("pengguna");
$pengguna = pengguna_aktif();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_periksa($kembali);

    $aksi = post_teks("aksi");
    $id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
    $akun = db_one("SELECT * FROM pengguna WHERE id = " . $id . " LIMIT 1");

    if ($akun === null) {
        flash("galat", "Akun tidak ditemukan.");
        alihkan($kembali);
    }

    if ($aksi === "simpan") {
        $role = post_teks("role", "pelapor");
        $aktif = isset($_POST["aktif"]) ? 1 : 0;

        if ($role !== "admin" && $role !== "teknisi" && $role !== "pelapor") {
            flash("galat", "Peran yang dipilih tidak dikenal.");
            alihkan($kembali);
        }

        if ($id === (int) $pengguna["id"] && $role !== "admin") {
            flash("galat", "Anda tidak dapat menurunkan peran akun sendiri.");
            alihkan($kembali);
        }

        if ($id === (int) $pengguna["id"] && $aktif === 0) {
            flash("galat", "Anda tidak dapat menonaktifkan akun sendiri.");
            alihkan($kembali);
        }

        db_query("UPDATE pengguna SET role = '" . db_teks($role) . "', aktif = " . $aktif
            . " WHERE id = " . $id);

        flash("sukses", "Akun " . $akun["username"] . " diperbarui menjadi "
            . peran_label($role) . ($aktif === 1 ? " dan aktif." : " dan nonaktif."));
        alihkan($kembali);
    }

    if ($aksi === "hapus") {
        if ($id === (int) $pengguna["id"]) {
            flash("galat", "Akun sendiri tidak dapat dihapus.");
            alihkan($kembali);
        }

        $laporan = (int) db_value("SELECT COUNT(*) FROM laporan WHERE pelapor_id = " . $id);
        $tugas = (int) db_value("SELECT COUNT(*) FROM laporan WHERE teknisi_id = " . $id);

        if ($laporan > 0 || $tugas > 0) {
            flash("galat", "Akun " . $akun["username"] . " memiliki " . $laporan . " laporan dan "
                . $tugas . " tugas. Nonaktifkan akun agar riwayat tetap utuh.");
            alihkan($kembali);
        }

        if ($akun["foto"] !== null && $akun["foto"] !== "") {
            @unlink(UPLOAD_DIR . "/" . $akun["foto"]);
        }

        db_query("DELETE FROM pengguna WHERE id = " . $id);

        flash("sukses", "Akun " . $akun["username"] . " dihapus.");
        alihkan($kembali);
    }

    flash("galat", "Tindakan tidak dikenali.");
    alihkan($kembali);
}

$daftar = db_all("SELECT p.*,
        (SELECT COUNT(*) FROM laporan l WHERE l.pelapor_id = p.id) AS sebagai_pelapor,
        (SELECT COUNT(*) FROM laporan l WHERE l.teknisi_id = p.id) AS sebagai_teknisi
    FROM pengguna p
    ORDER BY FIELD(p.role, 'admin', 'teknisi', 'pelapor'), p.nama ASC");

$judul_halaman = "Pengguna";
$halaman_ini = "pengguna";
$nav_aktif = "pengguna";
$keterangan_halaman = "Akun yang dapat masuk ke SIGAP beserta peran dan statusnya.";

require __DIR__ . "/head.php";
require __DIR__ . "/pengguna.xhtml";
require __DIR__ . "/foot.php";
