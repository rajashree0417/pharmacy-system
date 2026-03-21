<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Search Medicine</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="navbar">
<h2>💊 Pharmacy</h2>
<a href="index.php">Home</a>
</div>

<div class="container">

<div class="card">

<h2>🔍 Search Medicine</h2>

<form method="POST">
<input type="text" name="medicine" placeholder="Enter name" required>
<input type="submit" name="search" value="Search">
</form>

<br>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Stock</th>
<th>Price</th>
<th>Expiry</th>
<th>Description</th>
<th>Use</th>
</tr>

<?php
if(isset($_POST['search'])){
    $medicine = $_POST['medicine'];

    $res = mysqli_query($conn, "SELECT * FROM medicines WHERE name LIKE '%$medicine%'");

    while($row = mysqli_fetch_assoc($res)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['stock']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td><?php echo $row['expiry']; ?></td>
<td style="max-width:200px;"><?php echo $row['description']; ?></td>
<td style="max-width:200px;"><?php echo $row['medicine_use']; ?></td>
</tr>

<?php 
    }
}
?>

</table>

</div>

</div>

</body>
</html>
