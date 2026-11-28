

var daftarPetunjuk = new Array();
daftarPetunjuk[0] = { id: "judul", teks: "Contoh: Lampu ruang TA-201 mati sebagian" };
daftarPetunjuk[1] = { id: "nomor_ruang", teks: "Contoh: TA-201, dekat papan informasi" };
daftarPetunjuk[2] = { id: "prioritas", teks: "Contoh: Tinggi" };

function pasangBatasNomorRuang() {
    $("#nomor_ruang").prop("maxLength", 160);
}

function pasangPenghitung() {
    var kolom = $("#deskripsi");
    var kotak = $("#hitung-deskripsi");
    var batas = 1200;

    if (kolom.length === 0 || kotak.length === 0) {
        return;
    }

    kolom.prop("maxLength", batas);

    kolom.keyup(function () {
        kotak.text(" " + $(this).val().length + " karakter dari " + batas);
    });
}

function periksaLaporan() {
    var sah = true;

    sigapBersihkanPetunjuk();
    sigapTulisGalat("#galat-fasilitas, #galat-nomor-ruang, #galat-judul, #galat-deskripsi, #galat-prioritas", "");

    if ($("#fasilitas_id").val() === "") {
        sigapTulisGalat("#galat-fasilitas", "Pilih gedung dan lantai terlebih dahulu.");
        sah = false;
    }

    if ($("#nomor_ruang").val().trim().length < 1) {
        sigapTulisGalat("#galat-nomor-ruang", "Nomor ruang wajib diisi.");
        sah = false;
    }

    if ($("#judul").val().trim().length < 8) {
        sigapTulisGalat("#galat-judul", "Judul minimal 8 karakter dan menjelaskan gangguan.");
        sah = false;
    }

    if ($("#deskripsi").val().trim().length < 20) {
        sigapTulisGalat("#galat-deskripsi", "Uraian minimal 20 karakter agar teknisi memahami kondisi.");
        sah = false;
    }

    if ($("#prioritas").val().trim().length < 1) {
        sigapTulisGalat("#galat-prioritas", "Prioritas wajib diisi.");
        sah = false;
    }

    return sah;
}

$(document).ready(function () {
    sigapPasangPetunjuk(daftarPetunjuk);
    pasangBatasNomorRuang();
    pasangPenghitung();

    $("#form-laporan").submit(function () {
        return periksaLaporan();
    });
});
