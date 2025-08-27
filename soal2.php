<?php
$jumlah = 10; // banyak angka yang ingin ditampilkan
$angka = 5;   // angka awal
$deret = [$angka]; // array untuk menyimpan deret angka

// Membuat deret sebanyak $jumlah angka
for ($i = 1; $i < $jumlah; $i++) {
    // Langkah pertama -> kali 5
    $angka = $angka * 5;
    
    // Langkah kedua -> dikurangi 1
    $angka = $angka - 1;
    
    // Menambahkan angka ke dalam array deret
    $deret[] = $angka;
}

// Menampilkan deret angka
echo "Deret angka: " . implode(", ", $deret);
?>
