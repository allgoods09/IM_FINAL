<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isOrganizer()) {
    redirect('auth/login.php');
}

// Get statistics
$stats = [];
$sql = "SELECT COUNT(*) as total FROM events WHERE organizer_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$stats['total_events'] = $stmt->fetch()['total'];

$sql = "SELECT COUNT(*) as total FROM events e JOIN tickets t ON e.event_id = t.event_id WHERE e.organizer_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$stats['total_registrations'] = $stmt->fetch()['total'];

$sql = "SELECT COUNT(*) as total FROM events WHERE organizer_id = ? AND event_date >= CURDATE() AND status = 'active'";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$stats['upcoming_events'] = $stmt->fetch()['total'];

$sql = "SELECT COUNT(*) as pending 
        FROM tickets t 
        JOIN events e ON t.event_id = e.event_id 
        WHERE e.organizer_id = ? AND t.registration_status = 'pending'";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$stats['pending_approvals'] = $stmt->fetch()['pending'];

include '../includes/header.php';
?>

<!-- Add a subtle overlay to improve text contrast -->
<div style="background: rgba(255,255,255,0.95); border-radius: 24px; padding: 2rem; margin-bottom: 2rem;">
    <h2 style="color: #1e293b; margin-bottom: 0.5rem;">Organizer Dashboard</h2>
    <p class="lead" style="color: #475569;">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
</div>

<div class="row mt-4">
    <div class="row g-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total_events']; ?></div>
                <div class="stat-label">Total Events</div>
                <i class="fas fa-calendar-alt" style="color: #667eea; font-size: 1.5rem; opacity: 0.3; float: right; margin-top: -30px;"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="border-left: 4px solid #10b981;">
                <div class="stat-value"><?php echo $stats['total_registrations']; ?></div>
                <div class="stat-label">Total Registrations</div>
                <i class="fas fa-users" style="color: #10b981; font-size: 1.5rem; opacity: 0.3; float: right; margin-top: -30px;"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="border-left: 4px solid #3b82f6;">
                <div class="stat-value"><?php echo $stats['upcoming_events']; ?></div>
                <div class="stat-label">Upcoming Events</div>
                <i class="fas fa-clock" style="color: #3b82f6; font-size: 1.5rem; opacity: 0.3; float: right; margin-top: -30px;"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="border-left: 4px solid #f59e0b;">
                <div class="stat-value"><?php echo $stats['pending_approvals'] ?? 0; ?></div>
                <div class="stat-label">Pending Approvals</div>
                <i class="fas fa-hourglass-half" style="color: #f59e0b; font-size: 1.5rem; opacity: 0.3; float: right; margin-top: -30px;"></i>
            </div>
        </div>
    </div>
</div>

<div class="mt-4" style="background: white; border-radius: 16px; padding: 1.5rem;">
    <h5 style="color: #1e293b; margin-bottom: 1rem;">Quick Actions</h5>
    <a href="event_create.php" class="btn btn-primary">+ Create New Event</a>
    <a href="events.php" class="btn btn-secondary" style="margin-left: 0.5rem;">Manage Events</a>
</div>

<?php include '../includes/footer.php'; ?>