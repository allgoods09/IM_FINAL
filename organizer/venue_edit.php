<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isOrganizer()) {
    redirect('auth/login.php');
}

$venue_id = $_GET['id'] ?? 0;

// Get venue data
$sql = "SELECT * FROM venues WHERE venue_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$venue_id]);
$venue = $stmt->fetch();

if(!$venue) {
    redirect('organizer/venues.php');
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $capacity = $_POST['capacity'];
    $contact = trim($_POST['contact']);
    
    $sql = "UPDATE venues SET name=?, address=?, capacity=?, contact_info=? WHERE venue_id=?";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$name, $address, $capacity, $contact, $venue_id])) {
        $_SESSION['message'] = "Venue updated successfully!";
        redirect('organizer/venues.php');
    } else {
        $error = "Failed to update venue.";
    }
}

include '../includes/header.php';
?>

<!-- White background container for better text visibility -->
<div style="background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e293b; margin: 0;">Edit Venue</h2>
        <a href="venues.php" class="btn btn-secondary">← Back to Venues</a>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label style="color: #1e293b; font-weight: 600;">Venue Name *</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($venue['name']); ?>" required style="background: white; border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
        </div>
        
        <div class="mb-3">
            <label style="color: #1e293b; font-weight: 600;">Address *</label>
            <textarea name="address" class="form-control" rows="3" required style="background: white; border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;"><?php echo htmlspecialchars($venue['address']); ?></textarea>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label style="color: #1e293b; font-weight: 600;">Capacity *</label>
                <input type="number" name="capacity" class="form-control" value="<?php echo $venue['capacity']; ?>" required min="1" style="background: white; border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
            </div>
            
            <div class="col-md-6 mb-3">
                <label style="color: #1e293b; font-weight: 600;">Contact Info</label>
                <input type="text" name="contact" class="form-control" value="<?php echo htmlspecialchars($venue['contact_info']); ?>" placeholder="Phone or email" style="background: white; border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Update Venue</button>
            <a href="venues.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>