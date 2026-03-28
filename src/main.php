<?php
require_once __DIR__. "/Calculatrice.php";
echo "hello\n";
$calc = new Calculatrice();
$res = $calc->additionner(1, 2);
echo "$res";
?>
