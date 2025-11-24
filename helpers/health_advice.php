<?php

function getHealthAdvice($bmi, $umur, $gender)
{
    $advice = [];

    if ($bmi < 18.5) {
        $advice[] = "Tingkatkan asupan kalori dengan makanan bergizi.";
        $advice[] = "Konsumsi lebih banyak protein seperti ayam, telur, kacang-kacangan.";
        $advice[] = "Lakukan latihan kekuatan ringan untuk menambah massa otot.";
    } 
    elseif ($bmi < 24.9) {
        $advice[] = "Pertahankan pola makan sehat dan seimbang.";
        $advice[] = "Tetap lakukan olahraga ringan 3–4 kali per minggu.";
        $advice[] = "Cek berat badan setiap 2–4 minggu untuk memantau stabilitas.";
    } 
    elseif ($bmi < 29.9) {
        $advice[] = "Kurangi makanan berlemak dan tinggi gula.";
        $advice[] = "Perbanyak konsumsi sayur, buah, dan air putih.";
        $advice[] = "Lakukan aktivitas fisik seperti jalan cepat 30 menit per hari.";
    } 
    else {
        $advice[] = "Hindari makanan cepat saji dan gorengan.";
        $advice[] = "Kurangi minuman manis dan camilan tinggi kalori.";
        $advice[] = "Tingkatkan aktivitas fisik secara bertahap.";
        $advice[] = "Pertimbangkan konsultasi dengan ahli gizi jika berat badan terus meningkat.";
    }


    if ($umur < 18) {
        $advice[] = "Karena masih dalam masa pertumbuhan, pastikan pola makan tidak terlalu dibatasi.";
        $advice[] = "Fokus pada gizi seimbang untuk mendukung perkembangan.";
    }

    if ($umur >= 65) {
        $advice[] = "Hindari olahraga yang terlalu berat untuk sendi.";
        $advice[] = "Prioritaskan latihan fleksibilitas dan berjalan santai.";
        $advice[] = "Pastikan konsumsi kalsium dan vitamin D cukup.";
    }

    if ($gender === 'Perempuan') {
        $advice[] = "Perhatikan kebutuhan zat besi untuk mencegah anemia pada perempuan.";
    }

    if ($gender === 'Laki-laki') {
        $advice[] = "Pilih latihan kekuatan untuk menjaga massa otot.";
    }

    return implode(" ", $advice);
}
?>
