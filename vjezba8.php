<?php
// TSD-4RT | DB | 15. 12. 2026.
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<title>Vježba 8 — nizovi</title>
</head>
<body>
<h1>Vježba 8 — nizovi</h1>

<h2>A1 — Stvaranje, čitanje i dodavanje</h2>
<?php
$dani = ["Ponedjeljak", "Utorak", "Srijeda", "Četvrtak", "Petak", "Subota", "Nedjelja"];
$zadnjiIndeks = count($dani) - 1;

echo "<p>Prvi dan: $dani[0]<br>Zadnji dan: $dani[$zadnjiIndeks]</p>";

for ($i = 0; $i < count($dani); $i++) {
    echo $dani[$i] . "<br>";
}
?>

<h2>A2 — Petlja foreach</h2>
<ol>
<?php
foreach ($dani as $dan) {
    echo "<li>$dan</li>";
}
?>
</ol>

<h2>B1 — Ključevi umjesto brojeva</h2>
<?php
$tvrtka = [
    "naziv"         => "SecureLine",
    "grad"          => "Daruvar",
    "godinaOsnutka" => 2025,
];

echo "<p>{$tvrtka['naziv']} iz grada {$tvrtka['grad']} radi od {$tvrtka['godinaOsnutka']}.</p>";

$tvrtka["email"] = "info@secureline.hr";

foreach ($tvrtka as $kljuc => $vrijednost) {
    echo "$kljuc: $vrijednost<br>";
}
?>

<h2>B2 — Niz nizova</h2>
<?php
$usluge = [
    ["naziv" => "Procjena rizika",       "cijena" => 450],
    ["naziv" => "Sigurnosna analiza",    "cijena" => 1280],
    ["naziv" => "Edukacija zaposlenika", "cijena" => 300],
];

$zbroj = 0;
$najskuplja = $usluge[0];   // na početku zapamti prvu
$ispod500 = 0;

foreach ($usluge as $usluga) {
    echo $usluga["naziv"] . " — " . $usluga["cijena"] . " €<br>";

    $zbroj += $usluga["cijena"];

    if ($usluga["cijena"] > $najskuplja["cijena"]) {
        $najskuplja = $usluga;
    }
    if ($usluga["cijena"] < 500) {
        $ispod500++;
    }
}

echo "<p>Zbroj cijena: $zbroj €<br>";
echo "Najskuplja usluga: {$najskuplja['naziv']}<br>";
echo "Broj usluga ispod 500 €: $ispod500</p>";
?>

<h2>B3 — Funkcije za nizove</h2>
<?php
$ocjene = [4, 5, 3, 5, 2];
$prosjek = array_sum($ocjene) / count($ocjene);
echo "<p>Prosjek ocjena: " . number_format($prosjek, 2, ",", ".") . "<br>";

rsort($ocjene);   // mijenja sam niz, zato se rezultat ne sprema u novu varijablu
echo "Ocjene silazno: " . implode(", ", $ocjene) . "</p>";

$tehnologije = explode(",", "HTML,CSS,PHP,SQL");
echo "<ul>";
foreach ($tehnologije as $tehnologija) {
    echo "<li>$tehnologija</li>";
}
echo "</ul>";
?>
</body>
</html>
