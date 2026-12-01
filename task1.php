<?php
$br = "\n";
$login = "ershov";

$part1 = mb_strtoupper(mb_substr($login, 0, 3));
$part2 = rand(100, 999);

$special_chars = ["!", "#", "$", "%"];
$part3 = $special_chars[rand(0, count($special_chars) - 1)];

$password = $part1 . $part2 . $part3;

echo "Задание 1: Генератор паролей" . $br;
echo "Исходный пароль: " . $password . $br;
echo "Длина пароля: " . mb_strlen($password) . " символов" . $br;

if (mb_strlen($password) < 8) {
    $diff = 8 - mb_strlen($password);
    $password = $password . str_repeat("!", $diff);
    echo "Пароль был дополнен до 8 символов." . $br;
}

$pass_len = mb_strlen($password);
$masked_password = mb_substr($password, 0, 2) . str_repeat("*", $pass_len - 2);

echo "Итоговый замаскированный пароль: " . $masked_password . $br;
?>