<?php
require_once 'config.php';

$error = ''; // Initialize error variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // Perform validation
    // Example: Check if passwords match
    if ($password !== $cpassword) {
        $error = "Passwords do not match!";
    } else {
        // Check if email already exists
        $query = "SELECT * FROM student WHERE email = '$email'";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0) {
            $error = "Email already exists!";
        } else {
            // Insert new user into the database
            $query = "INSERT INTO student (username, email, password) VALUES ('$username', '$email', '$password')";
            if (mysqli_query($conn, $query)) {
                header("Location: signin.php");
                exit;
            } else {
                $error = "Error: " . $query . "<br>" . mysqli_error($conn);
            }
        }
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
    <title>Registration</title>
</head>
<body>
    <div class="background-clip">
        <video autoplay loop muted plays-inline>
            <source src="image/signinsignup.mp4" type="video/mp4">
        </video>
    </div>

    <div class="Box" id="register">
        <img src="image/logo1.png" alt="icon" class="logo">
        <h2>Register Here!</h2>
        <?php if (!empty($error)): ?>
            <span class="error-msg"><?php echo $error; ?></span>
        <?php endif; ?>
        <form action="" name="form1" method="post">
            <p>Username</p>
            <input type="name" name="name" placeholder="Enter Your Name" required>
            <p>Email</p>
            <input type="email" name="email" placeholder="Enter Your Email" required>
            <p>Password</p>
            <input type="password" name="password" placeholder="Enter Your Password" required>
            <p>Confirm Password</p>
            <input type="password" name="cpassword" placeholder="Enter Again Your Password" required>
            <input type="submit" name="submit" value="Sign Up">
            <p class="link">Already a Member? <a href="signin.php">Login Now</a></p>
        </form>
    </div>
</body>
</html>
