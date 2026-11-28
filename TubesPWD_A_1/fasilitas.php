<?php


require_once __DIR__ . "/auth.php";

wajib_peran(array("admin"));

$kembali = halaman("fasilitas");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_periksa($kembali);

    $aksi = post_teks("aksi");
    $id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;

    if ($aksi === "hapus") {
        $fasilitas = db_one("SELECT * FROM fasilitas WHERE id = " . $id . " LIMIT 1");

        if ($fasilitas === null) {
            flash("galat", "Fasilitas tidak ditemukan.");
            alihkan($kembali);
        }

        $jumlah = (int) db_value("SELECT COUNT(*) FROM laporan WHERE fasilitas_id = " . $id);
        $nama_lokasi = "gedung " . $fasilitas["gedung"] . " lantai " . $fasilitas["lantai"];

        if ($jumlah > 0) {
            flash("galat", "Fasilitas " . $nama_lokasi . " sudah dipakai "
                . $jumlah . " laporan sehingga tidak dapat dihapus. "
                . "Nonaktifkan melalui formulir ubah.");
            alihkan($kembali);
        }

        db_query("DELETE FROM fasilitas WHERE id = " . $id);

        flash("sukses", "Fasilitas " . $nama_lokasi . " dihapus.");
        alihkan($kembali);
    }

    if ($aksi === "simpan") {
        $gedung = post_teks("gedung");
        $lantai = post_teks("lantai");
        $aktif = isset($_POST["aktif"]) ? 1 : 0;
        $alamat_ubah = $kembali . ($id > 0 ? "?edit=" . $id : "");

        if ($gedung === "" || strlen($gedung) > 80) {
            flash("galat", "Nama gedung wajib diisi dan maksimal 80 karakter.");
            alihkan($alamat_ubah);
        }

        if ($lantai === "" || strlen($lantai) > 20) {
            flash("galat", "Lantai wajib diisi dan maksimal 20 karakter.");
            alihkan($alamat_ubah);
        }

        $gedung_db = db_teks($gedung);
        $lantai_db = db_teks($lantai);

        $duplikat = db_one("SELECT id FROM fasilitas
            WHERE LOWER(gedung) = LOWER('" . $gedung_db . "')
              AND LOWER(lantai) = LOWER('" . $lantai_db . "')
              AND id <> " . $id . "
            LIMIT 1");

        if ($duplikat !== null) {
            flash("galat", "Gedung " . $gedung . " lantai " . $lantai . " sudah terdaftar.");
            alihkan($alamat_ubah);
        }

        if ($id > 0) {
            db_query("UPDATE fasilitas SET
                gedung = '" . $gedung_db . "',
                lantai = '" . $lantai_db . "',
                aktif = " . $aktif . "
                WHERE id = " . $id);

            flash("sukses", "Fasilitas gedung " . $gedung . " lantai " . $lantai . " diperbarui.");
        } else {
            db_insert("INSERT INTO fasilitas (gedung, lantai, aktif)
                VALUES ('" . $gedung_db . "',
                        '" . $lantai_db . "',
                        " . $aktif . ")");

            flash("sukses", "Fasilitas gedung " . $gedung . " lantai " . $lantai . " ditambahkan.");
        }

        alihkan($kembali);
    }

    flash("galat", "Tindakan tidak dikenali.");
    alihkan($kembali);
}

$edit = null;
$edit_id = get_int("edit");

if ($edit_id > 0) {
    $edit = db_one("SELECT * FROM fasilitas WHERE id = " . $edit_id . " LIMIT 1");
}

$daftar = db_all("SELECT f.*,
        (SELECT COUNT(*) FROM laporan l WHERE l.fasilitas_id = f.id) AS jumlah_laporan
    FROM fasilitas f
    ORDER BY f.gedung ASC, f.lantai ASC");

$judul_halaman = "Fasilitas";
$halaman_ini = "fasilitas";
$nav_aktif = "fasilitas";
$keterangan_halaman = "Gedung dan lantai yang dapat dipilih pelapor saat membuat tiket.";

require __DIR__ . "/head.php";
require __DIR__ . "/fasilitas.xhtml";
require __DIR__ . "/foot.php";
