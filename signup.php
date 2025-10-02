<?php
// Database connection settings
$host = "localhost";        // Change if using remote hosting
$dbname = "contact_form_db";
$username = "root";         // Default XAMPP username
$password = "";             // Default XAMPP password is empty

// Create database connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get and sanitize form inputs
    $email = trim($_POST["email"]);
    $user = trim($_POST["username"]);
    $pass = $_POST["password"];
    $confirm_pass = $_POST["confirm_password"];

    // Check for empty fields (should be covered by HTML required as well)
    if (empty($email) || empty($user) || empty($pass) || empty($confirm_pass)) {
        echo "All fields are required.";
        exit;
    }

    // Check if passwords match
    if ($pass !== $confirm_pass) {
        echo "Passwords do not match.";
        exit;
    }

    // Hash the password
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO users (email, username, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $user, $hashed_pass);

    // Execute and check result
    if ($stmt->execute()) {
        echo "Registration successful!";
    } else {
        // Handle duplicate entry error
        if ($conn->errno === 1062) {
            echo "Email or username already exists.";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
