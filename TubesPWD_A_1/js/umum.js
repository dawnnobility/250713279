

var sigapPetunjuk = new Array();


function sigapPasangMenu() {
    $("#tombol-menu").click(function () {
        var badan = $("body");
        var sisi = $("#sisi");

        if (badan.hasClass("nav-terbuka")) {
            sisi.stop(true, true).fadeOut(200, function () {
                badan.removeClass("nav-terbuka");
                $(this).css("display", "");
            });
        } else {
            badan.addClass("nav-terbuka");
            sisi.stop(true, true).hide().fadeIn(200);
        }
    });
}


function sigapTulisGalat(kotak, pesan) {
    if (typeof kotak === "string") {
        kotak = $(kotak);
    }

    if (kotak.length === 0) {
        return;
    }

    kotak.stop(true, true);

    if (pesan === "") {
        kotak.hide().text("");
        return;
    }

    kotak.hide().text(pesan).fadeIn(150);
}


function sigapPasangPesan() {
    $(".pesan-sukses, .pesan-info")
        .stop(true, true)
        .delay(2500)
        .fadeOut(400);
}


function sigapPasangPetunjuk(daftar) {
    sigapPetunjuk = daftar;

    $.each(daftar, function (indeks, data) {
        var kolom = $("#" + data.id);

        if (kolom.length === 0 || kolom.val() !== "") {
            return;
        }

        kolom.data("sedang-petunjuk", true);
        kolom.addClass("isian-petunjuk");
        kolom.val(data.teks);

        kolom.focus(function () {
            if ($(this).data("sedang-petunjuk")) {
                $(this).val("");
                $(this).removeClass("isian-petunjuk");
                $(this).data("sedang-petunjuk", false);
            }
        });

        kolom.blur(function () {
            if ($(this).val() === "") {
                $(this).val(data.teks);
                $(this).addClass("isian-petunjuk");
                $(this).data("sedang-petunjuk", true);
            }
        });
    });
}


function sigapBersihkanPetunjuk() {
    $.each(sigapPetunjuk, function (indeks, data) {
        var kolom = $("#" + data.id);

        if (kolom.length > 0 && kolom.data("sedang-petunjuk")) {
            kolom.val("");
            kolom.removeClass("isian-petunjuk");
            kolom.data("sedang-petunjuk", false);
        }
    });
}


function sigapPasangKonfirmasi() {
    $("form[title]").each(function () {
        var form = $(this);
        var pesan = form.attr("title");

        form.removeAttr("title");

        if (form.attr("id") !== "form-selesai") {
            form.data("pesan-konfirmasi", pesan);
        }
    });

    $("form").submit(function () {
        var pesan = $(this).data("pesan-konfirmasi");

        sigapBersihkanPetunjuk();

        if (typeof pesan === "string" && pesan !== "") {
            return window.confirm(pesan);
        }

        return true;
    });
}

$(document).ready(function () {
    sigapPasangMenu();
    sigapPasangPesan();
    sigapPasangKonfirmasi();
});
