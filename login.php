<?php
session_start();

if (isset($_SESSION["user"])) {
    header('Location: index.php');
}



if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    require_once "database.php";

    $sql="SELECT*FROM users WHERE email='$email'";
    $results=mysqli_Query($connection,$sql);
    $user=mysqli_fetch_array($results,MYSQLI_ASSOC);

    if ($user) {
    if (password_verify($password, $user["password"])) {
        start_session();
        $_SESSION["user"]="logged in";
        header('Location: index.php');
        die();
    } else {
        echo "Wrong password";
    }
} else {
    echo "Email does not exist";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <?php include "style.php"; ?>
</head>
<body>
<?php include "header.php"; ?>

<div class="container">
    <div class="card">
        <h2>Login</h2>
        <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

        <form method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</div>

</body>
</html>

