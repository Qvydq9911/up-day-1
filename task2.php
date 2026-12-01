<?php
$br = (php_sapi_name() === 'cli') ? PHP_EOL : '<br>';

$fizzCount = 0;

for ($i = 1; $i <= 30; $i++) {
    if ($i % 3 == 0 && $i % 5 == 0) {
        $text = "FizzBuzz";
    } elseif ($i % 3 == 0) {
        $text = "Fizz";
        $fizzCount++;
    } elseif ($i % 5 == 0) {
        $text = "Buzz";
    } else {
        $text = $i;
    }

    if ($i % 2 == 0) {
        $parity = "чётное";
    } else {
        $parity = "нечётное";
    }

    echo "$text ($parity)" . $br;
}
echo $br . "Слово Fizz напечатано раз: $fizzCount" . $br;
?>