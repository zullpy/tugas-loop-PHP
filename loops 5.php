<?php
    for ($x = 1; $x <= 5; $x++) {
        for ($s = 5; $s > $x; $s--) {
            echo "&nbsp;&nbsp;&nbsp;";
        }
        for ($y = 1; $y <= (2 * $s - 1); $y++) {
            echo "* ";
        }
        echo "<br>";
    }
?>
