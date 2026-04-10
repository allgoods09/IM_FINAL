<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isOrganizer()) {
    redirect('auth/login.php');
}

// Handle delete
if(isset($_GET['delete'])) {
    // Check if venue is used by any events
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM events WHERE venue_id = ?");
    $stmt->execute([$_GET['delete']]);
    $eventCount = $stmt->fetchColumn();
    
    if($eventCount > 0) {
        $_SESSION['error'] = "Cannot delete this venue because it is used by $eventCount event(s).";
    } else {
        $stmt = $pdo->prepare("DELETE FROM venues WHERE venue_id = ?");
        $stmt->execute([$_GET['delete']]);
        $_SESSION['message'] = "Venue deleted successfully!";
    }
    redirect('organizer/venues.php');
}

$sql = "SELECT * FROM venues ORDER BY name";
$stmt = $pdo->query($sql);
$venues = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Manage Venues</h2>
    <a href="venue_create.php" class="btn btn-primary">+ Add New Venue</a>
</div>

<?php if(isset($_SESSION['message'])): ?>
    <div class="alert alert-success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Venue Name</th>
                <th>Address</th>
                <th>Capacity</th>
                <th>Contact Info</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($venues as $venue): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($venue['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($venue['address']); ?></td>
                <td><?php echo number_format($venue['capacity']); ?> people</td>
                <td><?php echo htmlspecialchars($venue['contact_info'] ?: '—'); ?></td>
                <td>
                    <a href="venue_edit.php?id=<?php echo $venue['venue_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="?delete=<?php echo $venue['venue_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this venue? This will affect events using it.')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>