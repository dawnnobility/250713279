<?php


require_once __DIR__ . "/config.php";


function sigap_base()
{
    $skrip = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"]);
    $folder = str_replace("\\", "/", dirname($skrip));

    if ($folder === "/" || $folder === ".") {
        return "";
    }

    return rtrim($folder, "/");
}


function aset($jalur)
{
    return sigap_base() . "/" . ltrim($jalur, "/");
}


function halaman($nama)
{
    return sigap_base() . "/" . trim($nama, "/") . ".xhtml";
}


function tindakan($nama)
{
    $nama = trim($nama, "/");

    if (substr($nama, -4) === ".php") {
        $nama = substr($nama, 0, -4);
    }

    return sigap_base() . "/" . $nama . ".php";
}


function alihkan($alamat)
{
    header("Location: " . $alamat);
    exit;
}


function post_teks($kunci, $bawaan = "")
{
    if (!isset($_POST[$kunci]) || !is_string($_POST[$kunci])) {
        return $bawaan;
    }

    return trim($_POST[$kunci]);
}


function post_mentah($kunci, $bawaan = "")
{
    if (!isset($_POST[$kunci]) || !is_string($_POST[$kunci])) {
        return $bawaan;
    }

    return $_POST[$kunci];
}


function get_teks($kunci, $bawaan = "")
{
    if (!isset($_GET[$kunci]) || !is_string($_GET[$kunci])) {
        return $bawaan;
    }

    return trim($_GET[$kunci]);
}


function get_int($kunci, $bawaan = 0)
{
    if (!isset($_GET[$kunci])) {
        return $bawaan;
    }

    return (int) $_GET[$kunci];
}


function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}


function ringkas($teks, $panjang = 90)
{
    $teks = trim($teks);

    if (strlen($teks) <= $panjang) {
        return $teks;
    }

    return substr($teks, 0, $panjang - 3) . "...";
}


function inisial($nama)
{
    $bagian = explode(" ", trim($nama));
    $hasil = "";

    if (count($bagian) > 0 && $bagian[0] !== "") {
        $hasil .= strtoupper(substr($bagian[0], 0, 1));
    }

    if (count($bagian) > 1) {
        $terakhir = $bagian[count($bagian) - 1];
        $hasil .= strtoupper(substr($terakhir, 0, 1));
    }

    return $hasil;
}



function flash($jenis, $pesan)
{
    if (!isset($_SESSION["flash"])) {
        $_SESSION["flash"] = array();
    }

    $_SESSION["flash"][] = array("jenis" => $jenis, "pesan" => $pesan);
}

function ambil_flash()
{
    if (!isset($_SESSION["flash"])) {
        return array();
    }

    $daftar = $_SESSION["flash"];
    unset($_SESSION["flash"]);

    return $daftar;
}


function status_daftar()
{
    return array("baru", "diverifikasi", "dikerjakan", "selesai", "ditolak");
}

function peran_label($peran)
{
    switch ($peran) {
        case "admin":
            return "Admin Fasilitas";
        case "teknisi":
            return "Teknisi";
        case "pelapor":
            return "Pelapor";
        default:
            return "Pengguna";
    }
}

function status_label($status)
{
    switch ($status) {
        case "baru":
            return "Baru";
        case "diverifikasi":
            return "Diverifikasi";
        case "dikerjakan":
            return "Dikerjakan";
        case "selesai":
            return "Selesai";
        case "ditolak":
            return "Ditolak";
        default:
            return "Tidak diketahui";
    }
}

function status_kelas($status)
{
    return "status-" . $status;
}


function lokasi_laporan($laporan)
{
    $bagian = array();

    if (isset($laporan["gedung"]) && $laporan["gedung"] !== "") {
        $bagian[] = $laporan["gedung"];
    }

    if (isset($laporan["lantai"]) && $laporan["lantai"] !== "") {
        $bagian[] = "lantai " . $laporan["lantai"];
    }

    if (isset($laporan["nomor_ruang"]) && $laporan["nomor_ruang"] !== "") {
        $bagian[] = "ruang " . $laporan["nomor_ruang"];
    }

    return implode(", ", $bagian);
}



function bulan_indo($nomor)
{
    $bulan = array(
        1 => "Januari",
        2 => "Februari",
        3 => "Maret",
        4 => "April",
        5 => "Mei",
        6 => "Juni",
        7 => "Juli",
        8 => "Agustus",
        9 => "September",
        10 => "Oktober",
        11 => "November",
        12 => "Desember"
    );

    if (isset($bulan[(int) $nomor])) {
        return $bulan[(int) $nomor];
    }

    return "";
}

function tanggal_indo($waktu, $dengan_jam = true)
{
    if ($waktu === null || $waktu === "") {
        return "-";
    }

    $stempel = strtotime($waktu);

    if ($stempel === false) {
        return "-";
    }

    $teks = date("j", $stempel) . " " . bulan_indo(date("n", $stempel)) . " " . date("Y", $stempel);

    if ($dengan_jam) {
        $teks .= ", " . date("H:i", $stempel);
    }

    return $teks;
}

function waktu_lalu($waktu)
{
    $selisih = time() - strtotime($waktu);

    if ($selisih < 60) {
        return "Baru saja";
    }

    if ($selisih < 3600) {
        return (int) round($selisih / 60) . " menit lalu";
    }

    if ($selisih < 86400) {
        return (int) round($selisih / 3600) . " jam lalu";
    }

    if ($selisih < 172800) {
        return "Kemarin";
    }

    return (int) round($selisih / 86400) . " hari lalu";
}



function csrf_token()
{
    if (!isset($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(16));
    }

    return $_SESSION["csrf"];
}

function csrf_field()
{
    static $nomor = 0;
    $nomor++;

    return "<input type=\"hidden\" name=\"csrf\" id=\"csrf-" . $nomor
        . "\" value=\"" . e(csrf_token()) . "\" />";
}


function csrf_periksa($kembali)
{
    $kirim = "";

    if (isset($_POST["csrf"]) && is_string($_POST["csrf"])) {
        $kirim = $_POST["csrf"];
    }

    if (!isset($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], $kirim)) {
        flash("galat", "Sesi formulir tidak valid. Silakan ulangi pengiriman.");
        alihkan($kembali);
    }
}


function foto_url($nama)
{
    if ($nama === null || $nama === "") {
        return "";
    }

    return aset(UPLOAD_URL . "/" . $nama);
}
