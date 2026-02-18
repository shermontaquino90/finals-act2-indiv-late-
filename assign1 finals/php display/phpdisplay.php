<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Introduction Assignment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Task 1: Display Text Using PHP -->
        <?php
            echo "<h1>PHP Introduction Assignment</h1>";
            echo "<p>This page is generated using PHP.</p>";
        ?>

        <hr>

        <!-- Task 2: PHP Variables -->
        <?php
            // Define PHP variables
            $student_id = "2023-330047";
            $studentName = "Shermont Dale U. Aquino";
            $course = "BSIT-MI";
            $yearLevel = "3rd Year";

            // Display student information
            echo "<div class='student-info'>";
            echo "<h2>Student Information</h2>";
            echo "<p><strong>Id:</strong> " . $student_id . "</p>";
            echo "<p><strong>Name:</strong> " . $studentName . "</p>";
            echo "<p><strong>Course:</strong> " . $course . "</p>";
            echo "<p><strong>Year Level:</strong> " . $yearLevel . "</p>";
            echo "</div>";
        ?>

        <hr>

        <!-- Task 3: Dynamic Greeting -->
        <?php
            echo "<div class='greeting'>";
            echo "<h2>Welcome, " . $studentName . "!</h2>";
            echo "</div>";
        ?>
    </div>
</body>
</html>
