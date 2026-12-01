<?php
$login = 'fahargaleev';
$loginUpper = strtoupper(mb_substr($login, 0, 3));
$specSymbol = ["!","#","$","%"];
$random = rand(100, 999);
$randomSpecSymbol = $specSymbol[rand(0, count($specSymbol) - 1)];

$password = "$loginUpper$random$randomSpecSymbol";

echo "$password\n";
echo mb_strlen($password);
echo "\n";

if(mb_strlen($password) < 8) {
    $password = str_pad($password, 8, "!");
}

$maskPass = mb_substr($password, 0, 2) . str_repeat("*", mb_strlen($password) - 2);
echo "$maskPass\n";