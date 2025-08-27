<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/homepage.css">
    <script type="module" src="https://unpkg.com/@splinetool/viewer@1.4.0/build/spline-viewer.js"></script>
    <title>Home</title>
</head>
<body>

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

    <div class="spline-container">
        <spline-viewer url="https://prod.spline.design/U36tUoFLU9Jsr89r/scene.splinecode"></spline-viewer>
    </div>

    <div class="content">
        <h1>QUESTHUB<br> MORE FUN.</h1>
        <p>Are you ready to level up your English skills? <br>Join QuestHub and start your adventure now!</p>
        <a href=""><button class="btn">Follow US</button></a>
    </div>

</body>
</html>