<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <?php include "style.php"; ?>
</head>
<body>
<?php include "header.php"; ?>

<div class="container">
    <div class="card">
        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
            <h1>Welcome to the Application, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h1>
        <?php else: ?>
            <h1>Welcome to the Application</h1>
            <p>Please <a href="login.php">login</a> or <a href="register.php">register</a>.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
