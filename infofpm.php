<?php
$load = sys_getloadavg();
echo "Charge système : " . $load[0] . "% (1 min) | " . $load[1] . "% (5 min) | " . $load[2] . "% (15 min)";
?>

