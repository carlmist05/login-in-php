<?php
session_start();

if (isset($_POST['register'])) {
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $repeat_password = $_POST['repeat_password'];
    $hashpassword=password_hash($password,PASSWORD_DEFAULT);

    $errors=array();

    if (empty($fullname)OR empty($password)OR empty($email)OR empty($repeat_password)) {
        array_push($errors,"All field are required");
    }

    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) {
        array_push($errors,"Email not valid");
    }

    if (strlen($password)<8) {
        array_push($errors,"Password must not be more than 8 characters");
    }
    
    if ($password!==$repeat_password) {
        array_push($errors,"Password do not match");
    }

    require_once "database.php";

    $sql="SELECT * FROM users WHERE email='$email'";
    $results=mysqli_Query($connection,$sql);
    $rows=mysqli_num_rows($results);
    if ($rows) {
        array_push($errors,"Email exists");
    }

    if (count($errors)>0) {
            foreach ($errors as $error) {
                echo "<p class=''>$error</p>";
            }
        }

    $sql="INSERT INTO users (name,email,password)VALUES (?,?,?)";
    $stmt=mysqli_stmt_init($connection);
    $stmtprepare=mysqli_stmt_prepare($stmt,$sql);
    
    if ($stmtprepare) {
        mysqli_stmt_bind_param($stmt,"sss",$username,$email,$password);
        mysqli_stmt_execute($stmt);
        header('Location: index.php');
        die();
    }else{
        die("Somethng went wrong!");
    }
        
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <?php include "style.php"; ?> 
</head>
<body>
<?php include "header.php"; ?>

<div class="container">
    <div class="card">
        <h2>Register</h2>
       
        <form method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="repeat_password" placeholder="Repeat Password" required>
            <button type="submit" name="register">Register</button>
        </form>
    </div>
</div>

</body>
</html>

