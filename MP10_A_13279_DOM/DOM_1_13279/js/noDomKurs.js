var rupiah = prompt("Masukkan nominal uang dalam Rupiah (IDR):");
var usd = parseFloat(rupiah) / 18255.5;
alert("Hasil konversi ke USD: US$" + usd.toFixed(2));