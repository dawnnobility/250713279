

var daftarUsername = new Array();
var daftarEmail = new Array();


function bacaDaftar(teks) {
    var hasil = new Array();
    var bagian;
    var nilai;
    var i;

    if (teks === null || teks === undefined || String(teks) === "") {
        return hasil;
    }

    bagian = String(teks).split("|");

    for (i = 0; i < bagian.length; i++) {
        nilai = bagian[i].trim();

        if (nilai !== "") {
            hasil.push(nilai);
        }
    }

    return hasil;
}

function sudahAda(daftar, nilai) {
    var i;

    for (i = 0; i < daftar.length; i++) {
        if (String(daftar[i]).toLowerCase() === nilai.toLowerCase()) {
            return true;
        }
    }

    return false;
}


function tulisGalat(id, teks) {
    sigapTulisGalat("#" + id, teks);
}

function periksaUsername() {
    var kolom = $("#username");
    var nilai;
    var pola = /^[A-Za-z0-9_]+$/;

    if (kolom.length === 0) {
        return true;
    }

    nilai = kolom.val().trim();
    tulisGalat("galat-username", "");

    if (nilai === "") {
        tulisGalat("galat-username", "Username belum diisi.");
        return false;
    }

    if (nilai.length < 4) {
        tulisGalat("galat-username", "Username minimal 4 karakter.");
        return false;
    }

    if (!pola.test(nilai)) {
        tulisGalat("galat-username", "Gunakan huruf, angka, atau garis bawah tanpa spasi.");
        return false;
    }

    if (sudahAda(daftarUsername, nilai)) {
        tulisGalat("galat-username", "Username ini sudah dipakai. Pilih nama lain.");
        return false;
    }

    return true;
}

function periksaEmail() {
    var kolom = $("#email");
    var nilai;
    var pola = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (kolom.length === 0) {
        return true;
    }

    nilai = kolom.val().trim().toLowerCase();
    tulisGalat("galat-email", "");

    if (nilai === "") {
        tulisGalat("galat-email", "Email belum diisi.");
        return false;
    }

    if (!pola.test(nilai)) {
        tulisGalat("galat-email", "Format email belum benar, misalnya nama@uajy.ac.id.");
        return false;
    }

    if (sudahAda(daftarEmail, nilai)) {
        tulisGalat("galat-email", "Email ini sudah terdaftar. Gunakan email lain atau masuk.");
        return false;
    }

    return true;
}

function periksaDaftar() {
    var nama = $("#nama");
    var sandi = $("#password");
    var sandi2 = $("#password2");
    var setuju = $("#setuju");
    var sah = true;

    if (nama.length === 0 || sandi.length === 0 || sandi2.length === 0 || setuju.length === 0) {
        return true;
    }

    tulisGalat("galat-nama", "");
    tulisGalat("galat-password", "");
    tulisGalat("galat-password2", "");
    tulisGalat("galat-setuju", "");

    if (nama.val().trim() === "") {
        tulisGalat("galat-nama", "Nama lengkap belum diisi.");
        sah = false;
    }

    if (!periksaUsername()) {
        sah = false;
    }

    if (!periksaEmail()) {
        sah = false;
    }

    if (sandi.val().length < 8) {
        tulisGalat("galat-password", "Kata sandi minimal 8 karakter.");
        sah = false;
    }

    if (sandi2.val() !== sandi.val()) {
        tulisGalat("galat-password2", "Ulangi kata sandi dengan isian yang sama.");
        sah = false;
    }

    if (!setuju.prop("checked")) {
        tulisGalat("galat-setuju", "Centang pernyataan sebelum mendaftar.");
        sah = false;
    }

    return sah;
}


$(document).ready(function () {
    var form = $("#form-daftar");
    var username = $("#username");
    var email = $("#email");

    if (form.length > 0) {
        daftarUsername = bacaDaftar($("#daftar-username").val());
        daftarEmail = bacaDaftar($("#daftar-email").val());

        form.submit(function () {
            return periksaDaftar();
        });
    }

    if (username.length > 0) {
        username.blur(periksaUsername);
        username.focus();
    }

    if (email.length > 0) {
        email.blur(periksaEmail);
    }
});
