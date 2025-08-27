<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Workshop Sistem Informasi Berbasis Web</title>
</head>
<body>
    <?php
    // Deret 1: kelipatan 3 mulai dari 4 kemudian dikurangi 1
    echo "<h3>Deret Kelipatan 3</h3>";
    $a = 4;
    $b = [];

    for($i=1; $i <= 10; $i++){
        $b[] = $a;

        if($i % 2 == 1){
            $a *= 3;   // kalau urutan ganjil → kali 3
        } else {
            $a -= 1;   // kalau urutan genap → dikurangi 1
        }
    }

    // tampilkan hasil deret
    echo implode(", ", $b);
    ?>
</body>
</html>