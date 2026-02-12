<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Algoma University</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">


<nav class="navbar navbar-expand-lg navbar-dark bg-secondary px-3">
  <a class="navbar-brand" href="#">Algoma University</a>
  <div class="collapse navbar-collapse">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      <li class="nav-item"><a class="nav-link text-info" href="index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link text-info" href="labsolutions.php">Lab Solutions</a></li>
    </ul>
    <div class="d-flex">
      <a href="signupform.php" class="btn btn-info btn-sm me-2">Sign Up</a>
      <a href="loginform.php" class="btn btn-info btn-sm me-2">Login</a>
      <a href="logout.php" class="btn btn-info btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
    <h3 class="text-center mb-4">Login</h3>

    <form action="login.php" method="post">
      <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
      <button type="submit" name="submit" class="btn btn-success w-100">Login</button>
    </form>

  </div>
</div>

</body>
</html>
<?php include 'includes/footer.php'; ?>