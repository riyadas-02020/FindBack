<?php

include 'config.php';

echo "Database Connected Successfully!<br><br>";

$sql = "SELECT user_id, name, email, role FROM users";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
        echo "ID: ".$row['user_id']."<br>";
        echo "Name: ".$row['name']."<br>";
        echo "Email: ".$row['email']."<br>";
        echo "Role: ".$row['role']."<br>";
        echo "----------------------------<br>";
    }
}
else
{
    echo "No users found.";
}
?>