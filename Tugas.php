<?php
echo "<h3>Deret A</h3>";
$a = 4;
echo $a . " ";
$selisih = 2;
for ($i = 1; $i < 7; $i++) {
    $a = $a + $selisih;
    echo $a . " ";
    $selisih++;
}
echo "<br><br>";

echo "<h3>Deret B</h3>";
$a = 2;
$ulang = 0;

for ($i = 1; $i <= 7; $i++) {
    echo $a . " ";
    $ulang++;
    if ($ulang == 2) {
        $a++;
        $ulang = 0;
    }
}
echo "<br><br>";

echo "<h3>Deret C</h3>";
$a = 1;
$b = 9;
for ($i = 1; $i <= 7; $i++) {
    if ($i % 2 == 1) {
        echo $a . " ";
        $a++;
    } else {
        echo $b . " ";
        $b++;
    }
}
echo "<br><br>";
?>
