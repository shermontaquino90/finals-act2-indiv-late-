<?php
// PHP Functions for Student Utility System

/**
 * Calculate average grade
 */
function calculateAverage($midterm, $final) {
    if (!is_numeric($midterm) || !is_numeric($final)) {
        return null;
    }
    return ($midterm + $final) / 2;
}

/**
 * Get equivalent grade based on grading system
 * Philippine Grading System:
 * 1.00 - 1.24 = 97-100
 * 1.25 - 1.49 = 94-96
 * 1.50 - 1.74 = 91-93
 * 1.75 - 1.99 = 88-90
 * 2.00 - 2.24 = 85-87
 * 2.25 - 2.49 = 82-84
 * 2.50 - 2.74 = 79-81
 * 2.75 - 2.99 = 76-78
 * 3.00 = 75
 * R = Below 75 (Failed)
 */
function getEquivalentGrade($average) {
    if ($average === null || !is_numeric($average)) {
        return null;
    }
    
    if ($average >= 97 && $average <= 100) {
        return 1.00;
    } elseif ($average >= 94 && $average < 97) {
        return 1.25;
    } elseif ($average >= 91 && $average < 94) {
        return 1.50;
    } elseif ($average >= 88 && $average < 91) {
        return 1.75;
    } elseif ($average >= 85 && $average < 88) {
        return 2.00;
    } elseif ($average >= 82 && $average < 85) {
        return 2.25;
    } elseif ($average >= 79 && $average < 82) {
        return 2.50;
    } elseif ($average >= 76 && $average < 79) {
        return 2.75;
    } elseif ($average == 75) {
        return 3.00;
    } else {
        return "R"; // R for Failed
    }
}

/**
 * Get remark based on equivalent grade
 */
function getRemark($equivalentGrade) {
    if ($equivalentGrade === null) {
        return "INC";
    }
    
    if ($equivalentGrade >= 1.00 && $equivalentGrade <= 3.00) {
        return "PASSED";
    } elseif ($equivalentGrade == "R") {
        return "FAILED";
    } else {
        return "INC";
    }
}

/**
 * Validate student input
 */
function validateInput($studentId, $name, $section, $subject, $midterm, $final) {
    $errors = [];
    
    if (empty($studentId)) {
        $errors[] = "Student ID is required";
    }
    
    if (empty($name)) {
        $errors[] = "Student Name is required";
    } elseif (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
        $errors[] = "Student Name should contain only letters and spaces";
    }
    
    if (empty($section)) {
        $errors[] = "Section is required";
    }
    
    if (empty($subject)) {
        $errors[] = "Subject is required";
    }
    
    if (empty($midterm)) {
        $errors[] = "Midterm Grade is required";
    } elseif (!is_numeric($midterm) || $midterm < 0 || $midterm > 100) {
        $errors[] = "Midterm Grade must be a number between 0 and 100";
    }
    
    if (empty($final)) {
        $errors[] = "Final Grade is required";
    } elseif (!is_numeric($final) || $final < 0 || $final > 100) {
        $errors[] = "Final Grade must be a number between 0 and 100";
    }
    
    return $errors;
}

// Initialize variables
$studentId = $name = $section = $subject = $midterm = $final = "";
$averageGrade = $equivalentGrade = $remark = null;
$errors = [];
$formSubmitted = false;

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $formSubmitted = true;
    
    $studentId = htmlspecialchars(trim($_POST["studentId"]));
    $name = htmlspecialchars(trim($_POST["name"]));
    $section = htmlspecialchars(trim($_POST["section"]));
    $subject = htmlspecialchars(trim($_POST["subject"]));
    $midterm = trim($_POST["midterm"]);
    $final = trim($_POST["final"]);
    
    // Validate inputs
    $errors = validateInput($studentId, $name, $section, $subject, $midterm, $final);
    
    // If no errors, calculate grades
    if (empty($errors)) {
        $averageGrade = calculateAverage($midterm, $final);
        $equivalentGrade = getEquivalentGrade($averageGrade);
        $remark = getRemark($equivalentGrade);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Utility System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Student Utility System</h1>
        <p class="subtitle">Input, Compute, and Display Student Information</p>
        
        <?php if ($formSubmitted): ?>
            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <h2>⚠️ Validation Errors</h2>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <hr>
            <?php else: ?>
                <div class="success-box">
                    <h2>✓ Grade Computation Successful</h2>
                    
                    <div class="result-section">
                        <h3>Student Information</h3>
                        <div class="info-grid">
                            <div class="info-item">
                                <span class="label">Student ID:</span>
                                <span class="value"><?php echo $studentId; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Name:</span>
                                <span class="value"><?php echo $name; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Section:</span>
                                <span class="value"><?php echo $section; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Subject:</span>
                                <span class="value"><?php echo $subject; ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="result-section">
                        <h3>Grade Information</h3>
                        <div class="info-grid">
                            <div class="info-item">
                                <span class="label">Midterm Grade:</span>
                                <span class="value"><?php echo number_format($midterm, 2); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Final Grade:</span>
                                <span class="value"><?php echo number_format($final, 2); ?></span>
                            </div>
                            <div class="info-item highlight">
                                <span class="label">Average Grade:</span>
                                <span class="value"><?php echo number_format($averageGrade, 2); ?></span>
                            </div>
                            <div class="info-item highlight">
                                <span class="label">Equivalent Grade:</span>
                                <span class="value"><?php echo number_format($equivalentGrade, 2); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="remark-box <?php echo strtolower($remark); ?>">
                        <span class="remark-label">Remark:</span>
                        <span class="remark-value"><?php echo $remark; ?></span>
                    </div>
                </div>
                <hr>
            <?php endif; ?>
        <?php endif; ?>
        
        <form method="post" action="">
            <h2>Enter Student Details</h2>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="studentId">Student ID: <span class="required">*</span></label>
                    <input type="text" id="studentId" name="studentId" value="<?php echo $studentId; ?>" placeholder="e.g., 2026-0107" required>
                </div>
                
                <div class="form-group">
                    <label for="name">Student Name: <span class="required">*</span></label>
                    <input type="text" id="name" name="name" value="<?php echo $name; ?>" placeholder="e.g., Juan Dela Cruz" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="section">Section: <span class="required">*</span></label>
                    <input type="text" id="section" name="section" value="<?php echo $section; ?>" placeholder="e.g., BSIT-2A" required>
                </div>
                
                <div class="form-group">
                    <label for="subject">Subject: <span class="required">*</span></label>
                    <input type="text" id="subject" name="subject" value="<?php echo $subject; ?>" placeholder="e.g., Web Development" required>
                </div>
            </div>
            
            <h2>Enter Grades</h2>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="midterm">Midterm Grade (0-100): <span class="required">*</span></label>
                    <input type="number" id="midterm" name="midterm" value="<?php echo $midterm; ?>" min="0" max="100" step="0.01" placeholder="e.g., 85.5" required>
                </div>
                
                <div class="form-group">
                    <label for="final">Final Grade (0-100): <span class="required">*</span></label>
                    <input type="number" id="final" name="final" value="<?php echo $final; ?>" min="0" max="100" step="0.01" placeholder="e.g., 90.0" required>
                </div>
            </div>
            
            <div class="form-group">
                <button type="submit" class="submit-btn">Calculate Grade</button>
            </div>
        </form>
        
        <div class="grading-scale">
            <h3>📊 Philippine Grading System Reference</h3>
            <table>
                <thead>
                    <tr>
                        <th>Grade Range</th>
                        <th>Equivalent</th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>97-100</td>
                        <td>1.00</td>
                        <td>PASSED</td>
                    </tr>
                    <tr>
                        <td>94-96</td>
                        <td>1.25</td>
                        <td>PASSED</td>
                    </tr>
                    <tr>
                        <td>91-93</td>
                        <td>1.50</td>
                        <td>PASSED</td>
                    </tr>
                    <tr>
                        <td>88-90</td>
                        <td>1.75</td>
                        <td>PASSED</td>
                    </tr>
                    <tr>
                        <td>85-87</td>
                        <td>2.00</td>
                        <td>PASSED</td>
                    </tr>
                    <tr>
                        <td>82-84</td>
                        <td>2.25</td>
                        <td>PASSED</td>
                    </tr>
                    <tr>
                        <td>79-81</td>
                        <td>2.50</td>
                        <td>PASSED</td>
                    </tr>
                    <tr>
                        <td>76-78</td>
                        <td>2.75</td>
                        <td>PASSED</td>
                    </tr>
                    <tr>
                        <td>75</td>
                        <td>3.00</td>
                        <td>PASSED</td>
                    </tr>
                    <tr class="failed">
                        <td>Below 75</td>
                        <td>R</td>
                        <td>FAILED</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
