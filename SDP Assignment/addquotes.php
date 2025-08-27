<?php
// Include the database connection file
include 'config.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the quote and author from the form
    $quote = $_POST['quote'];
    $author = $_POST['author'];

    // SQL query to insert the quote into the database
    $sql = "INSERT INTO dailyquotes (moduleID, quotes, authors) VALUES (?, ?, ?)";

    // Prepare the SQL statement
    $stmt = $conn->prepare($sql);

    // Bind parameters to the placeholders
    // Assuming moduleID is 1 for now, replace with actual moduleID
    $moduleID = 1; // Replace with actual moduleID
    $stmt->bind_param("iss", $moduleID, $quote, $author);

    // Execute the prepared statement
    if ($stmt->execute()) {
        echo "Quote added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/modulemanagement.css">
    <title>Daily Quotes</title>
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
            <h2>Add a Quote</h2>

            <form action="addquotes.php" method="post">
                <label for="quote">Quote:</label><br>
                <input type="text" id="quote" name="quote" required><br><br>
                <label for="author">Author:</label><br>
                <input type="text" id="author" name="author" required><br><br>
                <input type="submit" value="Add">
            </form>


        </div>
    </div>
</body>
</html>