

var daftarPetunjuk = new Array();
daftarPetunjuk[0] = { id: "gedung", teks: "Contoh: Gedung Thomas Aquinas" };
daftarPetunjuk[1] = { id: "lantai", teks: "Contoh: 2" };

function periksaFasilitas() {
    var gedung = $("#gedung");
    var lantai = $("#lantai");
    var sah = true;

    sigapBersihkanPetunjuk();
    sigapTulisGalat("#galat-gedung, #galat-lantai", "");

    if (gedung.val().replace(/ /g, "").length < 3) {
        sigapTulisGalat("#galat-gedung", "Nama gedung minimal 3 karakter.");
        sah = false;
    }

    if (lantai.val().replace(/ /g, "") === "") {
        sigapTulisGalat("#galat-lantai", "Lantai wajib diisi (isi 0 untuk area luar).");
        sah = false;
    }

    return sah;
}

$(document).ready(function () {
    sigapPasangPetunjuk(daftarPetunjuk);

    $("#form-fasilitas").submit(function () {
        return periksaFasilitas();
    });
});
