<?php
session_start();
$title = "Welcome";
$user = $_SESSION['user_name'] ?? 'Guest';
include 'includes/header.php';
?>

<div class="container text-center mt-5">
    <h1 class="text-success">Welcome, <?php echo htmlspecialchars($user); ?>!</h1>
</div>

<?php include 'includes/footer.php'; ?>
