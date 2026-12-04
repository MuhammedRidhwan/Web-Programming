<?php
// Create an array of student names
$students = array("Rahul", "Anu", "John", "Arun", "Meera");

// Display original array
echo "<h3>Original Student Names</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";

// Sort in ascending order
asort($students);
echo "<h3>Ascending Order</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";

// Sort in descending order
arsort($students);
echo "<h3>Descending Order</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";
?>
