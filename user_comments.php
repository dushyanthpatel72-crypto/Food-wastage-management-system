<?php
$conn=mysqli_connect("localhost","root","","food");

if(!$conn)
{
    die("Database Connection Failed");
}

if(isset($_POST['submit']))
{
    $name=$_POST['name'];
    $comment=$_POST['comment'];

    $query="INSERT INTO comments(name,comment)
            VALUES('$name','$comment')";

    mysqli_query($conn,$query);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Comments</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            height:100vh;
            background:linear-gradient(135deg,#ff512f,#dd2476,#24c6dc,#514a9d);
            background-size:400% 400%;
            animation:colorbg 10s infinite;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        @keyframes colorbg{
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

        .box{
            width:400px;
            background:rgba(255,255,255,0.2);
            padding:30px;
            border-radius:20px;
            backdrop-filter:blur(10px);
            box-shadow:0px 0px 20px rgba(0,0,0,0.3);
        }

        h2{
            text-align:center;
            color:white;
            margin-bottom:25px;
            font-size:35px;
        }

        input,textarea{
            width:100%;
            padding:12px;
            margin-bottom:20px;
            border:none;
            border-radius:10px;
            font-size:16px;
        }

        textarea{
            height:120px;
            resize:none;
        }

        input[type=submit]{
            background:#ff0080;
            color:white;
            font-size:18px;
            cursor:pointer;
            transition:0.3s;
        }

        input[type=submit]:hover{
            background:#00c9ff;
        }

        .success{
            text-align:center;
            color:white;
            margin-top:15px;
            font-size:18px;
        }

    </style>

</head>
<body>

<div class="box">

<h2>User Comments</h2>

<form method="post">

<input type="text" name="name" placeholder="Enter Your Name" required>

<textarea name="comment" placeholder="Enter Your Comment" required></textarea>

<input type="submit" name="submit" value="Submit Comment">

</form>

<?php

if(isset($_POST['submit']))
{
    echo "<p class='success'>Comment Submitted Successfully</p>";
}

?>

</div>

</body>
</html>