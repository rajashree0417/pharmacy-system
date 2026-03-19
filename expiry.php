<?php
include "db.php";
$res=mysqli_query($conn,"SELECT * FROM medicines");
?>

<!DOCTYPE html>
<html>
<head>
<title>Expiry</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="navbar">
<h2>💊 Pharmacy</h2>
<a href="index.php">Home</a>
</div>

<div class="container">

<div class="card">

<h2>⚠ Expiry Medicines</h2>

<table>

<tr>
<th>Name</th>
<th>Stock</th>
<th>Expiry</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($res)){
if($row['expiry'] <= date('Y-m-d', strtotime('+30 days'))){
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['stock']; ?></td>
<td>⚠ <?php echo $row['expiry']; ?></td>
</tr>

<?php }} ?>

</table>

</div>

</div>

</body>
</html>