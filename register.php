<?php
session_start();
require 'dbconn.php'; // DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['user-name'] ?? '');
    $fname = trim($_POST['user-fname'] ?? '');
    $password = trim($_POST['user-password'] ?? '');
    $email    = trim($_POST['user-email'] ?? '');
    $phone    = trim($_POST['user-phone'] ?? '');

    // Validation
    if (empty($username) || empty($password) || empty($email)) {
        echo "<script>alert('All fields are required!'); window.history.back();</script>";
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!'); window.history.back();</script>";
        exit;
    }

    // Check if email exists
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('Email already registered!'); window.history.back();</script>";
        exit;
    }
    $stmt->close();

    // Hash password (MD5)
    $hashedPassword = md5($password);

    // Insert user
    $stmt = $mysqli->prepare("INSERT INTO users (username, fname , password, email, phone) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $fname, $hashedPassword, $email, $phone);

    if ($stmt->execute()) {

        // ✅ Send registration email
     
        $to = $email;
        $subject = "Welcome to CrafsyAngel - Registration Successful";
        
        // Load the uploaded HTML email template
        $message = file_get_contents("registration_email.html");
        
        // Optionally, personalize it (e.g., insert user's name dynamically)
        $message = str_replace("CrafsyAngel", "CrafsyAngel, $fname", $message);
        
        // Headers
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: info@bhavik.kitret.com" . "\r\n";
        
        // Send email
        mail($to, $subject, $message, $headers);


        echo "<script>alert('Registration successful! Confirmation email sent.'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('Error: " . addslashes($mysqli->error) . "'); window.history.back();</script>";
    }

    $stmt->close();
    $mysqli->close();
}
?>
  