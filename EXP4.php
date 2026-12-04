<!DOCTYPE html>
<html>
<head>
    <title>Indian Cricket Players</title>
</head>
<body>

<h2 align="center">Indian Cricket Players</h2>

<?php
// Create an array of Indian cricket players
$players = array("Virat Kohli", "Rohit Sharma", "MS Dhoni", "Jasprit Bumrah", "Hardik Pandya");

// Display players in HTML table
echo "<table border='1' align='center' cellpadding='10'>";
echo "
<tr><th>Sl.No</th><th>Player Name</th></tr>";

$i = 1;

foreach ($players as $player) {
    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td>$player</td>";
    echo "</tr>";
    $i++;
}

echo "</table>";
?>

</body>
</html>
