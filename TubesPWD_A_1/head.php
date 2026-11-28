<?php


if (!function_exists("halaman")) {
    http_response_code(403);
    exit;
}

$pengguna = pengguna_aktif();
$judul_halaman = isset($judul_halaman) ? $judul_halaman : "Laporan";
$keterangan_halaman = isset($keterangan_halaman) ? $keterangan_halaman : "";
$halaman_ini = isset($halaman_ini) ? $halaman_ini : "laporan";
$nav_aktif = isset($nav_aktif) ? $nav_aktif : "laporan";

$nav_hitung = 0;

$menu = array();
$menu[] = array("kunci" => "laporan", "label" => "Laporan", "alamat" => halaman("laporan"), "jumlah" => $nav_hitung);

if ($pengguna !== null && $pengguna["role"] !== "admin") {
    $menu[] = array("kunci" => "laporan-baru", "label" => "Laporan baru", "alamat" => halaman("laporan-baru"), "jumlah" => 0);
}

if ($pengguna !== null && $pengguna["role"] === "admin") {
    $menu[] = array("kunci" => "fasilitas", "label" => "Fasilitas", "alamat" => halaman("fasilitas"), "jumlah" => 0);
    $menu[] = array("kunci" => "pengguna", "label" => "Pengguna", "alamat" => halaman("pengguna"), "jumlah" => 0);
}

$menu[] = array("kunci" => "profil", "label" => "Profil", "alamat" => halaman("profil"), "jumlah" => 0);

if (!isset($pesan_flash)) {
    $pesan_flash = ambil_flash();
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="id" lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo e($judul_halaman); ?> - SIGAP UAJY</title>
    <link rel="stylesheet" type="text/css" href="<?php echo e(aset("css/" . $halaman_ini . ".css")); ?>" />
</head>
<body class="aplikasi">
<div id="bingkai">

    <div id="sisi">
        <a href="<?php echo halaman("laporan"); ?>" id="merek">
            <img src="<?php echo e(aset("images/logo-uajy.png")); ?>"
                 alt="Lambang Universitas Atma Jaya Yogyakarta" width="34" height="40" />
            <span class="nama">SIGAP</span>
            <span class="sub">Gangguan dan perbaikan fasilitas</span>
        </a>

        <p class="grup">Ruang kerja</p>
        <ul>
            <?php foreach ($menu as $item) { ?>
            <li<?php echo $nav_aktif === $item["kunci"] ? " class=\"aktif\"" : ""; ?>>
                <a href="<?php echo $item["alamat"]; ?>">
                    <?php echo e($item["label"]); ?>
                    <?php if ((int) $item["jumlah"] > 0) { ?>
                    <span class="jumlah"><?php echo (int) $item["jumlah"]; ?></span>
                    <?php } ?>
                </a>
            </li>
            <?php } ?>
        </ul>

        <?php if ($pengguna !== null) { ?>
        <div class="kaki">
            <a class="pengguna" href="<?php echo halaman("profil"); ?>">
                <?php if ($pengguna["foto"] !== null && $pengguna["foto"] !== "") { ?>
                <img src="<?php echo e(foto_url($pengguna["foto"])); ?>" class="inisial foto-profil"
                     alt="Foto profil <?php echo e($pengguna["nama"]); ?>" width="30" height="30" />
                <?php } else { ?>
                <span class="inisial"><?php echo e(inisial($pengguna["nama"])); ?></span>
                <?php } ?>
                <span class="nama"><?php echo e($pengguna["nama"]); ?></span>
                <span class="peran"><?php echo e(peran_label($pengguna["role"])); ?></span>
            </a>
            <a class="keluar" href="<?php echo tindakan("logout"); ?>">Keluar</a>
        </div>
        <?php } ?>
    </div>

    <div id="atas">
        <button type="button" id="tombol-menu" title="Buka menu navigasi">Menu</button>
        <span class="lingkup"><?php echo e(APP_PENGELOLA); ?> &middot; <?php echo e(APP_CAMPUS); ?></span>
        <span class="kanan">
            <span class="tanggal"><?php echo e(tanggal_indo(date("Y-m-d"), false)); ?></span>
            <span class="pemisah">|</span>
            <span class="nama-pengguna"><?php echo $pengguna !== null ? e($pengguna["nama"]) : "Tamu"; ?></span>
        </span>
    </div>

    <div id="lembar">
        <div id="kanvas">
