<?php
/**
 * Jawaban Soal Nomor 3 UTS Content Management System
 * Nama: Cinthia Klaricha Pebrin
 */

echo "<pre style='text-align: center; font-family: monospace; line-height: 1;'>";

// 1. Bagian Atas: Segitiga siku-siku bertambah (1-10 baris)
for ($i = 1; $i <= 10; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "<br>";
}

// 2. Bagian Tengah Atas: Pola melebar dengan celah (6 baris)
for ($i = 1; $i <= 6; $i++) {
    // Sisi kiri
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    // Celah tengah (10 bintang statis)
    echo " ********** ";
    // Sisi kanan
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "<br>";
}

// 3. Bagian Tengah Bawah: Pola mengecil dengan celah (5 baris)
for ($i = 5; $i >= 1; $i--) {
    // Sisi kiri
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    // Celah tengah (10 bintang statis)
    echo " ********** ";
    // Sisi kanan
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "<br>";
}

// 4. Bagian Bawah: Segitiga siku-siku berkurang (10-1 baris)
for ($i = 10; $i >= 1; $i--) {
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "<br>";
}

echo "</pre>";
?>