<?php
include 'config.php';

$sql = "SELECT id, username, email, logintime FROM student";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/datamanagement.css">
    <title>Student List</title>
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
                    <i class="fa fa-sign-out"></i>
                    <span class="nav-item">Log Out</span>
                </a></li>
            </ul>
        </nav>

        <div class="main-content">
            <h1>Student List</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Login Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["id"] . "</td>";
                            echo "<td>" . $row["username"] . "</td>";
                            echo "<td>" . $row["email"] . "</td>";
                            echo "<td>" . $row["logintime"] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No students found</td></tr>";
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
