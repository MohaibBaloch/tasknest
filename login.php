<?php include('config.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>TaskNest - Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background: linear-gradient(135deg, #1abc9c, #16a085);
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}
.card {
  width: 380px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
.btn-custom {
  background: #1abc9c;
  border: none;
}
.btn-custom:hover {
  background: #16a085;
}
</style>
</head>
<body>

<div class="card p-4">
  <h3 class="text-center mb-3">Welcome to TaskNest</h3>
  <form method="POST" action="">
    <div class="mb-3">
      <label>Email</label>
      <input type="email" class="form-control" name="email" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" class="form-control" name="password" required>
    </div>
    <button type="submit" name="login" class="btn btn-custom w-100 text-white">Login</button>
    <p class="text-center mt-3">
      <a href="forgot_password.php">Forgot Password?</a><br>
      Don’t have an account? <a href="signup.php">Sign Up</a>
    </p>
  </form>
</div>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = $user['user_type'];

        if ($user['user_type'] == 'seeker') {
            header("Location: seeker/seeker_dashboard.php");
        } else {
            header("Location: provider/provider_dashboard.php");
        }
        exit();
    } else {
        echo "<script>alert('Invalid email or password');</script>";
    }
}
?>
</body>
</html>
