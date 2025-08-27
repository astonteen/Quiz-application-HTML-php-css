<?php
include 'config.php';

// Fetching all quotes to populate the select dropdown
$stmt = $conn->prepare("SELECT quoteID, quotes FROM dailyquotes");
$stmt->execute();
$result = $stmt->get_result();
$quotes = $result->fetch_all(MYSQLI_ASSOC);

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if a quote is selected
    if (isset($_POST['quoteID'])) {
        $quoteID = intval($_POST['quoteID']);

        // Fetch the existing data for the selected quote
        $stmt = $conn->prepare("SELECT * FROM dailyquotes WHERE quoteID = ?");
        $stmt->bind_param("i", $quoteID);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $quoteData = $result->fetch_assoc();
        } else {
            echo "Quote not found.";
            exit();
        }
        $stmt->close();
    } else {
        echo "Please select a quote to edit.";
        exit();
    }

    // Get the form data and sanitize inputs
    $moduleID = filter_input(INPUT_POST, 'moduleID', FILTER_VALIDATE_INT);
    $quoteContent = filter_input(INPUT_POST, 'quoteContent', FILTER_SANITIZE_STRING);
    $author = filter_input(INPUT_POST, 'author', FILTER_SANITIZE_STRING);

    // Validate inputs
    if ($moduleID && $quoteContent && $author) {
        // Prepare an SQL statement to prevent SQL injection
        $stmt = $conn->prepare("UPDATE dailyquotes SET moduleID = ?, quotes = ?, authors = ? WHERE quoteID = ?");
        $stmt->bind_param("issi", $moduleID, $quoteContent, $author, $quoteID);

        // Execute the statement
        if ($stmt->execute()) {
            echo "Quote updated successfully!";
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
    <title>Edit Quotes</title>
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
            <h2>Edit Quote</h2>

            <form action="editquotes.php" method="post">
            <label for="quoteID">Select Quote to Edit:</label><br>
            <select id="quoteID" name="quoteID" required>
                <option value="">Select Quote</option>
                <?php foreach ($quotes as $quote): ?>
                    <option value="<?php echo $quote['quoteID']; ?>"><?php echo $quote['quotes']; ?></option>
                <?php endforeach; ?>
            </select><br>

            <label for="module">Module ID:</label><br>
            <select id="module" name="moduleID" required>
            <option value="">Select Modules</option>
                    <option value="1">Daily Quotes</option>
                    <option value="2">TED Talk Video</option>
                    <option value="3">Grammar Quiz</option>
            </select><br>

            <label for="quoteContent">Quote:</label><br>
            <input type="text" id="quoteContent" name="quoteContent" required><br>

            <label for="author">Author:</label><br>
            <input type="text" id="author" name="author" required><br>

            <input type="submit" value="Edit">
        </form>


        </div>
    </div>
</body>
</html>