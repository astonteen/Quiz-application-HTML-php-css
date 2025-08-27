<?php
include 'config.php';

// Check if form is submitted for adding module
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_module"])) {
    // Validate and sanitize input data
    $moduleID = mysqli_real_escape_string($conn, $_POST['moduleID']);
    $moduleType = mysqli_real_escape_string($conn, $_POST['moduleType']);

    // Prepare insert query
    $insert_query = "INSERT INTO module (moduleID, modulesType) VALUES ('$moduleID', '$moduleType')";
    $insert_result = mysqli_query($conn, $insert_query);

    if ($insert_result) {
        echo "Module added successfully.";
    } else {
        echo "Error adding level: " . mysqli_error($conn);
    }
}

// Query to fetch all modules
$select_query = "SELECT * FROM module";
$result = mysqli_query($conn, $select_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Module Management</title>
    <link rel="stylesheet" href="css/database.css">
</head>
<body>
    <div class="header">
        <h1>Module Management</h1>
    </div>

    <div class="container">
        <div class="box">
            <h2>Add New Module</h2>
            <form method="post">
                <label for="moduleID">Module ID:</label><br><br>
                <input type="text" name="moduleID" required><br>
                <br>
                <label for="moduleType">Module Name:</label><br><br>
                <input type="text" name="moduleType" required><br>
                <br>
                <input type="submit" name="add_module" value="Add Module">
            </form>
        </div>

        <div class="list">
            <h2>Modules</h2>
            <?php
                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="list-box">';
                        echo '<h3>' . $row['modulesType'] . '</h3>';
                        echo '<p class="list-id">ID: ' . $row['moduleID'] . '</p>';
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
