

var daftarPetunjuk = new Array();
daftarPetunjuk[0] = { id: "catatan-verifikasi", teks: "Contoh: kondisi sesuai foto, lanjutkan." };
daftarPetunjuk[1] = { id: "catatan-tolak", teks: "Contoh: duplikat dari SGP-2026-0008." };
daftarPetunjuk[2] = { id: "catatan-mulai", teks: "Contoh: tiba di lokasi, memeriksa panel listrik." };
daftarPetunjuk[3] = { id: "catatan-selesai", teks: "Bahan yang diganti, hasil pengujian, dan saran." };


function pasangBatasCatatan() {
    $.each(daftarPetunjuk, function (indeks, data) {
        $("#" + data.id).prop("maxLength", 255);
    });
}

function pasangSalinKode() {
    var tautan = $("#salin-kode");
    var kode;

    if (tautan.length === 0) {
        return;
    }

    kode = tautan.attr("title");
    tautan.removeAttr("title");
    tautan.data("kode-tiket", kode);

    tautan.click(function () {
        var kotak = $("<textarea />");
        var berhasil = false;

        kotak.val($(this).data("kode-tiket"));
        kotak.attr("readonly", "readonly");
        kotak.css({
            position: "absolute",
            left: "-9999px"
        });
        kotak.appendTo("body");
        kotak[0].select();

        try {
            berhasil = document.execCommand("copy");
        } catch (galat) {
            berhasil = false;
        }

        kotak.remove();

        if (!berhasil) {
            window.prompt("Salin kode tiket berikut:", $(this).data("kode-tiket"));
        }

        $(this).text("Kode disalin");
        return false;
    });
}

function pasangAnimasiTiket() {
    var kartu = $(".tiket");

    if (kartu.length === 0) {
        return;
    }

    kartu.hover(
        function () {
            $(this).stop(true, true)
                .animate({ top: "-3px" }, 150)
                .addClass("tiket-naik");
        },
        function () {
            $(this).stop(true, true)
                .animate({ top: "0px" }, 150, function () {
                    $(this).removeClass("tiket-naik");
                });
        }
    );
}

function periksaSelesai() {
    var form = $("#form-selesai");

    if (form.length === 0) {
        return;
    }

    form.submit(function () {
        var catatan = $("#catatan-selesai");
        var galat = $("#galat-selesai");

        if (catatan.val().trim().length < 10) {
            sigapTulisGalat(galat, "Tuliskan catatan pekerjaan minimal 10 karakter.");
            catatan.focus();
            return false;
        }

        return window.confirm("Tutup tiket ini sebagai selesai?");
    });
}

$(document).ready(function () {
    sigapPasangPetunjuk(daftarPetunjuk);
    pasangBatasCatatan();
    pasangSalinKode();
    pasangAnimasiTiket();
    periksaSelesai();
});
