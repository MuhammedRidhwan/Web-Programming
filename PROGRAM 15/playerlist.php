<!DOCTYPE html>
<html>
<head>
    <title>Indian Cricket Players</title>
</head>
<body>
<h2 align="center">Indian Cricket Players</h2>
<?php
$players = array("Virat Kohli", "Rohit Sharma", "MS Dhoni", "Jasprit Bumrah", "Hardik Pandya");
echo "<table border='1' align='center' cellpadding='10'>";
echo "<tr style='background-color:lightblue; color:black;'><th>Sl.No</th><th>Player Name</th></tr>";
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
