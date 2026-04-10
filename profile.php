<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

if(!isLoggedIn()) {
    redirect('auth/login.php');
}

$page_title = 'My Profile';

// Get user data
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

include 'includes/header.php';
?>

<div style="background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e293b; margin: 0;">My Profile</h2>
        <a href="settings.php" class="btn btn-primary">Edit Profile →</a>
    </div>

    <div style="display: flex; justify-content: center; margin-bottom: 2rem;">
        <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white; font-weight: 600;">
            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
        </div>
    </div>

    <div style="max-width: 500px; margin: 0 auto;">
        <div style="margin-bottom: 1.5rem;">
            <label style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Full Name</label>
            <p style="color: #1e293b; font-size: 1.1rem; font-weight: 500; margin: 0;"><?php echo htmlspecialchars($user['name']); ?></p>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Email Address</label>
            <p style="color: #1e293b; font-size: 1.1rem; font-weight: 500; margin: 0;"><?php echo htmlspecialchars($user['email']); ?></p>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Role</label>
            <p style="color: #1e293b; font-size: 1.1rem; font-weight: 500; margin: 0; text-transform: capitalize;"><?php echo $user['role']; ?></p>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Member Since</label>
            <p style="color: #1e293b; font-size: 1.1rem; font-weight: 500; margin: 0;"><?php echo date('F d, Y', strtotime($user['created_at'])); ?></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>