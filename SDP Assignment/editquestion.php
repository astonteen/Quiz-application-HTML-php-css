<?php
include 'config.php';

// Fetching all questions to populate the select dropdown
$stmt = $conn->prepare("SELECT questionID, question FROM questions");
$stmt->execute();
$result = $stmt->get_result();
$questions = $result->fetch_all(MYSQLI_ASSOC);

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if a question is selected
    if (isset($_POST['questionID'])) {
        $questionID = intval($_POST['questionID']);

        // Fetch the existing data for the selected question
        $stmt = $conn->prepare("SELECT * FROM questions WHERE questionID = ?");
        $stmt->bind_param("i", $questionID);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $questionData = $result->fetch_assoc();
        } else {
            echo "Question not found.";
            exit();
        }
        $stmt->close();
    } else {
        echo "Please select a question to edit.";
        exit();
    }

    // Get the form data and sanitize inputs
    $moduleID = filter_input(INPUT_POST, 'module', FILTER_VALIDATE_INT);
    $levelID = filter_input(INPUT_POST, 'level', FILTER_VALIDATE_INT);
    $question = filter_input(INPUT_POST, 'question', FILTER_SANITIZE_STRING);
    $optionA = filter_input(INPUT_POST, 'optionA', FILTER_SANITIZE_STRING);
    $optionB = filter_input(INPUT_POST, 'optionB', FILTER_SANITIZE_STRING);
    $optionC = filter_input(INPUT_POST, 'optionC', FILTER_SANITIZE_STRING);
    $optionD = filter_input(INPUT_POST, 'optionD', FILTER_SANITIZE_STRING);
    $correctAnswer = filter_input(INPUT_POST, 'correctAnswer', FILTER_SANITIZE_STRING);

    // Validate inputs
    if ($moduleID && $levelID && $question && $optionA && $optionB && $optionC && $optionD && $correctAnswer) {
        // Prepare an SQL statement to prevent SQL injection
        $stmt = $conn->prepare("UPDATE questions SET moduleID = ?, levelID = ?, question = ?, optionA = ?, optionB = ?, optionC = ?, optionD = ?, correctAnswer = ? WHERE questionID = ?");
        $stmt->bind_param("iissssssi", $moduleID, $levelID, $question, $optionA, $optionB, $optionC, $optionD, $correctAnswer, $questionID);

        // Execute the statement
        if ($stmt->execute()) {
            echo "Question updated successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement and connection
        $stmt->close();
        $conn->close();
    } else {
        echo "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/modulemanagement.css">
    <title>Admin - Edit Question</title>
</head>
<body>
    <div class="container">
    <nav>
            <ul>
                <li><a href="admindashboard.html" class="logo">
                    <img src="image/logo1.png" alt="">
                    <span class="nav-item">Dashboard</span>
                </a></li>

                <li><a href="admindashboard.html">
                    <i class="fa fa-home"></i>
                    <span class="nav-item">Home</span>
                </a></li>

                <li class="noclick">
                    <span class="nav-item">Data Management</span>
                </li>

                <li><a href="studentlist.php">
                    <i class="fa fa-user"></i>
                    <span class="nav-item">Student Data</span>
                </a></li>

                <li><a href="studentresult.php">
                    <i class="fa fa-book"></i>
                    <span class="nav-item">Student Result</span>
                </a></li>
                
                <li><a href="social.html">
                    <i class="fa fa-comment"></i>
                    <span class="nav-item">Student Responds</span>
                </a></li>

                <li class="noclick">
                    <span class="nav-item">Modules Management</span>
                </li>

                <li><a href="addquestion.php">
                    <i class="fa fa-plus"></i>
                    <span class="nav-item">Add Question</span>
                </a></li>

                <li><a href="editquestion.php">
                    <i class="fa fa-pencil"></i>
                    <span class="nav-item">Edit Question</span>
                </a></li>

                <li><a href="addquotes.php">
                    <i class="fa fa-plus"></i>
                    <span class="nav-item">Add Quotes</span>
                </a></li>

                <li><a href="editquotes.php">
                    <i class="fa fa-pencil"></i>
                    <span class="nav-item">Edit Quotes</span>
                </a></li>

                <li><a href="signin.php" class="logout">
                    <i class= "fa fa-sign-out"></i>
                    <span class="nav-item">Log Out</span>
                </a></li>
            </ul>
        </nav>

        <div class="main">
            <h2>Edit Question</h2>

            <form action="editquestion.php" method="post">

                <label for="questionID">Select Question to Edit:
                <select id="questionID" name="questionID" required>
                    <option value="">Select Question</option>
                    <?php foreach ($questions as $q): ?>
                        <option value="<?php echo $q['questionID']; ?>"><?php echo $q['question']; ?></option>
                    <?php endforeach; ?>
                </select><br><br>

                <label for="module">&nbsp;&nbsp;Modules
                <select id="module" name="module" required>
                    <option value="">Select Modules</option>
                    <option value="1">Daily Quotes</option>
                    <option value="2">TED Talk Video</option>
                    <option value="3">Grammar Quiz</option>
                    <option value="4">Vocabulary Quiz</option>
                </select>
                 
                <label for="level">&nbsp;&nbsp;Level ID:
                <select id="level" name="level" required>
                    <option value="">Select Level</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                </select><br>
                </label>  
                </label> 
                </label>
                
 

                <label for="question">Question:</label><br>
                <input type="text" id="question" name="question" required><br>

                <label for="optionA">Option A:</label><br>
                <input type="text" id="optionA" name="optionA" required><br>

                <label for="optionB">Option B:</label><br>
                <input type="text" id="optionB" name="optionB" required><br>

                <label for="optionC">Option C:</label><br>
                <input type="text" id="optionC" name="optionC" required><br>

                <label for="optionD">Option D:</label><br>
                <input type="text" id="optionD" name="optionD" required><br>

                <label for="correctAnswer">Correct Answer:</label><br>
                <input type="text" id="correctAnswer" name="correctAnswer" required><br>

                <input type="submit" value="Edit">
            </form>
        </div>
    </div>
</body>
</html>
