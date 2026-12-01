<?php
$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";

foreach(explode(",", $data) as $line) {
    $parts = explode(":", trim($line));
    $names[] = $parts[0];
    $prices[]  = (int)$parts[1];
}

$sumPrice = array_sum($prices);
$maxPrice = max($prices);
$minPrice = min($prices);
$avgPrice = round($sumPrice / count($prices));

function formatPrice($price)
{
    return "$price руб.";
}

echo "Общая сумма: $sumPrice\n";
echo "Максимальная цена: $maxPrice\n";
echo "Минимальная цена: $minPrice\n";
echo "Средняя цена: $avgPrice\n";

foreach($prices as $price) {
    echo formatPrice($price);
    echo "\n";
}

sort($names);
echo "Список: " . implode(', ',$names);