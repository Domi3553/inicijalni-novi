<?php
// TSD-4RT | DB | 21. 12. 2026.

// A1
function kvadrat($broj) {
    return $broj * $broj;
}

function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
}

// A2
function a($x) {
    echo $x * 2;
}

function b($x) {
    return $x * 2;
}

// B1
function ukupnoSPdv($cijena, $stopa = 0.25) {
    return $cijena * (1 + $stopa);
}

function trajanje($minute) {
    $sati = intdiv($minute, 60);
    $ostatak = $minute % 60;

    if ($sati === 0) {
        return "$ostatak min";
    }
    return "$sati h $ostatak min";
}

// B2
function povecaj($brojac) {
    $brojac++;   // mijenja se samo lokalna kopija
    return $brojac;
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<title>Vježba 9 — funkcije</title>
</head>
<body>
<h1>Vježba 9 — funkcije</h1>

<h2>A1 — Sintaksa</h2>
<p>kvadrat(7) = <?= kvadrat(7) ?></p>
<p>kvadrat(kvadrat(2)) = <?= kvadrat(kvadrat(2)) ?></p>
<p>formatirajCijenu(1234.5) = <?= formatirajCijenu(1234.5) ?></p>

<h2>A2 — echo ili return</h2>
<p>b(5) + 1 = <?= b(5) + 1 ?></p>
<p>a(5) ispiše: <?php a(5); ?></p>
<p>$r = a(5) ispiše <?php $r = a(5); ?>, a var_dump($r) kaže: <?php var_dump($r); ?></p>
<p>b(b(3)) = <?= b(b(3)) ?></p>

<h2>B1 — Više parametara i zadana vrijednost</h2>
<p>ukupnoSPdv(100) = <?= ukupnoSPdv(100) ?></p>
<p>ukupnoSPdv(100, 0.13) = <?= ukupnoSPdv(100, 0.13) ?></p>
<p>trajanje(135) = <?= trajanje(135) ?></p>
<p>trajanje(45) = <?= trajanje(45) ?></p>

<h2>B2 — Doseg varijabli</h2>
<?php $brojac = 5; ?>
<p>povecaj($brojac) = <?= povecaj($brojac) ?></p>
<p>$brojac nakon poziva = <?= $brojac ?></p>
</body>
</html>
