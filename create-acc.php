<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="create-acc.css">
</head>
<body>
    <form action="" method="POST" autocomplete="off">
        <div class="container">
            <h1>Registration</h1>
            <p>Fill up the form with correct values.</p>

            <label for="Name"><b>Name</b></label>
            <input type="text" name="name" required> 

            <label for="email"><b>Email</b></label>
            <input type="email" name="email" required>

            <label for="password"><b>Password</b></label>
            <input type="password" name="password" required>

            <label for="confirm_password"><b>Confirm Password</b></label>
            <input type="password" name="confirm_password" required>

            <input type="submit" value="Register" name="register">

        </div>
</body>
</html>

<?php
    include('db.php');

    if(isset($_POST['register'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if($password !== $confirm_password){
            echo "<script>alert('Passwords do not match!');</script>";
        } else {
            $query = "INSERT INTO form (name, email, password) VALUES ('$name', '$email', '$password')";
            $execute = mysqli_query($conn, $query);
            if($execute){
                echo "<script>alert('Registration successful!');</script>";
            } else {
                echo "<script>alert('Registration failed!');</script>";
            }
        }
    }
?>
