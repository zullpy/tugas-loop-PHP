<?php
    for ($x = 5; $x >= 1; $x--) {
        for ($s = 5; $s > $x; $s--) {
            echo "&nbsp;&nbsp;&nbsp;";
        }
        for ($y = 1; $y <= (2 * $s - 1); $y++) {
            echo "* ";
        }
        echo "<br>";
    }
?>
