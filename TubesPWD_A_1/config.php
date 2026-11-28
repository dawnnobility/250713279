<?php

// ---------------------------------------------------------------------------
define("APP_NAME", "SIGAP");
define("APP_LONG", "Sistem Informasi Gangguan dan Perbaikan Fasilitas");
define("APP_CAMPUS", "Universitas Atma Jaya Yogyakarta");
define("APP_PENGELOLA", "Biro Sarana dan Prasarana");


define("DEMO_LOGIN_CEPAT", true);

// ---------------------------------------------------------------------------
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "sigap_delivery2");

// ---------------------------------------------------------------------------
define("UPLOAD_DIR", __DIR__ . "/images");
define("UPLOAD_URL", "images");
define("MAX_UPLOAD", 2097152); // 2 MB

// ---------------------------------------------------------------------------
date_default_timezone_set("Asia/Jakarta");

session_name("SIGAP_SEBAGIAN");

if (session_id() === "") {
    session_start();
}

// ---------------------------------------------------------------------------
define("PESAN_DB", "Basis data belum siap. Jalankan pemasangan di install.xhtml.");
