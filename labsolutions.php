<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: loginform.php");
    exit();
}

include 'includes/header.php';
?>

<div class="container mt-5">
    <h2>Lab Solutions</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! Below are your lab solutions.</p>

    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title"></h5>
            <p class="card-text">
               
            </p>
        </div>
    </div>

    <div class="mt-4">
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
