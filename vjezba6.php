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
