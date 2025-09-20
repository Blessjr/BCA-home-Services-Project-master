<?php
// Include the database connection
include("db/dbconnect.php"); // Ensure this path is correct

// Function to update the password
function changePassword($conn, $username, $newPassword) {
    // Hash the new password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Update the password in the login table using username
    $query = "UPDATE login SET password = ? WHERE username = ?";
    $stmt = $conn->prepare($query); // Use $conn instead of $database

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $hashedPassword, $username); // Change "si" to "ss"

    if ($stmt->execute()) {
        echo "Password successfully updated.";
    } else {
        echo "Error updating password: " . $conn->error;
    }

    $stmt->close();
}

// Check if username and new password are provided
if (isset($_POST['username']) && isset($_POST['new_password'])) {
    $username = $_POST['username']; // Get the username
    $newPassword = $_POST['new_password'];

    // Call the change password function
    changePassword($conn, $username, $newPassword); // Pass $conn to the function
} else {
    echo "Please provide a username and a new password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Password</title>
</head>
<body>
    <form action="updatepass.php" method="post">
        <label for="username">Username:</label>
        <input type="text" name="username" required><br>

        <label for="new_password">New Password:</label>
        <input type="password" name="new_password" required><br>

        <input type="submit" value="Change Password">
    </form>
</body>
</html>