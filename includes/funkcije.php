<?php
// TSD-4RT | DB | 21. 12. 2026.
const PDV = 25;

// Vraća cijenu s uračunatim PDV-om.
function cijenaSPdv($cijena)
{
    return $cijena * (100 + PDV) / 100;
}
