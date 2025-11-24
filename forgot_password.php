<?php include('config.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password - TaskNest</title>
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
  <h3 class="text-center mb-3">Reset Password</h3>
  <form method="POST" action="">
    <div class="mb-3">
      <label>Email Address</label>
      <input type="email" class="form-control" name="email" required>
    </div>
    <div class="mb-3">
      <label>New Password</label>
      <input type="password" class="form-control" name="newpass" required>
    </div>
    <button type="submit" name="reset" class="btn btn-custom w-100 text-white">Reset Password</button>
  </form>
</div>

<?php
if (isset($_POST['reset'])) {
    $email = $_POST['email'];
    $newpass = $_POST['newpass'];

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE users SET password='$newpass' WHERE email='$email'");
        echo "<script>alert('Password updated successfully!');window.location='login.php';</script>";
    } else {
        echo "<script>alert('Email not found!');</script>";
    }
}
?>
</body>
</html>
