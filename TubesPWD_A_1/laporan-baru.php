<?php


require_once __DIR__ . "/auth.php";

wajib_peran(array("teknisi", "pelapor"));

$kembali = halaman("laporan-baru");
$pengguna = pengguna_aktif();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_periksa($kembali);

    $fasilitas_id = isset($_POST["fasilitas_id"]) ? (int) $_POST["fasilitas_id"] : 0;
    $nomor_ruang = post_teks("nomor_ruang");
    $judul = post_teks("judul");
    $deskripsi = post_teks("deskripsi");
    $prioritas = post_teks("prioritas");

    $fasilitas = db_one("SELECT * FROM fasilitas
                         WHERE id = " . $fasilitas_id . " AND aktif = 1 LIMIT 1");

    if ($fasilitas === null) {
        flash("galat", "Fasilitas yang dipilih tidak ditemukan atau sudah nonaktif.");
        alihkan($kembali);
    }

    if ($nomor_ruang === "" || strlen($nomor_ruang) > 160) {
        flash("galat", "Nomor ruang wajib diisi dan maksimal 160 karakter.");
        alihkan($kembali);
    }

    if (strlen($judul) < 8 || strlen($judul) > 140) {
        flash("galat", "Judul laporan harus 8 sampai 140 karakter.");
        alihkan($kembali);
    }

    if (strlen($deskripsi) < 20 || strlen($deskripsi) > 1200) {
        flash("galat", "Uraian kondisi harus 20 sampai 1200 karakter.");
        alihkan($kembali);
    }

    if ($prioritas === "" || strlen($prioritas) > 30) {
        flash("galat", "Prioritas wajib diisi dan maksimal 30 karakter.");
        alihkan($kembali);
    }

    $waktu = date("Y-m-d H:i:s");

    $sql = "INSERT INTO laporan
        (kode, pelapor_id, fasilitas_id, nomor_ruang, judul, deskripsi, prioritas, status,
         teknisi_id, lat, lng, foto, dibuat, diperbarui)
        VALUES
        ('TMP-" . time() . "-" . rand(100, 999) . "',
         " . (int) $pengguna["id"] . ",
         " . (int) $fasilitas_id . ",
         '" . db_teks($nomor_ruang) . "',
         '" . db_teks($judul) . "',
         '" . db_teks($deskripsi) . "',
         '" . db_teks($prioritas) . "',
         'baru',
         NULL,
         NULL,
         NULL,
         NULL,
         '" . $waktu . "', '" . $waktu . "')";

    $id_laporan = db_insert($sql);

    $kode = "SGP-" . date("Y") . "-" . str_pad($id_laporan, 4, "0", STR_PAD_LEFT);
    db_query("UPDATE laporan SET kode = '" . $kode . "' WHERE id = " . (int) $id_laporan);

    flash("sukses", "Laporan " . $kode . " berhasil dikirim. Pantau statusnya pada halaman tiket.");
    alihkan(halaman("laporan-detail") . "?id=" . (int) $id_laporan);
}

$daftar_fasilitas = db_all("SELECT * FROM fasilitas WHERE aktif = 1
    ORDER BY gedung ASC, lantai ASC");

$kelompok = array();

foreach ($daftar_fasilitas as $fasilitas) {
    $kelompok[$fasilitas["gedung"]][] = $fasilitas;
}

$pilih_fasilitas = get_int("fasilitas");

$judul_halaman = "Laporan baru";
$halaman_ini = "laporan-baru";
$nav_aktif = "laporan-baru";
$keterangan_halaman = "Satu tiket untuk satu gangguan. Isi gedung, lantai, dan nomor ruang agar teknisi cepat menemukan.";

require __DIR__ . "/head.php";
require __DIR__ . "/laporan-baru.xhtml";
require __DIR__ . "/foot.php";
