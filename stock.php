<?php
include "db.php";
$message="";

if(isset($_POST['buy'])){
$id=$_POST['id'];
$qty=$_POST['quantity'];
$money=$_POST['money'];

$res=mysqli_query($conn,"SELECT * FROM medicines WHERE id=$id");
$row=mysqli_fetch_assoc($res);

$total=$qty*$row['price'];

if($qty>$row['stock'])
$message="❌ Not enough stock!";
else if($money<$total)
$message="❌ Insufficient money!";
else{
$change=$money-$total;
mysqli_query($conn,"UPDATE medicines SET stock=stock-$qty WHERE id=$id");
$message="✅ Bill ₹$total | Change ₹$change";
}
}

if(isset($_POST['restock'])){
$id=$_POST['id'];
$qty=$_POST['quantity'];
mysqli_query($conn,"UPDATE medicines SET stock=stock+$qty WHERE id=$id");
$message="🔄 Stock Restocked!";
}

$result=mysqli_query($conn,"SELECT * FROM medicines");
?>

<!DOCTYPE html>
<html>
<head>
<title>Stock</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="navbar">
<h2>💊 Pharmacy</h2>
<div>
<a href="index.php">Home</a>
<a href="search.php">Search</a>
<a href="expiry.php">Expiry</a>
</div>
</div>

<div class="container">

<h2>Medicine Stock</h2>
<div class="message"><?php echo $message; ?></div>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Stock</th>
<th>Price</th>
<th>Expiry</th>
<th>Buy</th>
<th>Restock</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['stock']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td><?php echo $row['expiry']; ?></td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<input type="number" name="quantity" placeholder="Qty" required>
<input type="number" name="money" placeholder="Money" required>
<input type="submit" name="buy" value="Buy">
</form>
</td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<input type="number" name="quantity" placeholder="Qty" required>
<input type="submit" name="restock" value="Restock">
</form>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>