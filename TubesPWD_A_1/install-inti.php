<?php


require_once __DIR__ . "/config.php";


function inti_daftar_tabel()
{
    return array("pengguna", "fasilitas", "laporan", "riwayat");
}


function inti_sql($hub, $sql, &$log, $label, $label_gagal = "")
{
    if (mysqli_query($hub, $sql)) {
        $log[] = $label;
        return true;
    }

    if ($label_gagal === "") {
        $label_gagal = $label;
    }

    $log[] = "GAGAL: " . $label_gagal . " (" . mysqli_error($hub) . ")";
    return false;
}


function inti_status_pemasangan($hub, $nama_db)
{
    $nama = mysqli_real_escape_string($hub, $nama_db);
    $hasil = mysqli_query($hub, "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA
        WHERE SCHEMA_NAME = '" . $nama . "'");

    if (!$hasil) {
        return "galat";
    }

    if (mysqli_num_rows($hasil) === 0) {
        return "tidak_ada";
    }

    if (!mysqli_select_db($hub, $nama_db)) {
        return "galat";
    }

    $hasil = mysqli_query($hub, "SHOW FULL TABLES");

    if (!$hasil) {
        return "galat";
    }

    $ada = array();

    while ($baris = mysqli_fetch_row($hasil)) {
        if (isset($baris[1]) && strtoupper($baris[1]) !== "BASE TABLE") {
            continue;
        }

        $ada[] = $baris[0];
    }

    $jumlah = 0;

    foreach (inti_daftar_tabel() as $tabel) {
        if (in_array($tabel, $ada, true)) {
            $jumlah++;
        }
    }

    if ($jumlah === 0) {
        return "kosong";
    }

    if ($jumlah < 4) {
        return "sebagian";
    }

    return "lengkap";
}


function inti_pasang($hub, $nama_db, &$log)
{
    $nama = "`" . str_replace("`", "``", $nama_db) . "`";

    if (!inti_sql($hub, "CREATE DATABASE IF NOT EXISTS " . $nama
        . " CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci",
        $log, "Basis data " . $nama_db . " siap",
        "membuat basis data " . $nama_db)) {
        return false;
    }

    if (!mysqli_select_db($hub, $nama_db)) {
        $log[] = "GAGAL: memilih basis data " . $nama_db . " (" . mysqli_error($hub) . ")";
        return false;
    }

    $tabel = array(
        "pengguna" => "CREATE TABLE IF NOT EXISTS pengguna (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            username VARCHAR(40) NOT NULL UNIQUE,
            email VARCHAR(120) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('pelapor','teknisi','admin') NOT NULL DEFAULT 'pelapor',
            foto VARCHAR(160) DEFAULT NULL,
            aktif TINYINT(1) NOT NULL DEFAULT 1,
            dibuat DATETIME NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "fasilitas" => "CREATE TABLE IF NOT EXISTS fasilitas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            gedung VARCHAR(80) NOT NULL,
            lantai VARCHAR(20) NOT NULL,
            aktif TINYINT(1) NOT NULL DEFAULT 1,
            UNIQUE KEY unik_lokasi (gedung, lantai)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "laporan" => "CREATE TABLE IF NOT EXISTS laporan (
            id INT AUTO_INCREMENT PRIMARY KEY,
            kode VARCHAR(24) NOT NULL UNIQUE,
            pelapor_id INT NOT NULL,
            fasilitas_id INT DEFAULT NULL,
            nomor_ruang VARCHAR(160) NOT NULL,
            judul VARCHAR(140) NOT NULL,
            deskripsi TEXT NOT NULL,
            prioritas VARCHAR(30) NOT NULL,
            status ENUM('baru','diverifikasi','dikerjakan','selesai','ditolak') NOT NULL DEFAULT 'baru',
            teknisi_id INT DEFAULT NULL,
            lat DECIMAL(10,7) DEFAULT NULL,
            lng DECIMAL(10,7) DEFAULT NULL,
            foto VARCHAR(160) DEFAULT NULL,
            dibuat DATETIME NOT NULL,
            diperbarui DATETIME NOT NULL,
            KEY idx_pelapor (pelapor_id),
            KEY idx_teknisi (teknisi_id),
            KEY idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "riwayat" => "CREATE TABLE IF NOT EXISTS riwayat (
            id INT AUTO_INCREMENT PRIMARY KEY,
            laporan_id INT NOT NULL,
            pengguna_id INT NOT NULL,
            status VARCHAR(20) NOT NULL,
            catatan VARCHAR(255) DEFAULT NULL,
            dibuat DATETIME NOT NULL,
            KEY idx_laporan (laporan_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    $berhasil = true;

    foreach ($tabel as $label => $sql) {
        if (!inti_sql($hub, $sql, $log, "Tabel " . $label . " dibuat")) {
            $berhasil = false;
        }
    }

    return $berhasil;
}


function inti_hapus_tabel_inti($hub, &$log)
{
    $berhasil = true;

    foreach (array("riwayat", "laporan", "fasilitas", "pengguna") as $tabel) {
        if (!mysqli_query($hub, "DROP TABLE IF EXISTS `" . $tabel . "`")) {
            $log[] = "GAGAL: menghapus tabel " . $tabel . " (" . mysqli_error($hub) . ")";
            $berhasil = false;
        }
    }

    return $berhasil;
}


function inti_verifikasi_data($hub, &$log)
{
    $harapan = array("pengguna" => 3, "fasilitas" => 9, "laporan" => 2, "riwayat" => 8);
    $cocok = true;

    foreach ($harapan as $tabel => $jumlah) {
        $hasil = mysqli_query($hub, "SELECT COUNT(*) FROM `" . $tabel . "`");

        if (!$hasil) {
            $log[] = "GAGAL: memeriksa jumlah " . $tabel . " (" . mysqli_error($hub) . ")";
            $cocok = false;
            continue;
        }

        $baris = mysqli_fetch_row($hasil);

        if ((int) $baris[0] !== $jumlah) {
            $log[] = "GAGAL: jumlah " . $tabel . " " . (int) $baris[0]
                . ", seharusnya " . $jumlah;
            $cocok = false;
        }
    }

    return $cocok;
}


function inti_pasang_ulang($hub, $nama_db, &$log, $paksa = false)
{
    $kunci = "sigap_pasang_" . md5($nama_db);
    $dapat_kunci = false;
    $hasil_kunci = mysqli_query($hub, "SELECT GET_LOCK('" . $kunci . "', 10)");

    if ($hasil_kunci) {
        $baris_kunci = mysqli_fetch_row($hasil_kunci);
        $dapat_kunci = ($baris_kunci && (int) $baris_kunci[0] === 1);
    }

    if (!$dapat_kunci) {
        $log[] = "GAGAL: pemasangan sedang dijalankan proses lain atau kunci tidak tersedia.";
        return false;
    }

    try {
        $status = inti_status_pemasangan($hub, $nama_db);

        if ($status === "galat") {
            $log[] = "GAGAL: status basis data tidak dapat diperiksa.";
            return false;
        }

        if ($status === "lengkap" && !$paksa) {
            $log[] = "Basis data sudah lengkap; tidak ada perubahan.";
            return true;
        }

        if ($status === "sebagian" || $status === "lengkap") {
            if (!inti_hapus_tabel_inti($hub, $log)) {
                return false;
            }

            $log[] = "Tabel lama dihapus";
        }

        if (!inti_pasang($hub, $nama_db, $log)) {
            return false;
        }

        if (!inti_isi_data($hub, $log)) {
            inti_hapus_tabel_inti($hub, $log);
            $log[] = "Pemasangan dibatalkan dan tabel inti dihapus agar dapat dicoba lagi.";
            return false;
        }

        if (!inti_verifikasi_data($hub, $log)) {
            inti_hapus_tabel_inti($hub, $log);
            $log[] = "Pemasangan dibatalkan dan tabel inti dihapus agar dapat dicoba lagi.";
            return false;
        }

        return true;
    } finally {
        mysqli_query($hub, "SELECT RELEASE_LOCK('" . $kunci . "')");
    }
}


function inti_pasang_otomatis_demo($nama_db = DB_NAME, &$log = null)
{
    if ($log === null) {
        $log = array();
    }

    mysqli_report(MYSQLI_REPORT_OFF);
    $hub = @mysqli_connect(DB_HOST, DB_USER, DB_PASS);

    if (!$hub) {
        $log[] = "MySQL tidak tersedia; pemasangan otomatis dilewati.";
        return true;
    }

    mysqli_set_charset($hub, "utf8mb4");
    $status = inti_status_pemasangan($hub, $nama_db);

    if ($status === "lengkap") {
        mysqli_close($hub);
        return true;
    }

    if ($status === "galat") {
        $log[] = "GAGAL: status basis data demo tidak dapat diperiksa.";
        mysqli_close($hub);
        return false;
    }

    $berhasil = inti_pasang_ulang($hub, $nama_db, $log);
    mysqli_close($hub);

    return $berhasil;
}


function inti_isi_data($hub, &$log)
{
    $sekarang = time();
    $berhasil = true;

    $daftar_pengguna = array(
        array("Rina Kusumastuti", "admin", "admin@uajy.ac.id", "admin123", "admin"),
        array("Yohanes Bagas Pratama", "teknisi", "teknisi@uajy.ac.id", "teknisi123", "teknisi"),
        array("Aditya Nurwibowo", "mahasiswa", "mahasiswa@uajy.ac.id", "mahasiswa123", "pelapor")
    );

    $id_pengguna = array();
    $jumlah_pengguna = 0;

    foreach ($daftar_pengguna as $p) {
        $sandi = password_hash($p[3], PASSWORD_DEFAULT);
        $sql = "INSERT INTO pengguna (nama, username, email, password, role, aktif, dibuat)
                VALUES ('" . mysqli_real_escape_string($hub, $p[0]) . "',
                        '" . mysqli_real_escape_string($hub, $p[1]) . "',
                        '" . mysqli_real_escape_string($hub, $p[2]) . "',
                        '" . mysqli_real_escape_string($hub, $sandi) . "',
                        '" . $p[4] . "',
                        1, NOW())";

        if (mysqli_query($hub, $sql)) {
            $id_pengguna[$p[1]] = mysqli_insert_id($hub);
            $jumlah_pengguna++;
        } else {
            $log[] = "GAGAL membuat akun " . $p[1] . ": " . mysqli_error($hub);
            $berhasil = false;
            break;
        }
    }

    $log[] = $jumlah_pengguna . " akun contoh dibuat";

    if (!$berhasil) {
        $log[] = "GAGAL: pengisian data contoh dihentikan sebelum fasilitas dibuat.";
        return false;
    }

    $daftar_fasilitas = array(
        array("Gedung Thomas Aquinas", "1"),
        array("Gedung Thomas Aquinas", "2"),
        array("Gedung Thomas Aquinas", "3"),
        array("Gedung Bonaventura", "1"),
        array("Gedung Bonaventura", "2"),
        array("Gedung Franciskus", "1"),
        array("Gedung Ignatius Loyola", "2"),
        array("Perpustakaan Pusat", "1"),
        array("Area Luar", "0")
    );

    $id_fasilitas = array();
    $jumlah_fasilitas = 0;

    foreach ($daftar_fasilitas as $f) {
        $sql = "INSERT INTO fasilitas (gedung, lantai, aktif)
                VALUES ('" . mysqli_real_escape_string($hub, $f[0]) . "',
                        '" . mysqli_real_escape_string($hub, $f[1]) . "',
                        1)";

        if (mysqli_query($hub, $sql)) {
            $id_fasilitas[$f[0] . "|" . $f[1]] = mysqli_insert_id($hub);
            $jumlah_fasilitas++;
        } else {
            $log[] = "GAGAL membuat fasilitas " . $f[0] . " lantai " . $f[1]
                . ": " . mysqli_error($hub);
            $berhasil = false;
            break;
        }
    }

    $log[] = $jumlah_fasilitas . " fasilitas kampus dibuat";

    if (!$berhasil) {
        $log[] = "GAGAL: pengisian data contoh dihentikan sebelum laporan dibuat.";
        return false;
    }

    $daftar_laporan = array(
        array(
            "judul" => "Lampu area parkir timur padam",
            "fasilitas" => "Area Luar|0", "nomor_ruang" => "Area Parkir Timur",
            "prioritas" => "Tinggi",
            "status" => "selesai", "pelapor" => "mahasiswa", "teknisi" => "teknisi",
            "jam" => 144, "selesai" => 138,
            "deskripsi" => "Dua dari lima lampu taman di area parkir timur padam. Area menjadi gelap setelah pukul 18.00.",
            "lat" => "-7.7822000", "lng" => "110.4103000",
            "catatan" => ""
        ),
        array(
            "judul" => "Dispenser air minum ruang baca kosong",
            "fasilitas" => "Perpustakaan Pusat|1", "nomor_ruang" => "Ruang Baca",
            "prioritas" => "Rendah",
            "status" => "selesai", "pelapor" => "mahasiswa", "teknisi" => "teknisi",
            "jam" => 120, "selesai" => 118,
            "deskripsi" => "Galon dispenser di ruang baca sudah kosong dan tidak ada cadangan di gudang lantai satu.",
            "lat" => "-7.7827000", "lng" => "110.4099000",
            "catatan" => ""
        )
    );

    $jumlah_laporan = 0;
    $jumlah_riwayat = 0;

    if (!mysqli_query($hub, "ALTER TABLE laporan AUTO_INCREMENT = 10")) {
        $log[] = "GAGAL mengatur AUTO_INCREMENT laporan: " . mysqli_error($hub);
        return false;
    }

    foreach ($daftar_laporan as $l) {
        $dibuat_ts = $sekarang - ($l["jam"] * 3600);
        $dibuat = date("Y-m-d H:i:s", $dibuat_ts);
        $riwayat = array();

        // Riwayat awal selalu dibuat oleh pelapor.
        $riwayat[] = array(
            "waktu" => $dibuat,
            "pengguna" => $l["pelapor"],
            "status" => "baru",
            "catatan" => "Laporan diterima sistem dan menunggu pemeriksaan admin."
        );

        if ($l["status"] !== "baru") {
            $riwayat[] = array(
                "waktu" => date("Y-m-d H:i:s", $dibuat_ts + 900),
                "pengguna" => "admin",
                "status" => "diverifikasi",
                "catatan" => "Laporan diverifikasi dan masuk antrian teknisi."
            );
        }

        if ($l["status"] === "dikerjakan" || $l["status"] === "selesai") {
            $riwayat[] = array(
                "waktu" => date("Y-m-d H:i:s", $dibuat_ts + 1800),
                "pengguna" => $l["teknisi"],
                "status" => "dikerjakan",
                "catatan" => "Teknisi mengambil tiket dan mulai memeriksa lokasi."
            );
        }

        if ($l["status"] === "selesai" && $l["selesai"] > 0) {
            $riwayat[] = array(
                "waktu" => date("Y-m-d H:i:s", $sekarang - ($l["selesai"] * 3600)),
                "pengguna" => $l["teknisi"],
                "status" => "selesai",
                "catatan" => "Pekerjaan selesai dan area sudah diuji bersama pelapor."
            );
        }

        if ($l["status"] === "ditolak") {
            $riwayat[] = array(
                "waktu" => date("Y-m-d H:i:s", $dibuat_ts + 7200),
                "pengguna" => "admin",
                "status" => "ditolak",
                "catatan" => $l["catatan"]
            );
        }

        $diperbarui = $riwayat[count($riwayat) - 1]["waktu"];

        $id_fas = "NULL";
        if (isset($id_fasilitas[$l["fasilitas"]])) {
            $id_fas = (int) $id_fasilitas[$l["fasilitas"]];
        }

        $id_teknisi = "NULL";
        if ($l["teknisi"] !== "" && isset($id_pengguna[$l["teknisi"]])) {
            $id_teknisi = (int) $id_pengguna[$l["teknisi"]];
        }

        if (!isset($id_pengguna[$l["pelapor"]])) {
            $log[] = "GAGAL: akun pelapor " . $l["pelapor"] . " tidak tersedia";
            $berhasil = false;
            continue;
        }

        $sql = "INSERT INTO laporan
                (kode, pelapor_id, fasilitas_id, nomor_ruang, judul, deskripsi, prioritas, status,
                 teknisi_id, lat, lng, foto, dibuat, diperbarui)
                VALUES
                ('TMP-" . $dibuat_ts . "-" . $jumlah_laporan . "',
                 " . (int) $id_pengguna[$l["pelapor"]] . ",
                 " . $id_fas . ",
                 '" . mysqli_real_escape_string($hub, $l["nomor_ruang"]) . "',
                 '" . mysqli_real_escape_string($hub, $l["judul"]) . "',
                 '" . mysqli_real_escape_string($hub, $l["deskripsi"]) . "',
                 '" . mysqli_real_escape_string($hub, $l["prioritas"]) . "',
                 '" . $l["status"] . "',
                 " . $id_teknisi . ",
                 " . ($l["lat"] === "" ? "NULL" : "'" . $l["lat"] . "'") . ",
                 " . ($l["lng"] === "" ? "NULL" : "'" . $l["lng"] . "'") . ",
                 NULL,
                 '" . $dibuat . "', '" . $diperbarui . "')";

        if (!mysqli_query($hub, $sql)) {
            $log[] = "GAGAL membuat laporan: " . mysqli_error($hub);
            $berhasil = false;
            continue;
        }

        $id_laporan = mysqli_insert_id($hub);
        $kode = "SGP-2026-" . str_pad($id_laporan, 4, "0", STR_PAD_LEFT);

        if (!mysqli_query($hub, "UPDATE laporan SET kode = '" . $kode . "' WHERE id = " . (int) $id_laporan)) {
            $log[] = "GAGAL memperbarui kode laporan: " . mysqli_error($hub);
            $berhasil = false;
        }

        $jumlah_laporan++;

        foreach ($riwayat as $r) {
            if (!isset($id_pengguna[$r["pengguna"]])) {
                $log[] = "GAGAL: akun " . $r["pengguna"] . " untuk riwayat tidak tersedia";
                $berhasil = false;
                continue;
            }

            if (!mysqli_query($hub, "INSERT INTO riwayat (laporan_id, pengguna_id, status, catatan, dibuat)
                VALUES (" . (int) $id_laporan . ", " . (int) $id_pengguna[$r["pengguna"]] . ",
                '" . $r["status"] . "', '" . mysqli_real_escape_string($hub, $r["catatan"]) . "',
                '" . $r["waktu"] . "')")) {
                $log[] = "GAGAL membuat riwayat: " . mysqli_error($hub);
                $berhasil = false;
            } else {
                $jumlah_riwayat++;
            }
        }
    }

    $log[] = $jumlah_laporan . " laporan contoh dan " . $jumlah_riwayat . " riwayat dibuat";

    return $berhasil;
}
