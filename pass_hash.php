<?php
    $plainPassword = "AD654321";
    $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

    echo "Plain: " . $plainPassword . PHP_EOL;
    echo "Hash : " . $hash . PHP_EOL;
?>