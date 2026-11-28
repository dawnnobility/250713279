<?php


require_once __DIR__ . "/config.php";

mysqli_report(MYSQLI_REPORT_OFF);


function db()
{
    static $koneksi = null;

    if ($koneksi === null) {
        $koneksi = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if (!$koneksi) {
            $pesan = "Koneksi basis data gagal. " . PESAN_DB;
            die("<p style=\"font-family: Arial, sans-serif; padding: 24px;\">"
                . htmlspecialchars($pesan) . "</p>");
        }

        mysqli_set_charset($koneksi, "utf8mb4");
    }

    return $koneksi;
}


function db_query($sql)
{
    $hasil = mysqli_query(db(), $sql);

    if ($hasil === false) {
        $galat = mysqli_error(db());
        die("<p style=\"font-family: Arial, sans-serif; padding: 24px;\">"
            . "Query gagal: " . htmlspecialchars($galat) . "</p>");
    }

    return $hasil;
}


function db_all($sql)
{
    $hasil = db_query($sql);
    $baris = array();

    while ($data = mysqli_fetch_assoc($hasil)) {
        $baris[] = $data;
    }

    return $baris;
}


function db_one($sql)
{
    $hasil = db_query($sql);
    $data = mysqli_fetch_assoc($hasil);

    if ($data === null || $data === false) {
        return null;
    }

    return $data;
}

function db_value($sql, $bawaan = 0)
{
    $hasil = db_query($sql);
    $data = mysqli_fetch_row($hasil);

    if ($data === null || $data === false) {
        return $bawaan;
    }

    return $data[0];
}


function db_teks($nilai)
{
    return mysqli_real_escape_string(db(), trim($nilai));
}


function db_insert($sql)
{
    db_query($sql);
    return mysqli_insert_id(db());
}


function db_terpengaruh()
{
    return mysqli_affected_rows(db());
}


function db_siap()
{
    $hasil = @mysqli_query(db(), "SHOW TABLES LIKE 'pengguna'");

    if (!$hasil) {
        return false;
    }

    return mysqli_num_rows($hasil) > 0;
}
