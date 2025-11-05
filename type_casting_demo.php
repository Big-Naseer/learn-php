<?php
echo "=== (string) Casting ===\n";
$x = 123;
var_dump((string)$x);

echo "\n=== (int) Casting ===\n";
$x = 45.9;
var_dump((int)$x);
$x = "100 apples";
var_dump((int)$x);
$x = "apples";
var_dump((int)$x);

echo "\n=== (float) Casting ===\n";
$x = "12.34";
var_dump((float)$x);
$x = 100;
var_dump((float)$x);

echo "\n=== (bool) Casting ===\n";
var_dump((bool)0);       // false
var_dump((bool)"");      // false
var_dump((bool)[]);      // false
var_dump((bool)null);    // false
var_dump((bool)123);     // true
var_dump((bool)"Hello"); // true

echo "\n=== (array) Casting ===\n";
$x = "Hello";
var_dump((array)$x);
$x = 25;
var_dump((array)$x);

echo "\n=== (object) Casting ===\n";
$x = "World";
var_dump((object)$x);

$arr = ["name" => "Nasiru", "age" => 25];
$obj = (object)$arr;
echo $obj->name . "\n"; // Access object property
var_dump($obj);

echo "\n=== (unset) Casting ===\n";
$x = 999;
// $y = (unset)$x;
var_dump($y);
?>
