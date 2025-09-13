<?php

$result = array_map(
    fn($n) => [
        "original" => $n,
        "squared"  => $n ** 2
    ],
    $numbers
);

print_r($result);

