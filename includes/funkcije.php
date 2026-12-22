<?php
// TSD-4RT | DB | 21. 12. 2026.
const PDV = 0.25;

// Vraća cijenu s uračunatim PDV-om.
function cijenaSPdv($cijena) {
    return $cijena * (1 + PDV);
}

// Vraća iznos u hrvatskom zapisu, npr. 1.234,50 €.
function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
}

// Vraća ocjenu kao tekst od punih i praznih zvjezdica.
function zvjezdice($ocjena, $najvise = 5) {
    $tekst = "";
    for ($i = 1; $i <= $najvise; $i++) {
        $tekst .= $i <= $ocjena ? "★" : "☆";
    }
    return $tekst;
}

// Vraća true ako radimo: pon–pet 8–16, sub 9–13, nedjeljom zatvoreno.
function jeOtvoreno($dan, $sat) {
    if ($dan >= 1 && $dan <= 5) {
        return $sat >= 8 && $sat < 16;
    }
    if ($dan === 6) {
        return $sat >= 9 && $sat < 13;
    }
    return false;
}

// Vraća pozdrav prema dobu dana.
function pozdravPremaSatu($sat) {
    if ($sat < 12) {
        return "Dobro jutro";
    }
    if ($sat < 18) {
        return "Dobar dan";
    }
    return "Dobra večer";
}
