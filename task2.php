<?php
$br = "\n";
$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";

$names = [];
$prices = [];

foreach (explode(",", $data) as $item) {
    $parts = explode(":", trim($item));

    $names[] = $parts[0];
    $prices[] = (int)$parts[1];
}

function formatPrice($p) {
    return $p . " руб.";
}

$total_sum = array_sum($prices);
$max_price = max($prices);
$min_price = min($prices);
$avg_price = round($total_sum / count($prices));

echo "Задание 2: Анализ списка покупок" . $br;
echo "Общая сумма: " . formatPrice($total_sum) . $br;
echo "Самый дорогой товар: " . formatPrice($max_price) . $br;
echo "Самый дешёвый товар: " . formatPrice($min_price) . $br;
echo "Средняя цена: " . formatPrice($avg_price) . $br;
echo $br;

sort($names);
echo "Список товаров (по алфавиту): " . implode(", ", $names) . $br;
?>