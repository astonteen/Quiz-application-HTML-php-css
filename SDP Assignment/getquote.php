<?php
// Include the database connection file
include 'config.php';

// SQL query to get a random quote and author from the dailyquotes table
$sql = "SELECT quotes, authors FROM dailyquotes ORDER BY RAND() LIMIT 1";

// Execute the query
$result = $conn->query($sql);

// Check if the query was successful
if ($result->num_rows > 0) {
    // Fetch the row as an associative array
    $row = $result->fetch_assoc();
    
    // Return the quote and author as JSON
    echo json_encode($row);
} else {
    // If no rows are found, return an empty JSON object
    echo json_encode([]);
}

// Close the database connection
$conn->close();
?>
