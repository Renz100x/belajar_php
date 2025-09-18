<?php

$kota = array("Malang", "Jakarta", "Surabaya");

$biodata = array("Satria", "69 kg", "Komplek balitra jaya permai");

echo "<h1>Daftar Kota:</h1>";
foreach ($kota as $nama_kota) {
    echo $nama_kota . "<br>";
}

echo "<h1>Biodata:</h1>";
foreach ($biodata as $data) {
    echo $data . "<br>";
}

echo "<h1>Nama saya adalah satria</h1>";

echo "<h1>Ini Adalah Kota $biodata[2]"

?>