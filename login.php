<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql    = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_array($result);

        // Save user info in session
        $_SESSION['name']  = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['class'] = $user['class'];
        $_SESSION['sem']   = $user['semester'];
        $_SESSION['roll']  = $user['roll_number'];

        header("Location: profile.php");
    } else {
        echo "<script>alert('Wrong email or password!'); window.history.back();</script>";
    }
}
?>
