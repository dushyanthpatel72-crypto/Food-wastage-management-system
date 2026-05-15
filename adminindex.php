<?php

if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password=$_POST['password'];

    if($username=="shivaraj" && $password=="shivaraj1234")
    {
        echo "<script>alert('Admin Login Successful');</script>";
    }
    else
    {
        echo "<script>alert('Invalid Login');</script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<style>

body{
    margin:0;
    padding:0;
    font-family:Arial;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#ff512f,#dd2476,#24c6dc,#514a9d);
    background-size:400% 400%;
    animation:bg 10s infinite;
}

@keyframes bg{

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
    width:350px;
    padding:40px;
    border-radius:20px;
    background:rgba(255,255,255,0.2);
    backdrop-filter:blur(10px);
    box-shadow:0px 0px 20px rgba(0,0,0,0.3);
}

h2{
    text-align:center;
    color:white;
    margin-bottom:30px;
    font-size:35px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:20px;
    border:none;
    border-radius:10px;
    font-size:16px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#ff0080;
    color:white;
    font-size:18px;
    cursor:pointer;
}

button:hover{
    background:#00c9ff;
}

</style>

</head>

<body>

<div class="box">

<h2>Admin Login</h2>

<form method="POST">

<input type="text" name="username" placeholder="Enter Username">

<input type="password" name="password" placeholder="Enter Password">

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>