<?php


require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/db.php";


function pengguna_aktif()
{
    static $pengguna = false;

    if ($pengguna !== false) {
        return $pengguna;
    }

    if (!isset($_SESSION["pengguna_id"])) {
        $pengguna = null;
        return $pengguna;
    }

    $id = (int) $_SESSION["pengguna_id"];
    $data = db_one("SELECT * FROM pengguna WHERE id = " . $id . " AND aktif = 1 LIMIT 1");

    if ($data === null) {
        unset($_SESSION["pengguna_id"]);
        $pengguna = null;
        return $pengguna;
    }

    $pengguna = $data;
    return $pengguna;
}

function sudah_masuk()
{
    $pengguna = pengguna_aktif();
    return $pengguna !== null;
}


function peran_boleh($pengguna, $daftar)
{
    if ($pengguna === null) {
        return false;
    }

    foreach ($daftar as $peran) {
        if ($pengguna["role"] === $peran) {
            return true;
        }
    }

    return false;
}

function wajib_masuk()
{
    if (!sudah_masuk()) {
        flash("info", "Silakan masuk untuk membuka halaman tersebut.");
        alihkan(halaman("login"));
    }
}

function wajib_peran($daftar)
{
    wajib_masuk();
    $pengguna = pengguna_aktif();

    if (!peran_boleh($pengguna, $daftar)) {
        flash("galat", "Halaman tersebut hanya dapat dibuka oleh " . implode(", ", $daftar) . ".");
        alihkan(halaman("laporan"));
    }
}


function boleh_semua_laporan()
{
    return peran_boleh(pengguna_aktif(), array("admin", "teknisi"));
}
