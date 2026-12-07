<?php
// TSD-4RT | DB | 7. 12. 2026.
header('Content-Type: text/plain; charset=utf-8');

echo "=== A1 — == i === ===\n";

var_dump(5 == "5");
var_dump(5 === "5");
var_dump(0 == "");
var_dump("abc" == 0);
var_dump(null == false);
echo "\n";

echo "=== A2 — logički operatori ===\n";

$dan = 3; $sat = 10;
echo "dan = $dan, sat = $sat: ";
var_dump($sat >= 8 && $sat <= 15 && $dan >= 1 && $dan <= 5);

$dan = 5; $sat = 16;
echo "dan = $dan, sat = $sat: ";
var_dump($sat >= 8 && $sat <= 15 && $dan >= 1 && $dan <= 5);

$dan = 6; $sat = 9;
echo "dan = $dan, sat = $sat: ";
var_dump($sat >= 8 && $sat <= 15 && $dan >= 1 && $dan <= 5);
echo "\n";

echo "=== B1 — cijena prema godini ===\n";

$cijenaEur = 40;
$tecaj = 7.53450;
$cijenaKn = $cijenaEur * $tecaj;

$godina = 2022;
if ($godina < 2023) {
    echo number_format($cijenaKn, 2, ',', '.') . " kn\n";
} elseif ($godina === 2023) {
    echo number_format($cijenaEur, 2, ',', '.') . " € (" . number_format($cijenaKn, 2, ',', '.') . " kn)\n";
} else {
    echo number_format($cijenaEur, 2, ',', '.') . " €\n";
}

$godina = 2023;
if ($godina < 2023) {
    echo number_format($cijenaKn, 2, ',', '.') . " kn\n";
} elseif ($godina === 2023) {
    echo number_format($cijenaEur, 2, ',', '.') . " € (" . number_format($cijenaKn, 2, ',', '.') . " kn)\n";
} else {
    echo number_format($cijenaEur, 2, ',', '.') . " €\n";
}

$godina = 2024;
if ($godina < 2023) {
    echo number_format($cijenaKn, 2, ',', '.') . " kn\n";
} elseif ($godina === 2023) {
    echo number_format($cijenaEur, 2, ',', '.') . " € (" . number_format($cijenaKn, 2, ',', '.') . " kn)\n";
} else {
    echo number_format($cijenaEur, 2, ',', '.') . " €\n";
}
echo "\n";

echo "=== B2 — match: današnji dan ===\n";

$danUTjednu = (int) date("N");
$nazivDana = match ($danUTjednu) {
    1 => "ponedjeljak",
    2 => "utorak",
    3 => "srijeda",
    4 => "četvrtak",
    5 => "petak",
    6 => "subota",
    7 => "nedjelja",
};
echo "Danas je $nazivDana.\n\n";

echo "=== B2 — switch: prvo slovo imena ===\n";

$ime = "Karlo";
switch (strtolower($ime[0])) {
    case "a":
    case "e":
    case "i":
    case "o":
    case "u":
        echo "$ime: Ime počinje samoglasnikom\n";
        break;
    default:
        echo "$ime: Ime počinje suglasnikom\n";
}

$ime = "zdenko";
switch (strtolower($ime[0])) {
    case "a":
    case "e":
    case "i":
    case "o":
    case "u":
        echo "$ime: Ime počinje samoglasnikom\n";
        break;
    default:
        echo "$ime: Ime počinje suglasnikom\n";
}

$ime = "ana";
switch (strtolower($ime[0])) {
    case "a":
    case "e":
    case "i":
    case "o":
    case "u":
        echo "$ime: Ime počinje samoglasnikom\n";
        break;
    default:
        echo "$ime: Ime počinje suglasnikom\n";
}
