

function periksaProfil() {
    var nama = $("#nama");
    var email = $("#email");
    var polaEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var sah = true;

    sigapTulisGalat("#galat-nama, #galat-email", "");

    if (nama.val().replace(/ /g, "").length < 2) {
        sigapTulisGalat("#galat-nama", "Nama lengkap wajib diisi.");
        sah = false;
    }

    if (!polaEmail.test(email.val())) {
        sigapTulisGalat("#galat-email", "Format email belum benar.");
        sah = false;
    }

    return sah;
}

function periksaSandi() {
    var lama = $("#sandi_lama");
    var baru = $("#sandi_baru");
    var ulang = $("#sandi_ulang");
    var sah = true;

    sigapTulisGalat("#galat-sandi-lama, #galat-sandi-baru, #galat-sandi-ulang", "");

    if (lama.val() === "") {
        sigapTulisGalat("#galat-sandi-lama", "Masukkan kata sandi sekarang.");
        sah = false;
    }

    if (baru.val().length < 8) {
        sigapTulisGalat("#galat-sandi-baru", "Kata sandi baru minimal 8 karakter.");
        sah = false;
    }

    if (ulang.val() !== baru.val()) {
        sigapTulisGalat("#galat-sandi-ulang", "Ulangi kata sandi belum sama.");
        sah = false;
    }

    return sah;
}

$(document).ready(function () {
    $("#form-profil").submit(function () {
        return periksaProfil();
    });

    $("#form-sandi").submit(function () {
        return periksaSandi();
    });
});
