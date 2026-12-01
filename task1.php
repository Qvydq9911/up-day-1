<?php
$br = (php_sapi_name() === 'cli') ? PHP_EOL : '<br>';

$rub     = 15000;
$usdRate = 92.5;
$eurRate = 99.8;

$usd = $rub / $usdRate;
$usd *= 0.98;

$eur = $rub / $eurRate;
$eur *= 0.98;

$usd = round($usd, 2);
$eur = round($eur, 2);

echo "$rub руб. = $usd долларов (с учётом комиссии 2%)" . $br;
echo "$rub руб. = $eur евро (с учётом комиссии 2%)" . $br;

if ($usd < 100) {
    echo "Сумма слишком мала для обмена" . $br;
}
?>