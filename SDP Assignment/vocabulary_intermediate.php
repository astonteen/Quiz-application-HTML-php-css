<?php
include 'config.php';

// Fetch all questions with correct answers from the database
$stmt = $conn->prepare("SELECT questionID, question, optionA, optionB, optionC, optionD, correctAnswer FROM questions WHERE moduleID = ? AND levelID = ?");
$moduleID = 4;
$levelID = 2;
$stmt->bind_param("ii", $moduleID, $levelID);
$stmt->execute();
$stmt->bind_result($questionID, $question, $optionA, $optionB, $optionC, $optionD, $correctAnswer);

$questions = [];
while ($stmt->fetch()) {
    $questions[] = [
        'questionID' => $questionID,
        'question' => $question,
        'options' => [$optionA, $optionB, $optionC, $optionD],
        'correctAnswer' => $correctAnswer
    ];
}

$stmt->close();

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Initialize variables to track correct answers
    $totalQuestions = count($questions);
    $correctCount = 0;

    // Iterate through submitted answers and compare with correct answers
    foreach ($_POST['answers'] as $index => $submittedAnswer) {
        $selectedAnswer = $submittedAnswer['answer']; // Access selected answer
        $correctAnswer = $questions[$index]['correctAnswer'];
        if ($selectedAnswer === $correctAnswer) {
            $correctCount++;
        }
    }

    // Display result
    echo "<div class='result_text'>You answered $correctCount out of $totalQuestions questions correctly.</div>";

    // Display correct answers for each question
    echo "<div class='result_text1'>Correct Answers:</div>";
    foreach ($questions as $index => $question) {
        if ($questions[$index]['correctAnswer'] === $_POST['answers'][$index]['answer']) {
            echo "<p class='correct_answer'>Question " . ($index + 1) . ": " . $question['correctAnswer'] . "</p>";
        } else {
            echo "<p class='incorrect_answer'>Question " . ($index + 1) . ": " . $question['correctAnswer'] . "</p>";
        }
    }

    session_start();

    // Check if the student email is set in the session
    if (!isset($_SESSION['email'])) {
        // Handle the case when the email is not set (redirect or display an error message)
        echo "Error: Student email not found in session.";
        exit(); // Stop further execution
    }
    
    // Get the student email from the session
    $username = $_SESSION['email'];
    
    // Insert attempt data into the database
    foreach ($_POST['answers'] as $index => $submittedAnswer) {
        $selectedAnswer = $submittedAnswer['answer'];
        $correctAnswer = $questions[$index]['correctAnswer'];
        $isCorrect = ($selectedAnswer === $correctAnswer) ? 1 : 0; // Convert to 1 for true, 0 for false
    
        // Insert attempt data into the database
        $stmt = $conn->prepare("INSERT INTO results (email, moduleID, levelID, questionID, selected_answer, is_correct) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siiisi", $username, $moduleID, $levelID, $questions[$index]['questionID'], $selectedAnswer, $isCorrect);
    
        // Execute the statement
        if ($stmt->execute()) {
            // Successful insertion
            echo "";
        } else {
            // Error handling if insertion fails
            echo "Error: " . $stmt->error;
        }
    
        // Close the statement
        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/quizz.css">
    <title>Vocabulary for Intermediate</title>
</head>
<body>
    <div class="background">
        <img src="image/beginner.jpg" alt="">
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

    <div class="start_btn"><button>Hi, I'm Mrs.Vocabulary. <br><br>Are You Ready with <span>Intermediate</span> level?<br><br>Start Quiz!</button></div>

    <div class="info_box">
        <div class="info_title">
            <span>Some Rules of this Quiz</span>
        </div>
        <div class="info_list">
        <div class="info">1. Read the question properly.</div>
            <div class="info">2. Answer all questions.</div>
            <div class="info">3. Review your answers carefully before submitting.</div>
            <div class="info">4. You can't exit from Quiz while you're playing.</div>
            <div class="info">5. You'll get marks on the basis of your correct answer.</div>
        </div>

        <div class="buttons">
            <a href="#"><button class="quit">Exit Quiz</button></a>
            <a href="#"><button class="restart">Continue</button></a>
            <a href="grammar_beginner.php"><button class="retry">Retry Quiz</button></a>
        </div>
    </div>

    <div class="quiz_box">
        <header>
            <div class="title">Go!</div>
        </header>

        <section>
            <form id="quizForm" action="" method="POST">
                <?php foreach ($questions as $index => $question): ?>
                <div class="que_text">
                    <span><?php echo ($index + 1) . ". " . $question['question']; ?></span>
                </div>
                <div class="option_list">
                    <?php foreach ($question['options'] as $key => $option): ?>
                    <div class="option">
                        <input type="radio" name="answers[<?php echo $index; ?>][answer]" value="<?php echo $option; ?>" id="question_<?php echo $index; ?>_option_<?php echo $key; ?>">
                        <label for="question_<?php echo $index; ?>_option_<?php echo $key; ?>"><?php echo $option; ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
                <input type="submit" value="Submit Quiz">
            </form>
        </section>

        <footer>
            <div class="total_que">
                <span><?php echo count($questions); ?> Questions</span>
            </div>
        </footer>
    </div>

    <script>
        document.getElementById('quizForm').onsubmit = function() {
            let unanswered = false;
            const questions = document.querySelectorAll('.que_text');

            questions.forEach((question, index) => {
                const options = document.getElementsByName(`answers[${index}][answer]`);
                let answered = false;
                
                options.forEach(option => {
                    if (option.checked) {
                        answered = true;
                    }
                });

                if (!answered) {
                    unanswered = true;
                }
            });

            if (unanswered) {
                alert('Please answer all the questions before submitting the quiz.');
                return false;
            }

            return true;
        }
    </script>

    <script src="question.js"></script>
</body>
</html>
