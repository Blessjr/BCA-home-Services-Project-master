<?php
// reset_password.php

// 1. Connect to your database
$servername = "localhost";
$dbusername = "root";        // your DB username
$dbpassword = "";            // your DB password
$dbname = "hs";              // your database name

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST["username"]);
    $newPassword = trim($_POST["new_password"]);
    $confirmPassword = trim($_POST["confirm_password"]);

    if (empty($user) || empty($newPassword) || empty($confirmPassword)) {
        echo "<p style='color:red'>All fields are required.</p>";
    } elseif ($newPassword !== $confirmPassword) {
        echo "<p style='color:red'>Passwords do not match!</p>";
    } else {
        // Check if user exists
        $check = $conn->prepare("SELECT * FROM login WHERE username = ?");
        $check->bind_param("s", $user);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            // Hash new password
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

            // Update password
            $sql = $conn->prepare("UPDATE login SET password = ? WHERE username = ?");
            $sql->bind_param("ss", $hashedPassword, $user);

            if ($sql->execute()) {
                echo "<p style='color:green'>Password updated successfully for <strong>$user</strong>!</p>";
            } else {
                echo "<p style='color:red'>Error updating password: " . $conn->error . "</p>";
            }

            $sql->close();
        } else {
            echo "<p style='color:red'>User <strong>$user</strong> not found.</p>";
        }

        $check->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
    <h2>Reset User Password</h2>
    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>New Password:</label><br>
        <input type="password" name="new_password" required><br><br>

        <label>Confirm New Password:</label><br>
        <input type="password" name="confirm_password" required><br><br>

        <button type="submit">Reset Password</button>
    </form>
</body>
</html>
