<html>
<head>
<style>
body {
    font-family: Arial;
    background-color: white;
}
.container {
    width: 400px;
    margin: auto;
    background: white;
    padding: 20px;
    border: 1px solid gray;
}
h2 {
    text-align: center;
    color: maroon;
}
input {
    width: 100%;
    padding: 8px;
    margin: 6px 0;
    box-sizing: border-box;
}
input[type=submit] {
    background-color: maroon;
    color: white;
    border: none;
}
</style>
</head>
<body>

<div class="container">
<h2>KSEB ELECTRICITY BILL</h2>

<form method="post">
    Customer Name:
    <input type="text" name="name" required>

    Consumer Number:
    <input type="text" name="number" required>

    Address:
    <input type="text" name="address" required>

    Units Consumed:
    <input type="number" name="units" required>

    <input type="submit" name="submit" value="Generate Bill">
</form>

<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $number = $_POST['number'];
    $address = $_POST['address'];
    $units = $_POST['units'];

    if($units <= 100)
        $bill = $units * 1.5;
    elseif($units <= 200)
        $bill = (100 * 1.5) + (($units - 100) * 2.5);
    elseif($units <= 300)
        $bill = (100 * 1.5) + (100 * 2.5) + (($units - 200) * 4);
    else
        $bill = (100 * 1.5) + (100 * 2.5) + (100 * 4) + (($units - 300) * 5);

    echo "<hr>";
    echo "<h2>BILL DETAILS</h2>";
    echo "Customer Name: $name <br><br>";
    echo "Consumer Number: $number <br><br>";
    echo "Address: $address <br><br>";
    echo "Units Consumed: $units <br><br>";
    echo "Total Bill: Rs. " . number_format($bill, 2);
}
?>
</div>
</body>
</html>
