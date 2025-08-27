<?php
include 'config.php';

// Check if form is submitted for adding level
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_level"])) {
    $levelID = mysqli_real_escape_string($conn, $_POST['levelID']);
    $levelType = mysqli_real_escape_string($conn, $_POST['levelType']);

    $insert_query = "INSERT INTO level (levelID, levelType) VALUES ('$levelID', '$levelType')";
    $insert_result = mysqli_query($conn, $insert_query);

    if ($insert_result) {
        echo "Level added successfully.";
    } else {
        echo "Error adding level: " . mysqli_error($conn);
    }
}

// Query to fetch all levels
$select_query = "SELECT * FROM level";
$result = mysqli_query($conn, $select_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Level Management</title>
    <link rel="stylesheet" href="css/database.css">
</head>
<body>
    <div class="header">
        <h1>Level Management</h1>
    </div>

    <div class="container">
        <div class="box">
            <h2>Add New Level</h2>
            <form method="post">
                <label for="levelID">Level ID:</label><br><br>
                <input type="text" name="levelID" required><br>
                <br>
                <label for="levelType">Level Type:</label><br><br>
                <input type="text" name="levelType" required><br>
                <br>
                <input type="submit" name="add_level" value="Add Level">
            </form>
        </div>

        <div class="list">
            <h2>Levels</h2>
            <?php
                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="list-box">';
                        echo '<h3>' . $row['levelType'] . '</h3>';
                        echo '<p class="list-id">ID: ' . $row['levelID'] . '</p>';
                        echo '</div>';
                    }
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            ?>   
        </div>
    </div>
</body>
</html>
