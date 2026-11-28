

$(document).ready(function () {
    $("form.form-peran").submit(function () {
        return window.confirm("Simpan perubahan peran dan status akun ini?");
    });
});
