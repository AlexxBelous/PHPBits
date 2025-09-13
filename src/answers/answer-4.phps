<?php

parse_str($data, $dataOutput);

echo "Name: " . $dataOutput['name'] . "<br>";
echo "Age: " . $dataOutput['age'] . "<br>";
echo "Skill 1: " . $dataOutput['skills'][0] . "<br>";
echo "Skill 2: " . $dataOutput['skills'][1] . "<br>";
echo "City: " . $dataOutput['city'] . "<br>";

