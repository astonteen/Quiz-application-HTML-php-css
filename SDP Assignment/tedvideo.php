<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/tedvideo.css">
    <title>TED Video</title>
    <script src="ted.js" defer></script>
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
                        <li><a href="ted.html">Ted Talk Video</a></li>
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

    
        <div class="container">
            <div class="filter_buttons">
                <button class="active" data-name="all">Show all</button>
                <button data-name="beginners">Beginners</button>
                <button data-name="intermediate">Intermediate</button>
                <button data-name="advanced">Advanced</button>
            </div>

            <div class="filterable_cards">
                <div class="card" data-name="beginners">
                    <video id="myVideo" controls poster="ted source/beginner1.webp">
                        <source src="ted source/beginner1.mp4" type="video/mp4">
                    </video>
                    <div class="card_body">
                        <h6 class="card_title">Beginners- Lesson 1</h6>
                        <p class="card_text">Learn English With Zootopia</p>
                    </div>
                </div>

                <div class="card" data-name="beginners">
                    <video id="myVideo" controls poster="ted source/beginner2.webp">
                        <source src="ted source/beginner2.mp4" type="video/mp4">
                    </video>
                    <div class="card_body">
                        <h6 class="card_title">Beginners- Lesson 2</h6>
                        <p class="card_text">Learn English With The Lion King</p>
                    </div>
                </div>

                <div class="card" data-name="beginners">
                    <video id="myVideo" controls poster="ted source/beginner3.webp">
                        <source src="ted source/beginner3.mp4" type="video/mp4">
                    </video>
                    <div class="card_body">
                        <h6 class="card_title">Beginners- Lesson 3</h6>
                        <p class="card_text">Learn English with Frozen</p>
                    </div>
                </div>
            </div>

            <div class="filterable_cards">
                <div class="card" data-name="intermediate">
                    <video id="myVideo" controls poster="ted source/intermediate1.webp">
                        <source src="ted source/intermediate1.mp4" type="video/mp4">
                    </video>
                    <div class="card_body">
                        <h6 class="card_title">Intermediate- Lesson 1</h6>
                        <p class="card_text">Learn English With Singers | Ariana Grande</p>
                    </div>
                </div>

                <div class="card" data-name="intermediate">
                    <video id="myVideo" controls poster="ted source/intermediate2.webp">
                        <source src="ted source/intermediate2.mp4" type="video/mp4">
                    </video>
                    <div class="card_body">
                        <h6 class="card_title">Intermediate- Lesson 2</h6>
                        <p class="card_text">Learn English With Singers | Billie Eilish</p>
                    </div>
                </div>

                <div class="card" data-name="intermediate">
                    <video id="myVideo" controls poster="ted source/intermediate3.webp">
                        <source src="ted source/intermediate3.mp4" type="video/mp4">
                    </video>
                    <div class="card_body">
                        <h6 class="card_title">Intermediate- Lesson 3</h6>
                        <p class="card_text">Learn English With Singers | Michael Jackson</p>
                    </div>
                </div>
            </div>

            <div class="filterable_cards">
                <div class="card" data-name="advanced">
                    <video id="myVideo" controls poster="ted source/advanced1.webp">
                        <source src="ted source/advanced1.mp4" type="video/mp4">
                    </video>
                    <div class="card_body">
                        <h6 class="card_title">Advanced- Lesson 1</h6>
                        <p class="card_text">Learn English With Movies | Beauty And The Beast & Emma Watson</p>
                    </div>
                </div>

                <div class="card" data-name="advanced">
                    <video id="myVideo" controls poster="ted source/advanced2.webp">
                        <source src="ted source/advanced2.mp4" type="video/mp4">
                    </video>
                    <div class="card_body">
                        <h6 class="card_title">Advanced- Lesson 2</h6>
                        <p class="card_text">Learn English With Movies | "Aladdin" with Will Smith</p>
                    </div>
                </div>

                <div class="card" data-name="advanced">
                    <video id="myVideo" controls poster="ted source/advanced3.webp">
                        <source src="ted source/advanced3.mp4" type="video/mp4">
                    </video>
                    <div class="card_body">
                        <h6 class="card_title">Advanced- Lesson 3</h6>
                        <p class="card_text">Learn English With Movies | Pirates Of The Caribbean</p>
                    </div>
                </div>
            </div>
        </div>
</body>
</html>