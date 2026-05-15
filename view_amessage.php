<?php
$conn=mysqli_connect("localhost","root","","food");

if(!$conn)
{
    die("Database Connection Failed");
}

$query="SELECT * FROM registeration";

$result=mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Details</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            min-height:100vh;
            background:linear-gradient(135deg,#ff6a00,#ee0979,#00c9ff,#92fe9d);
            background-size:400% 400%;
            animation:bgAnimation 10s ease infinite;
            padding:40px;
        }

        @keyframes bgAnimation{
            0%{
                background-position:0% 50%;
            }
            50%{
                background-position:100% 50%;
            }
            100%{
                background-position:0% 50%;
            }
        }

        .container{
            width:95%;
            margin:auto;
            background:rgba(255,255,255,0.15);
            backdrop-filter:blur(10px);
            border-radius:20px;
            padding:30px;
            box-shadow:0 8px 32px rgba(0,0,0,0.3);
        }

        h2{
            text-align:center;
            color:white;
            font-size:40px;
            margin-bottom:30px;
            text-shadow:2px 2px 5px black;
        }

        table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:15px;
        }

        th{
            background:#ff0080;
            color:white;
            padding:18px;
            font-size:18px;
        }

        td{
            padding:15px;
            text-align:center;
            color:#222;
            font-weight:bold;
        }

        tr:nth-child(odd){
            background:#ffeaa7;
        }

        tr:nth-child(even){
            background:#81ecec;
        }

        tr:hover{
            background:#fab1a0;
            transform:scale(1.01);
            transition:0.3s;
        }

    </style>

</head>
<body>

<div class="container">

<h2>🌟 Registration Details 🌟</h2>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Address</th>
    <th>DOB</th>
    <th>Gender</th>
</tr>

<?php

if($result)
{
    while($row=mysqli_fetch_array($result))
    {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['address']; ?></td>
    <td><?php echo $row['dob']; ?></td>
    <td><?php echo $row['gender']; ?></td>
</tr>

<?php
    }
}
else
{
    echo "<tr><td colspan='7'>No Data Found</td></tr>";
}
?>

</table>

</div>

</body>
</html>