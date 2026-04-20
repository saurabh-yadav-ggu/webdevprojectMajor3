<?php
session_start();

// If not logged in, send back to login
if (!isset($_SESSION['name'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Top navigation bar -->
<div class="topbar">
    <span>🎓 Student Portal</span>
    <a href="logout.php" class="logout-btn">Sign Out</a>
</div>

<div class="card profile-card">

    <!-- Avatar + Name -->
    <div class="avatar-area">
        <div class="avatar">
            <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
        </div>
        <h2><?php echo $_SESSION['name']; ?></h2>
        <p><?php echo $_SESSION['email']; ?></p>
    </div>

    <!-- Details -->
    <div class="details">
        <div class="detail-box">
            <span class="detail-label">CLASS</span>
            <span class="detail-value"><?php echo $_SESSION['class']; ?></span>
        </div>
        <div class="detail-box">
            <span class="detail-label">SEMESTER</span>
            <span class="detail-value"><?php echo $_SESSION['sem']; ?></span>
        </div>
        <div class="detail-box">
            <span class="detail-label">ROLL NUMBER</span>
            <span class="detail-value"><?php echo $_SESSION['roll']; ?></span>
        </div>
    </div>

</div>

</body>
</html>
