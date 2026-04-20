<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['full_name'];
    $class    = $_POST['class'];
    $semester = $_POST['semester'];
    $roll     = $_POST['roll_number'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Email already registered!'); window.location='register.html';</script>";
        exit();
    }

    // Save to database
    $sql = "INSERT INTO users (full_name, class, semester, roll_number, email, password)
            VALUES ('$name', '$class', '$semester', '$roll', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration successful! Please login.'); window.location='login.html';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
}
?>
