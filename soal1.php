<?php

$jml = $_GET['jml'];
echo "<table border=1>\n";
for ($a = $jml; $a > 0; $a--) {
    $hasil = 0;
    for ($kolom = $a; $kolom >= 1; $kolom--) {
        $hasil += $kolom;
    }
    echo "<tr>\n";
    echo "<td colspan=$jml>TOTAL : $hasil</td>";
    echo "</tr>\n";
    echo "<tr>\n";
    for ($b = $a; $b > 0; $b--) {
        echo "<td>$b</td>";
    }
    echo "</tr>\n";
}
echo "</table>";
?>