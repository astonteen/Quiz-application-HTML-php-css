<?php
session_start();
require_once 'config.php';

$error = ''; // Initialize error variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if email and password match admin credentials
    if ($email === 'admin@gmail.com' && $password === 'admin123') {
        $_SESSION['email'] = $email;
        header("Location: admindashboard.html");
        exit;
    }

    // Check if email and password match regular user credentials
    $query = "SELECT * FROM student WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) == 1) {
        $_SESSION['email'] = $email;
        header("Location: home.php");
        exit;
    } else {
        $error = "Invalid email or password!";
    }

    mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/signinsignup.css">
    <title>Login</title>
</head>
<body>

    <div class="background-clip">
        <video autoplay loop muted plays-inline>
            <source src="image/signinsignup.mp4" type="video/mp4">
        </video>
    </div>
    
    <div class="Box">
        <img src="image/logo1.png" alt="icon" class="logo">
        <h2>Login Here</h2>
        <?php if (!empty($error)): ?>
            <span class="error-msg"><?php echo $error; ?></span>
        <?php endif; ?>

        <form action="" method="post">
            <p>Email</p>
            <input type="email" name="email" placeholder="Enter Your Email" required>
            <p>Password</p>
            <input type="password" name="password" placeholder="Enter Your Password" required>
            <a href="" id="fp">Forgot Password?</a>
            <input type="submit" name="submit" value="Sign In">
            <p class="link">Don't have an account? <a href="signup.php">Register Now</a></p>
        </form>
    </div>
</body>
</html>
