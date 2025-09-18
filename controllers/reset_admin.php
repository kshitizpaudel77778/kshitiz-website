<?php
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

$newPassword = 'admin123';
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password = ? WHERE username = 'admin'";
$stmt = $conn->prepare($sql);
$stmt->execute([$hashedPassword]);

echo "Admin password has been reset to: admin123";
echo "<br><a href='admin/'>Go to Admin Login</a>";
?>