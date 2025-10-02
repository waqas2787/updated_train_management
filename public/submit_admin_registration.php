<?php
include '../config/db.php'; // your DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $adminId = $_POST['adminId'];
    $name = $_POST['name'];
    $role = $_POST['role'];
    $contact = $_POST['contact'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash password

    // Simple query (secure with prepared statement)
    $stmt = $conn->prepare("INSERT INTO admin (admin_id, name, role, username, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $adminId, $name, $role, $username, $password);
    $stmt->execute();

    // Redirect or message
    header("Location: admin_login.php");
    exit;
}
?>
