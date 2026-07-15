<?php

session_start();

include 'config.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id']) || !isset($_GET['type']))
{
    die("Invalid Request");
}

$item_id = $_GET['id'];

$item_type = $_GET['type'];

if(isset($_POST['submit']))
{

    $user_id = $_SESSION['user_id'];

    $message = mysqli_real_escape_string($conn,$_POST['message']);

    $proof = mysqli_real_escape_string($conn,$_POST['proof_of_ownership']);

    $claim_status = "Pending";

    /* ---------- Upload Proof Image ---------- */

    $proof_image = "No Image";

    if(isset($_FILES['proof_image']) && $_FILES['proof_image']['name']!="")
    {

        $proof_image = time()."_".$_FILES['proof_image']['name'];

        move_uploaded_file(

            $_FILES['proof_image']['tmp_name'],

            "images/".$proof_image

        );

    }

    $sql="INSERT INTO claims
    (user_id,item_type,item_id,message,proof_of_ownership,proof_image,claim_status)

    VALUES

    (
    '$user_id',
    '$item_type',
    '$item_id',
    '$message',
    '$proof',
    '$proof_image',
    '$claim_status'
    )";

    if(mysqli_query($conn,$sql))
    {

        echo "

        <script>

        alert('Claim Submitted Successfully!');

        window.location='dashboard.php';

        </script>

        ";

    }

    else
    {

        echo mysqli_error($conn);

    }

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Claim Item</title>

</head>

<body>

<h1>Submit Ownership Proof</h1>

<form method="POST" enctype="multipart/form-data">

<b>Why do you think this item is yours?</b>

<br><br>

<textarea

name="message"

rows="4"

cols="60"

required>

</textarea>

<br><br>

<b>Proof of Ownership</b>

<br>

<small>

Mention details only the real owner would know.

Example:

Color, Brand, Serial Number,

Unique Marks,

Contents Inside,

Purchase Details,

Anything that proves ownership.

</small>

<br><br>

<textarea

name="proof_of_ownership"

rows="8"

cols="60"

required>

</textarea>

<br><br>

<b>Upload Proof Image (Optional)</b>

<br>

<input

type="file"

name="proof_image"

accept="image/*">

<br><br>

<button name="submit">

Submit Claim

</button>

</form>

</body>

</html>