<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $number = $_POST['number'];
    $units = $_POST['units'];
    if($units <= 50)
        $bill = $units * 3.35;
    else if($units <= 100)
        $bill = 50*3.35 + ($units-50)*4.25;
    else if($units <= 150)
        $bill = 50*3.35 + 50*4.25 + ($units-100)*5.35;
    else
        $bill = 50*3.35 + 50*4.25 + 50*5.35 + ($units-150)*7.20;
    $fixed = 50;
    $total = $bill + $fixed;
    $due = date("d-m-Y", strtotime("+15 days"));
    $disconnect = date("d-m-Y", strtotime("+25 days"));
}
?>
<html>
<body style="background:#F5F0E6; font-family:Arial;">
<div style="background:white; width:350px; margin:40px auto; padding:20px;">
<h2>Electricity Bill</h2>
<form method="POST">
Consumer Name:
<input type="text" name="name" required><br><br>
Consumer Number:
<input type="text" name="number" required><br><br>
Units Consumed:
<input type="number" name="units" min="0" required><br><br>
<button type="submit" name="submit">Generate Bill</button>
</form>
<?php
if(isset($_POST['submit']))
{
?>
<hr>
<h3>Bill Details</h3>
Name: <?php echo htmlspecialchars($name); ?><br><br>
Consumer Number: <?php echo htmlspecialchars($number); ?><br><br>
Units: <?php echo $units; ?><br><br>
Energy Charge: Rs. <?php echo number_format($bill,2); ?><br><br>
Fixed Charge: Rs. <?php echo $fixed; ?><br><br>
Total Bill: Rs. <?php echo number_format($total,2); ?><br><br><hr>
Due Date: <?php echo $due; ?><br><br>
Disconnection Date: <?php echo $disconnect; ?><br><br>
<?php
}
?>
</div>
</body>
</html>
