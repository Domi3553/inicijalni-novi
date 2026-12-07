<?php
// TSD-4RT | DB | 7. 12. 2026.
header('Content-Type: text/plain; charset=utf-8');

echo "=== A1 — brojevi od 1 do 10 ===\n";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}
echo "\n\n";

echo "=== A1 — parni brojevi od 2 do 20 (samo promjenom koraka) ===\n";
for ($i = 2; $i <= 20; $i += 2) {
    echo $i . " ";
}
echo "\n\n";

echo "=== A1 — odbrojavanje ===\n";
for ($i = 10; $i >= 1; $i--) {
    echo $i . " ";
}
echo "Start!\n\n";

echo "=== A1 — zbroj od 1 do 100 ===\n";
$zbroj = 0;
for ($i = 1; $i <= 100; $i++) {
    $zbroj += $i;
}
echo "Zbroj od 1 do 100: $zbroj\n\n";

echo "=== A2 — praćenje izvođenja ===\n";
$z = 0;
for ($i = 1; $i <= 4; $i++) {
    $z += $i * 2;
    echo "prolaz $i: \$z = $z\n";
}
echo "\$i nakon petlje: $i\n\n";

echo "=== B1 — PIN ===\n";
$pokusajaUSekundi = 1000;
$godinaUSekundama = 365 * 24 * 60 * 60;

$n = 1;
while (10 ** $n / $pokusajaUSekundi <= $godinaUSekundama) {
    $n++;
}
echo "Najmanji broj znamenki: $n\n";
echo "(" . number_format(10 ** $n / $pokusajaUSekundi / 86400, 0, ',', '.') . " dana za sve kombinacije)\n";
echo "\n";

echo "=== B2 — break i continue ===\n";
for ($i = 1; $i <= 10; $i++) {
    if ($i % 3 === 0) {
        continue;
    }
    if ($i > 7) {
        break;
    }
    echo $i . " ";
}
echo "\n";

echo "\n=== D razina 3 — usluge ===\n";
$usluge = ["Analiza sigurnosti weba", "Edukacija zaposlenika", "Sigurnosne politike"];
for ($i = 0; $i < count($usluge); $i++) {
    echo ($i + 1) . ". " . $usluge[$i] . "\n";
}
