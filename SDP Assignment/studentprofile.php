<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: signin.php");
    exit();
}

$username = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/studentprofile.css">
    <title>Profile</title>
</head>
<body>
        <div class="background">

        <img src="image/images.jpeg" alt="">

        </div>
    <header>

        <div class="logo">
            <img src="image/logo.png" alt="" width="200px">
        </div>
        
        <input type="checkbox" id="menu-bar">
        <label for="menu-bar">Menu</label>
    
        <nav class="navbar">
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="#">Modules + </a>
                    <ul>
                        <li><a href="dailyquotes.html">Daily Quotes</a></li>
                        <li><a href="tedvideo.php">Ted Talk Video</a></li>
                        <li><a href="#">Grammar Quizzes + </a>
                            <ul>
                                <li><a href="grammar_beginner.php">Beginner</a></li>
                                <li><a href="grammar_intermediate.php">Intermediate</a></li>
                                <li><a href="grammar_advanced.php">Advanced</a></li>
                            </ul>
                        </li>
                        <li><a href="#">Vocabulary Quizzes + </a>
                            <ul>
                                <li><a href="vocabulary_beginner.php">Beginner</a></li>
                                <li><a href="vocabulary_intermediate.php">Intermediate</a></li>
                                <li><a href="vocabulary_advanced.php">Advanced</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="social.html">Social</a></li>
                <li><a href="aboutus.html">About Us</a></li>

                <li><a href="studentprofile.php">Profile</a></li>
            </ul>
        </nav>
    
    </header>

    <div class="card">
        <img src="image/studentprofile.jpg" class="userimg">
        <h1><div class="name"><span><?php echo htmlspecialchars($username); ?></span></div></h1>
        <p class="title">Student</p>
        <a href="signin.php"><button class="btn">Log Out</button></a>
    </div>
</body>
</html>