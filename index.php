<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deret Angka Kelipatan 3</title>
</head>
<body>
    <h1>Deret Angka Kelipatan 3 (Dikali 4 lalu dikurangi 1)</h1>
    
    <p>
      <?php
$jumlah = 10; // banyak angka yang ingin ditampilkan
$angka = 4;   // angka awal
$deret = [$angka]; // array untuk menyimpan deret angka

// Membuat deret sebanyak $jumlah angka
for ($i = 1; $i < $jumlah; $i++) {
    if ($i % 2 == 1) { 
        // langkah ganjil -> kali 3
        $angka = $angka * 3;
    } else {
        // langkah genap -> dikurangi 1
        $angka = $angka - 1;
    }
    $deret[] = $angka; // Menambahkan angka ke dalam array deret
}

// Menampilkan deret angka
echo "Deret angka: " . implode(", ", $deret);
?>
</p>

    <!-- Deret Kedua -->
    <h2>2. Deret Angka Kelipatan 5 (Dikurangi 1 lalu dikali 5, mulai dari 5)</h2>
    <p>
      <?php
        $jumlah = 10; // banyak angka yang ingin ditampilkan
        $angka = 5;   // angka awal
        $deret2 = [$angka]; // array untuk menyimpan deret angka

        // Membuat deret sebanyak $jumlah angka
        for ($i = 1; $i < $jumlah; $i++) {
            if ($i % 2 == 1) { 
                // langkah ganjil -> dikurangi 1
                $angka = $angka - 1;
            } else {
                // langkah genap -> kali 5
                $angka = $angka * 5;
            }
            $deret2[] = $angka; // Menambahkan angka ke dalam array deret
        }

        // Menampilkan deret angka
        echo "Deret angka: " . implode(", ", $deret2);
      ?>
    </p>

</body>
</html>
