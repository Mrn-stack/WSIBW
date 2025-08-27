<html>

<head></head>
<body>
    <h3> Deret angka kelipatan 5 dimulai dari angka 1 kemudian dikurangi 1 </h3>
    <?php
    $count = 10;
    $currentNumber = 1;
    $series = [$currentNumber];

    for ($i = 1; $i < $count; $i++) {
        $currentNumber = ($i % 2 !== 0) ? $currentNumber * 5 : $currentNumber - 1;
        $series[] = $currentNumber;
    }

    echo "\n";
    echo implode(", ", $series);
    ?>
<body>
</html>