<?php
$conn=mysqli_connect("localhost","root","","food");

if(!$conn)
{
    die("Connection Failed");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Food Details</title>

    <style>

        body{
            margin:0;
            padding:0;
            font-family:Arial;
            background:linear-gradient(to right,#ff9966,#ff5e62);
        }

        .container{
            width:400px;
            margin:60px auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0px 0px 15px gray;
        }

        h2{
            text-align:center;
            color:#ff5e62;
        }

        input[type=text]{
            width:100%;
            padding:12px;
            margin-top:8px;
            margin-bottom:15px;
            border:1px solid gray;
            border-radius:8px;
        }

        input[type=submit]{
            width:100%;
            padding:12px;
            background:#ff5e62;
            color:white;
            border:none;
            border-radius:8px;
            font-size:16px;
            cursor:pointer;
        }

        input[type=submit]:hover{
            background:#ff9966;
        }

        .success{
            text-align:center;
            color:green;
            font-weight:bold;
        }

    </style>

</head>
<body>

<div class="container">

<h2>Add Food Details</h2>

<form method="post">

    Food Name:
    <input type="text" name="food_name" required>

    Quantity:
    <input type="text" name="quantity" required>

    Location:
    <input type="text" name="location" required>

    Donor Name:
    <input type="text" name="donor_name" required>

    <input type="submit" name="submit" value="Add Food">

</form>

<?php

if(isset($_POST['submit']))
{
    $food_name=$_POST['food_name'];
    $quantity=$_POST['quantity'];
    $location=$_POST['location'];
    $donor_name=$_POST['donor_name'];

    $query="INSERT INTO food_details(food_name,quantity,location,donor_name)
            VALUES('$food_name','$quantity','$location','$donor_name')";

    $result=mysqli_query($conn,$query);

    if($result)
    {
        echo "<p class='success'>Food Details Added Successfully</p>";
    }
    else
    {
        echo "Error";
    }
}

?>

</div>

</body>
</html>