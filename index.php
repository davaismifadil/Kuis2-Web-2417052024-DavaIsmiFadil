<?php

$nama_toko = "Himakom Koperasi";
function hitungTotal($harga) {
    global $nama_toko;
    echo "<b>Selamat Datang di " . $nama_toko . "</b><br><br>";
    static $jumlah_transaksi = 0;
    $jumlah_transaksi++; 
    echo "Ini adalah transaksi ke-" . $jumlah_transaksi . "<br>";
    echo "Harga barang: Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "<hr>";
}
hitungTotal(50000);
hitungTotal(125000);
hitungTotal(75000);

?>
