<?php
// create_admin.php - run ONCE to insert an admin user, then delete this file.

require_once "db.php";

$username = "admin";          // change if you like
$password = "Admin@123";      // plain password you will use to log in

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (username, password_hash, role)
        VALUES (?, ?, 'superadmin')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $hash);

if ($stmt->execute()) {
    echo "Admin user created successfully.<br>";
    echo "Username: <strong>$username</strong><br>";
    echo "Password: <strong>$password</strong><br>";
    echo "Now DELETE this file (create_admin.php) for security.";
} else {
    echo "Error inserting admin: " . htmlspecialchars($conn->error);
}

$stmt->close();
$conn->close();
?>
