<?php

$students = array("Rahul", "Anu", "John", "Arun", "Meera");

echo "<h3>Original Student Names</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";

asort($students);
echo "<h3>Ascending Order</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";

arsort($students);
echo "<h3>Descending Order</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";
?>
