<?php

session_start();

include 'config.php';

$id=$_GET['id'];

$sql="SELECT * FROM lost_item WHERE lost_id='$id'";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{

$item_name=$_POST['item_name'];

$location=$_POST['location'];

$status=$_POST['status'];

$update="
UPDATE lost_item

SET

item_name='$item_name',

location='$location',

status='$status'

WHERE lost_id='$id'
";

if(mysqli_query($conn,$update))
{

echo "

<script>

alert('Report Updated Successfully!');

window.location='view_lost_items.php';

</script>

";

}

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Item</title>

</head>

<body>

<h1>Edit Lost Item</h1>

<form method="POST">

Item Name<br>

<input
type="text"
name="item_name"
value="<?php echo $row['item_name']; ?>">

<br><br>

Location<br>

<input
type="text"
name="location"
value="<?php echo $row['location']; ?>">

<br><br>

Status<br>

<select name="status">

<option>Lost</option>

<option>Found</option>

<option>Claimed</option>

</select>

<br><br>

<button name="update">

Update

</button>

</form>

</body>

</html>