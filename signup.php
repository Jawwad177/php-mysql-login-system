<?php
session_start();
include("db/dp.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $first_name   = trim($_POST['first_name']);
    $last_name    = trim($_POST['last_name']);
    $user_name    = trim($_POST['user_name']);
    $email        = trim($_POST['email']);
    $password     = $_POST['password'];
    $address      = trim($_POST['address']);
    $city         = trim($_POST['city']);
    $province     = trim($_POST['province']);
    $postalcode   = trim($_POST['postalcode']);

   
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    
    $stmt = $conn->prepare("INSERT INTO client_info (first_name, last_name, user_name, email, password, address, city, province, postalcode) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $first_name, $last_name, $user_name, $email, $hashed_password, $address, $city, $province, $postalcode);

    if ($stmt->execute()) {
        $_SESSION['user_name'] = $user_name;
        header("Location: welcome.php"); 
        exit();
    } else {
        echo "<div class='alert alert-danger text-center'>Signup failed: " . $conn->error . "</div>";
    }

    $stmt->close();
    $conn->close();
}
?>
