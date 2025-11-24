<?php 
session_start();
include('config.php'); 


// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";
$msg_type = "";

// 2. Handle Form Submission (RESTRICTED)
if (isset($_POST['update'])) {
    // ONLY capture allowed fields
    $fullname = $_POST['fullname'];
    $contact_number = $_POST['contact_number'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    
    // -- Image Handling (Profile Pic ONLY) --
    function handleUpload($fileInputName, $currentFileName) {
        if (!empty($_FILES[$fileInputName]['name'])) {
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $fileExt = pathinfo($_FILES[$fileInputName]['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg', 'jpeg', 'png'];
            
            if(in_array(strtolower($fileExt), $allowed)) {
                $newPic = "profile_" . uniqid() . "." . $fileExt;
                $targetFile = $uploadDir . $newPic;
                if(move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $targetFile)) {
                    return $newPic;
                }
            }
        }
        return $currentFileName;
    }

    // Fetch current data needed for image logic
    $currentQ = $conn->query("SELECT profile_pic FROM users WHERE id='$user_id'");
    $curr = $currentQ->fetch_assoc();
    
    $profile_pic = handleUpload('profile_pic', $curr['profile_pic']);

    // -- Secure Update Query --
    // Note: Email, CNIC, User_Type are purposefully EXCLUDED from the update
    if (!empty($password)) {
        // Update with password
        $stmt = $conn->prepare("UPDATE users SET fullname=?, contact_number=?, address=?, password=?, profile_pic=? WHERE id=?");
        $stmt->bind_param("sssssi", $fullname, $contact_number, $address, $password, $profile_pic, $user_id);
    } else {
        // Update without password
        $stmt = $conn->prepare("UPDATE users SET fullname=?, contact_number=?, address=?, profile_pic=? WHERE id=?");
        $stmt->bind_param("ssssi", $fullname, $contact_number, $address, $profile_pic, $user_id);
    }

    if ($stmt->execute()) {
        $msg = "Profile updated successfully!";
        $msg_type = "success";
    } else {
        $msg = "Error updating profile.";
        $msg_type = "error";
    }
}

// 3. Fetch User Data
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile Settings - TaskNest</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

<style>
    :root {
        --primary: #1abc9c;
        --primary-dark: #16a085;
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-nav: rgba(255, 255, 255, 0.8);
        --text-dark: #2c3e50;
        --text-light: #64748b;
        --border: #e2e8f0;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

    body {
        background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);
        min-height: 100vh;
        color: var(--text-dark);
        padding-top: 80px; /* Space for fixed navbar */
    }

    /* --- 1. Navbar --- */
    .navbar {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 70px;
        background: var(--glass-nav);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 5%;
        z-index: 1000;
    }

    .nav-logo {
        font-size: 22px;
        font-weight: 800;
        color: var(--primary-dark);
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .nav-links {
        display: flex;
        gap: 30px;
    }

    .nav-links a {
        text-decoration: none;
        color: var(--text-light);
        font-weight: 500;
        font-size: 14px;
        transition: 0.3s;
    }

    .nav-links a:hover, .nav-links a.active {
        color: var(--primary);
    }

    .nav-user {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .nav-user img {
        width: 35px; height: 35px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--primary);
    }

    /* --- 2. Main Layout --- */
    .container {
        max-width: 900px;
        margin: 30px auto;
        padding: 0 20px;
    }

    .glass-card {
        background: var(--glass-bg);
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        border: 1px solid white;
    }

    .page-header {
        margin-bottom: 30px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 20px;
    }
    .page-header h1 { font-size: 24px; font-weight: 700; }
    .page-header p { color: var(--text-light); font-size: 14px; margin-top: 5px; }

    /* --- 3. Form Styles --- */
    .profile-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 40px;
    }

    .avatar-box {
        width: 120px; height: 120px;
        border-radius: 50%;
        overflow: hidden;
        border: 4px solid white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin-bottom: 15px;
        position: relative;
    }
    .avatar-box img { width: 100%; height: 100%; object-fit: cover; }

    .upload-label {
        background: var(--primary);
        color: white;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .upload-label:hover { background: var(--primary-dark); }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .full-width { grid-column: span 2; }

    .input-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-light);
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--border);
        border-radius: 10px;
        font-size: 15px;
        background: white;
        transition: 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(26, 188, 156, 0.1);
    }

    /* Locked Field Styling */
    .form-control.locked {
        background: #f1f5f9;
        color: #94a3b8;
        border-color: #e2e8f0;
        cursor: not-allowed;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2394a3b8' width='16' height='16'%3E%3Cpath d='M19 10h1a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V11a1 1 0 0 1 1-1h1V9a7 7 0 1 1 14 0v1zm-2 0V9A5 5 0 0 0 7 9v1h10zm-6 4v4h2v-4h-2z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
    }

    /* CNIC Readonly Section */
    .readonly-section {
        background: #f8fafc;
        border: 1px solid var(--border);
        border-radius: 15px;
        padding: 20px;
        margin-top: 20px;
    }
    
    .cnic-display-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-top: 10px;
    }
    .cnic-card {
        height: 100px;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        position: relative;
    }
    .cnic-card img { width: 100%; height: 100%; object-fit: cover; opacity: 0.9; }
    .lock-badge {
        position: absolute;
        top: 5px; right: 5px;
        background: rgba(0,0,0,0.6);
        color: white;
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 4px;
    }

    .submit-btn {
        background: var(--primary);
        color: white;
        border: none;
        padding: 15px;
        width: 100%;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        margin-top: 30px;
        cursor: pointer;
        transition: 0.3s;
    }
    .submit-btn:hover { background: var(--primary-dark); }

    .alert {
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
    }
    .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    @media(max-width: 700px) {
        .form-grid { grid-template-columns: 1fr; }
        .navbar { padding: 0 20px; }
        .nav-links { display: none; } /* Hide links on mobile for simplicity */
    }
</style>
</head>
<body>

    <nav class="navbar">
        <a href="../provider_dashboard.php" class="nav-logo">
            <i class="ri-task-fill"></i> TaskNest
        </a>
        <div class="nav-links">
            <a href="../provider_dashboard.php">Dashboard</a>
            <a href="orders.php">My Orders</a>
            <a href="update_profile.php" class="active">Settings</a>
        </div>
        <div class="nav-user">
            <?php $navPic = !empty($user['profile_pic']) ? "uploads/".$user['profile_pic'] : "../assets/default.png"; ?>
            <img src="<?php echo $navPic; ?>" alt="User">
            <a href="logout.php" style="text-decoration:none; color:var(--text-dark); font-size:13px; font-weight:600;">Logout</a>
        </div>
    </nav>

    <div class="container">
        
        <div class="glass-card">
            <div class="page-header">
                <h1>Account Settings</h1>
                <p>Update your personal information.</p>
            </div>

            <?php if($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                
                <div class="profile-wrapper">
                    <div class="avatar-box">
                        <img src="<?php echo $navPic; ?>" id="previewImg">
                    </div>
                    <label for="upload" class="upload-label">
                        <i class="ri-camera-line"></i> Change Photo
                    </label>
                    <input type="file" id="upload" name="profile_pic" style="display:none" onchange="document.getElementById('previewImg').src = window.URL.createObjectURL(this.files[0])">
                </div>

                <div class="form-grid">
                    
                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                    </div>

                    <div class="input-group">
                        <label>Email Address</label>
                        <input type="email" class="form-control locked" value="<?php echo htmlspecialchars($user['email']); ?>" readonly title="Email cannot be changed">
                    </div>

                    <div class="input-group">
                        <label>Contact Number</label>
                        <input type="text" name="contact_number" class="form-control" value="<?php echo htmlspecialchars($user['contact_number']); ?>" placeholder="0300 1234567">
                    </div>

                    <div class="input-group">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address']); ?>">
                    </div>

                    <div class="input-group full-width">
                        <div class="readonly-section">
                            <label style="color:#64748b; margin-bottom:5px; display:block;">Identity Verification (Permanent)</label>
                            <input type="text" class="form-control locked" value="<?php echo htmlspecialchars($user['cnic_number']); ?>" readonly>
                            
                            <div class="cnic-display-grid">
                                <div class="cnic-card">
                                    <?php if(!empty($user['cnic_front'])): ?>
                                        <img src="uploads/<?php echo $user['cnic_front']; ?>">
                                        <span class="lock-badge"><i class="ri-lock-fill"></i> Front</span>
                                    <?php else: ?>
                                        <div style="display:flex; align-items:center; justify-content:center; height:100%; color:#ccc;">No Image</div>
                                    <?php endif; ?>
                                </div>
                                <div class="cnic-card">
                                    <?php if(!empty($user['cnic_back'])): ?>
                                        <img src="uploads/<?php echo $user['cnic_back']; ?>">
                                        <span class="lock-badge"><i class="ri-lock-fill"></i> Back</span>
                                    <?php else: ?>
                                        <div style="display:flex; align-items:center; justify-content:center; height:100%; color:#ccc;">No Image</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <small style="color: #94a3b8; font-size: 11px; display:block; margin-top:8px;">
                                <i class="ri-information-line"></i> CNIC details cannot be changed once registered. Contact support for corrections.
                            </small>
                        </div>
                    </div>

                    <div class="input-group full-width">
                        <label>New Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                    </div>

                </div>

                <button type="submit" name="update" class="submit-btn">Save Changes</button>
                
            </form>
        </div>
    </div>

</body>
</html>