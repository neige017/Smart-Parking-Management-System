<?php
include "config.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        echo "Login successful. <a href='dashboard.html'>Go to Dashboard</a>";
    } else {
        echo "Wrong password";
    }
} else {
    echo "User not found";
}
?>