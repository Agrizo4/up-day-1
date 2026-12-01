<?php
$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;

$allInUsd = round($rub / $usdRate);
$allInEur = round($rub / $eurRate);

$usd = round($allInUsd - $allInUsd * 0.02);
$eur = round($allInEur - $allInEur * 0.02);

if($usd < 100){
    echo '«Сумма слишком мала для обмена»';
} else {
    echo "$rub руб. = $usd долларов (с учетом комиссии) \n";
    echo "$rub руб. = $eur евро (с учетом комиссии)  \n";
}