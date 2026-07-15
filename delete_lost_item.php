<?php

session_start();

include 'config.php';

$id=$_GET['id'];

$sql="DELETE FROM lost_item
WHERE lost_id='$id'";

if(mysqli_query($conn,$sql))
{

echo "

<script>

alert('Report Deleted Successfully!');

window.location='view_lost_items.php';

</script>

";

}

else
{

echo "Delete Failed";

}

?>