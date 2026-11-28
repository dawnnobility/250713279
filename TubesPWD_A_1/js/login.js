

function periksaMasuk() {
    var username = $("#username");
    var password = $("#password");
    var sah = true;

    if (username.length === 0 || password.length === 0) {
        return true;
    }

    sigapTulisGalat("#galat-username, #galat-password", "");

    if (username.val().replace(/ /g, "") === "") {
        sigapTulisGalat("#galat-username", "Username atau email belum diisi.");
        sah = false;
    }

    if (password.val() === "") {
        sigapTulisGalat("#galat-password", "Kata sandi belum diisi.");
        sah = false;
    }

    return sah;
}

$(document).ready(function () {
    $("#form-masuk").submit(function () {
        return periksaMasuk();
    });

    $("#username").focus();
});
