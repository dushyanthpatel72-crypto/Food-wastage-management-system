<?php

if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password=$_POST['password'];

    if($username=="agent" && $password=="agent123")
    {
        echo "<script>alert('🌟 Agent Login Successful 🌟');</script>";
    }
    else
    {
        echo "<script>alert('❌ Invalid Login ❌');</script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Colorful Agent Login</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
    background:linear-gradient(-45deg,#ff0080,#7928ca,#2afadf,#00c9ff,#f7971e);
    background-size:500% 500%;
    animation:gradientBG 12s ease infinite;
}

@keyframes gradientBG{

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

.login-box{

    width:380px;
    padding:40px;
    border-radius:25px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(15px);
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
    text-align:center;

}

h2{

    color:white;
    font-size:38px;
    margin-bottom:30px;
    text-shadow:2px 2px 8px black;

}

input{

    width:100%;
    padding:15px;
    margin-bottom:20px;
    border:none;
    border-radius:12px;
    outline:none;
    font-size:16px;
    background:rgba(255,255,255,0.8);

}

button{

    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:linear-gradient(to right,#ff512f,#dd2476);
    color:white;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
    transition:0.4s;

}

button:hover{

    transform:scale(1.05);
    background:linear-gradient(to right,#00c9ff,#92fe9d);

}

.footer{

    margin-top:20px;
    color:white;
    font-size:14px;

}

</style>

</head>

<body>

<div class="login-box">

<h2>🚚 Agent Login</h2>

<form method="POST">

<input type="text" name="username" placeholder="👤 Enter Username" required>

<input type="password" name="password" placeholder="🔒 Enter Password" required>

<button type="submit" name="login">✨ Login ✨</button>

</form>

<div class="footer">
Food Wastage Management System
</div>

</div>

</body>
</html>