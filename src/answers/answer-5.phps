<?php

// 1. Функция для безопасного доступа к вложенным ключам
 function getValue(array $array, array $keys, $default = null) {
     $current = $array;
     foreach ($keys as $key) {
         if (isset($current[$key])) {
             $current = $current[$key];
         } else {
             return $default; // если ключа нет, возвращаем дефолт
         }
     }
     return $current;
 }

 // 2. Превращаем в массив
 parse_str($data, $parsed);

 // 3. Заворачиваем в ключ "user" (чтобы структура совпадала с вызовами getValue)
 $data = ['user' => [
     'name'    => $parsed['name'] ?? null,
     'age'     => $parsed['age'] ?? null,
     'skills'  => $parsed['skills'] ?? [],
     'address' => [
         'city' => $parsed['city'] ?? null,
         'zip'  => $parsed['zip'] ?? null,
     ],
 ]];

 // 4. Получаем значения безопасно
 $name   = getValue($data, ['user', 'name'], 'Unknown');
 $age    = getValue($data, ['user', 'age'], 0);
 $skill1 = getValue($data, ['user', 'skills', 0], 'None');
 $skill2 = getValue($data, ['user', 'skills', 1], 'None');
 $city   = getValue($data, ['user', 'address', 'city'], 'No city');
 $zip    = getValue($data, ['user', 'address', 'zip'], '00000');

 // 5. Выводим
 echo "Name: $name<br>";
 echo "Age: $age<br>";
 echo "Skill 1: $skill1<br>";
 echo "Skill 2: $skill2<br>";
 echo "City: $city<br>";
 echo "ZIP: $zip<br>";
<br>";

