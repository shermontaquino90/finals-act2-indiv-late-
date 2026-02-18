<?php
// Initialize variables
$fullName = $email = $age = $gender = $course = $contactNumber = $address = "";
$errors = [];
$formSubmitted = false;

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $formSubmitted = true;
    
    // Full Name validation
    if (empty($_POST["fullName"])) {
        $errors[] = "Full Name is required";
    } else {
        $fullName = htmlspecialchars(trim($_POST["fullName"]));
        if (!preg_match("/^[a-zA-Z-' ]*$/", $fullName)) {
            $errors[] = "Only letters and white space allowed in Full Name";
        }
    }
    
    // Email validation
    if (empty($_POST["email"])) {
        $errors[] = "Email Address is required";
    } else {
        $email = htmlspecialchars(trim($_POST["email"]));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }
    }
    
    // Age validation
    if (empty($_POST["age"])) {
        $errors[] = "Age is required";
    } else {
        $age = htmlspecialchars(trim($_POST["age"]));
        if (!is_numeric($age) || $age <= 0) {
            $errors[] = "Age must be a positive number";
        }
    }
    
    // Gender validation
    if (empty($_POST["gender"])) {
        $errors[] = "Gender is required";
    } else {
        $gender = htmlspecialchars($_POST["gender"]);
    }
    
    // Course validation
    if (empty($_POST["course"])) {
        $errors[] = "Course is required";
    } else {
        $course = htmlspecialchars($_POST["course"]);
    }
    
    // Contact Number validation
    if (empty($_POST["contactNumber"])) {
        $errors[] = "Contact Number is required";
    } else {
        $contactNumber = htmlspecialchars(trim($_POST["contactNumber"]));
        if (!preg_match("/^[0-9]+$/", $contactNumber)) {
            $errors[] = "Contact Number must contain digits only";
        }
    }
    
    // Address validation
    if (empty($_POST["address"])) {
        $errors[] = "Address is required";
    } else {
        $address = htmlspecialchars(trim($_POST["address"]));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Form Activity 2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Student Registration Form</h1>
        
        <?php if ($formSubmitted): ?>
            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <h2>Validation Errors:</h2>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <hr>
            <?php else: ?>
                <div class="success-box">
                    <h2>Form Submitted Successfully!</h2>
                    <div class="submitted-data">
                        <p><strong>Full Name:</strong> <?php echo $fullName; ?></p>
                        <p><strong>Email Address:</strong> <?php echo $email; ?></p>
                        <p><strong>Age:</strong> <?php echo $age; ?></p>
                        <p><strong>Gender:</strong> <?php echo $gender; ?></p>
                        <p><strong>Course:</strong> <?php echo $course; ?></p>
                        <p><strong>Contact Number:</strong> <?php echo $contactNumber; ?></p>
                        <p><strong>Address:</strong> <?php echo $address; ?></p>
                    </div>
                </div>
                <hr>
            <?php endif; ?>
        <?php endif; ?>
        
        <form method="post" action="">
            <div class="form-group">
                <label for="fullName">Full Name: <span class="required">*</span></label>
                <input type="text" id="fullName" name="fullName" value="<?php echo $fullName; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address: <span class="required">*</span></label>
                <input type="email" id="email" name="email" value="<?php echo $email; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="age">Age: <span class="required">*</span></label>
                <input type="number" id="age" name="age" value="<?php echo $age; ?>" min="1" required>
            </div>
            
            <div class="form-group">
                <label>Gender: <span class="required">*</span></label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Male" <?php echo ($gender == "Male") ? "checked" : ""; ?> required>
                        Male
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Female" <?php echo ($gender == "Female") ? "checked" : ""; ?> required>
                        Female
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Other" <?php echo ($gender == "Other") ? "checked" : ""; ?> required>
                        Other
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label for="course">Course: <span class="required">*</span></label>
                <select id="course" name="course" required>
                    <option value="">-- Select Course --</option>
                    <option value="BSIT" <?php echo ($course == "BSIT") ? "selected" : ""; ?>>BSIT - Bachelor of Science in Information Technology</option>
                    <option value="BSCS" <?php echo ($course == "BSCS") ? "selected" : ""; ?>>BSCS - Bachelor of Science in Computer Science</option>
                    <option value="BSE" <?php echo ($course == "BSE") ? "selected" : ""; ?>>BSE - Bachelor of Science in Education</option>
                    <option value="BSBA" <?php echo ($course == "BSBA") ? "selected" : ""; ?>>BSBA - Bachelor of Science in Business Administration</option>
                    <option value="BSA" <?php echo ($course == "BSA") ? "selected" : ""; ?>>BSA - Bachelor of Science in Accountancy</option>
                    <option value="BSHRM" <?php echo ($course == "BSHRM") ? "selected" : ""; ?>>BSHRM - Bachelor of Science in Hotel and Restaurant Management</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="contactNumber">Contact Number: <span class="required">*</span></label>
                <input type="text" id="contactNumber" name="contactNumber" value="<?php echo $contactNumber; ?>" placeholder="e.g., 09123456789" required>
            </div>
            
            <div class="form-group">
                <label for="address">Address: <span class="required">*</span></label>
                <textarea id="address" name="address" rows="4" required><?php echo $address; ?></textarea>
            </div>
            
            <div class="form-group">
                <button type="submit" class="submit-btn">Submit</button>
            </div>
        </form>
    </div>
</body>
</html>
