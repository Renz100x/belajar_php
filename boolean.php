<?php

$nama_siswa = "Satria";
$nilai_mtk = 100;
$nilai_fisika = 59;
$nilai_kimia = 78;

$nilai_rata_rata = ($nilai_mtk + $nilai_fisika + $nilai_kimia) / 3; // 

$kkm_rata_rata = 75;
$nilai_minimal = 60;

if ($nilai_rata_rata >= $kkm_rata_rata && $nilai_mtk >= $nilai_minimal && $nilai_fisika >= $nilai_minimal && $nilai_kimia >= $nilai_minimal) {
    echo "Selamat, " . $nama_siswa . "! Anda dinyatakan LULUS dengan nilai rata-rata " . number_format($nilai_rata_rata, 2) . ".";
} else {
    echo "Maaf, " . $nama_siswa . "! Anda dinyatakan TIDAK LULUS. ";
    echo "Nilai rata-rata Anda: " . number_format($nilai_rata_rata, 2) . ".";
}

?>