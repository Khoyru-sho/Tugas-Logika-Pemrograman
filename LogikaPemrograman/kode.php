<?php
// 1. Hanya satu kondisi positif
$status_coding = "selesai";

if ($status_coding == "selesai") {
    echo "1. YouTuber akan merekam video tutorial coding.<br>";
}


// 2. Hanya satu kondisi negatif
$bug_program = "ada";

if ($bug_program != "tidak ada") {
    echo "2. YouTuber tidak akan merekam video sebelum bug diperbaiki.<br>";
}


// 3. Dua kondisi
$hasil_compile = "berhasil";

if ($hasil_compile == "berhasil") {
    echo "3. Hasil coding akan dijelaskan di video.<br>";
} else {
    echo "3. YouTuber akan memperbaiki kode terlebih dahulu.<br>";
}


// 4. Lebih dari 2 kondisi
$tingkat_kesulitan = "sangat mudah";

if ($tingkat_kesulitan == "sangat mudah") {
    echo "4. Cocok untuk video tutorial pemula.<br>";
}
elseif ($tingkat_kesulitan == "cukup mudah") {
    echo "4. Cocok untuk penonton yang baru belajar.<br>";
}
elseif ($tingkat_kesulitan == "menengah") {
    echo "4. Cocok untuk penonton yang sudah memahami dasar coding.<br>";
}
elseif ($tingkat_kesulitan == "cukup sulit") {
    echo "4. Perlu penjelasan langkah demi langkah.<br>";
}
elseif ($tingkat_kesulitan == "sangat sulit") {
    echo "4. Perlu dibuat seri tutorial khusus.<br>";
}
else {
    echo "4. Tingkat kesulitan coding perlu dianalisis kembali.<br>";
}


// 5. Pengkondisian Bersarang (Nested)
$bahasa = "Python";
$tingkat = "mudah";

if ($bahasa == "Python") {

    if ($tingkat == "mudah") {
        echo "5. YouTuber membuat tutorial dasar Python.<br>";
    }
    elseif ($tingkat == "menengah") {
        echo "5. YouTuber membuat tutorial project Python.<br>";
    }
    elseif ($tingkat == "sulit") {
        echo "5. YouTuber membuat tutorial Python tingkat lanjut.<br>";
    }
    else {
        echo "5. Tingkat kesulitan tidak dikenali.<br>";
    }

}
elseif ($bahasa == "JavaScript") {

    if ($tingkat == "mudah") {
        echo "5. YouTuber membuat tutorial dasar JavaScript.<br>";
    }
    elseif ($tingkat == "menengah") {
        echo "5. YouTuber membuat tutorial membuat website interaktif.<br>";
    }
    elseif ($tingkat == "sulit") {
        echo "5. YouTuber membuat tutorial framework JavaScript.<br>";
    }
    else {
        echo "5. Tingkat kesulitan tidak dikenali.<br>";
    }

}
else {
    echo "5. Bahasa pemrograman tidak dikenali.<br>";
}


// 6. Pengkondisian dengan syarat DAN
$penjelasan = "jelas";
$kode = "rapi";

if ($penjelasan == "jelas" && $kode == "rapi") {
    echo "6. Video tutorial sangat mudah dipahami.<br>";
}
elseif ($penjelasan == "jelas" && $kode == "kurang rapi") {
    echo "6. Kode perlu diperbaiki.<br>";
}
elseif ($penjelasan == "kurang jelas" && $kode == "rapi") {
    echo "6. Penjelasan perlu diperjelas.<br>";
}
elseif ($penjelasan == "kurang jelas" && $kode == "berantakan") {
    echo "6. Video perlu direkam ulang.<br>";
}
else {
    echo "6. Kualitas video perlu diperiksa kembali.<br>";
}


// 7. Pengkondisian dengan syarat ATAU
$jenis_konten = "tutorial coding";

if ($jenis_konten == "tutorial coding" || $jenis_konten == "live coding" || $jenis_konten == "review project coding") {
    echo "7. YouTuber harus menyiapkan contoh kode program.<br>";
}
else {
    echo "7. YouTuber dapat membuat rencana konten terlebih dahulu.<br>";
}