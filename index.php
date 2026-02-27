<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="#" method="POST" autocomplete="off">
        <h1>Login</h1>
        <input type="text" name="username" id="username" placeholder="Username">
        <input type="text" name="password" id="" placeholder="Password">
        <a href="" class="forget-btn" onclick="forgetPassword()">forget passord ?</a>
        <a href="create-acc.php" class="create-account-btn">create account ?</a>
        <input type="submit" value="Login" name="login" class="login-btn">
    </form>
    <script>
        function forgetPassword(){
            alert("To Password Yad Karlo Bhai..");
        }
    </script>
</body>
</html>

<?php
    include("db.php");

    if(isset($_POST['login'])){
        $username = $_POST['username'];
        $pwd = $_POST['password'];

        $query = "SELECT * FROM form WHERE email = '$username' && password = '$pwd' ";
        $data = mysqli_query($conn, $query);

        $total = mysqli_num_rows($data);
        
        if($total == 1){
            header('location:afterlogin.php');
        }
        else{
            echo "login failed";
        }
    }
?>