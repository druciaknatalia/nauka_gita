<?php
function srednia($a, $b) {
    return ($a + $b) / 2;
}

function srednia_wazona($a, $b, $w1, $w2) {
    return (($a * $w1) + ($b * $w2)) / ($w1 + $w2);
}
?>
