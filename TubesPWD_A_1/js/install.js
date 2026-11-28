

$(document).ready(function () {
    var pesan = $("#konfirmasi-pasang").val();

    if (pesan === null || pesan === undefined || String(pesan) === "") {
        return;
    }

    $("#form-pasang").submit(function () {
        return window.confirm(pesan);
    });
});
