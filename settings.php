<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

if(!isLoggedIn()) {
    redirect('auth/login.php');
}

$page_title = 'Settings';
$error = '';
$success = '';

// Get current user data
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['update_profile'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        
        // Check if email already exists for another user
        $sql = "SELECT user_id FROM users WHERE email = ? AND user_id != ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email, $_SESSION['user_id']]);
        if($stmt->fetch()) {
            $error = "Email already in use by another account!";
        } else {
            $sql = "UPDATE users SET name = ?, email = ? WHERE user_id = ?";
            $stmt = $pdo->prepare($sql);
            if($stmt->execute([$name, $email, $_SESSION['user_id']])) {
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $success = "Profile updated successfully!";
                // Refresh user data
                $user['name'] = $name;
                $user['email'] = $email;
            } else {
                $error = "Failed to update profile.";
            }
        }
    }
    
    if(isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Verify current password
        if(!password_verify($current_password, $user['password_hash'])) {
            $error = "Current password is incorrect!";
        } elseif(strlen($new_password) < 6) {
            $error = "New password must be at least 6 characters!";
        } elseif($new_password !== $confirm_password) {
            $error = "New passwords do not match!";
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password_hash = ? WHERE user_id = ?";
            $stmt = $pdo->prepare($sql);
            if($stmt->execute([$hashed_password, $_SESSION['user_id']])) {
                $success = "Password changed successfully!";
            } else {
                $error = "Failed to change password.";
            }
        }
    }
}

include 'includes/header.php';
?>

<div style="background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e293b; margin: 0;">Settings</h2>
        <a href="profile.php" class="btn btn-secondary">← Back to Profile</a>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Update Profile Form -->
    <div style="margin-bottom: 2rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 2rem;">
        <h3 style="color: #1e293b; margin-bottom: 1rem;">Profile Information</h3>
        <form method="POST">
            <div class="mb-3">
                <label style="color: #1e293b; font-weight: 600;">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required style="border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
            </div>
            <div class="mb-3">
                <label style="color: #1e293b; font-weight: 600;">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required style="border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
            </div>
            <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
        </form>
    </div>

    <!-- Change Password Form -->
    <div>
        <h3 style="color: #1e293b; margin-bottom: 1rem;">Change Password</h3>
        <form method="POST">
            <div class="mb-3">
                <label style="color: #1e293b; font-weight: 600;">Current Password</label>
                <input type="password" name="current_password" class="form-control" required style="border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
            </div>
            <div class="mb-3">
                <label style="color: #1e293b; font-weight: 600;">New Password</label>
                <input type="password" name="new_password" class="form-control" required style="border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
                <small class="text-muted">Must be at least 6 characters</small>
            </div>
            <div class="mb-3">
                <label style="color: #1e293b; font-weight: 600;">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" required style="border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
            </div>
            <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>