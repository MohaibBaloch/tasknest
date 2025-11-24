<?php include('config.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>TaskNest - Signup</title>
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
  width: 400px;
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
  <h3 class="text-center mb-3">Create Account</h3>
  <form method="POST" action="">
    <div class="mb-3">
      <label>Full Name</label>
      <input type="text" class="form-control" name="fullname" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" class="form-control" name="email" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" class="form-control" name="password" required>
    </div>
    <div class="mb-3">
      <label>User Type</label>
      <select class="form-select" name="user_type" required>
        <option value="seeker">Service Seeker</option>
        <option value="provider">Service Provider</option>
      </select>
    </div>
    <button type="submit" name="signup" class="btn btn-custom w-100 text-white">Sign Up</button>
    <p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p>
  </form>
</div>

<?php
if (isset($_POST['signup'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password']; // plain as you requested
    $type = $_POST['user_type'];

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Email already exists!');</script>";
    } else {
        $sql = "INSERT INTO users (fullname, email, password, user_type) VALUES ('$fullname', '$email', '$password', '$type')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Signup successful! Please login now.');window.location='login.php';</script>";
        } else {
            echo "<script>alert('Error: ".$conn->error."');</script>";
        }
    }
}
?>
</body>
</html>
