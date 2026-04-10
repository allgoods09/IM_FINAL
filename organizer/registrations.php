<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isOrganizer()) {
    redirect('auth/login.php');
}

$event_id = $_GET['event_id'] ?? 0;

// Get event details
$sql = "SELECT * FROM events WHERE event_id = ? AND organizer_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$event_id, $_SESSION['user_id']]);
$event = $stmt->fetch();

if(!$event) {
    redirect('organizer/events.php');
}

// Get registrations with status
$sql = "SELECT t.*, u.name, u.email 
        FROM tickets t 
        JOIN users u ON t.attendee_id = u.user_id 
        WHERE t.event_id = ? 
        ORDER BY 
            CASE t.registration_status 
                WHEN 'pending' THEN 1 
                WHEN 'approved' THEN 2 
                ELSE 3 
            END,
            t.purchase_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$event_id]);
$registrations = $stmt->fetchAll();

// Count statistics
$pending_count = 0;
$approved_count = 0;
foreach($registrations as $reg) {
    if($reg['registration_status'] == 'pending') $pending_count++;
    if($reg['registration_status'] == 'approved') $approved_count++;
}

include '../includes/header.php';
?>

<h2>Manage Registrations for: <?php echo htmlspecialchars($event['title']); ?></h2>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="alert alert-warning">
            <strong>⏳ Pending:</strong> <?php echo $pending_count; ?> registrations waiting for approval
        </div>
    </div>
    <div class="col-md-4">
        <div class="alert alert-success">
            <strong>✅ Approved:</strong> <?php echo $approved_count; ?> / <?php echo $event['max_attendees']; ?> spots filled
        </div>
    </div>
    <div class="col-md-4">
        <div class="alert alert-info">
            <strong>📊 Remaining spots:</strong> <?php echo $event['max_attendees'] - $approved_count; ?>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Ticket Code</th>
                <th>Attendee Name</th>
                <th>Email</th>
                <th>Registration Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($registrations as $reg): ?>
            <tr class="<?php echo $reg['registration_status'] == 'pending' ? 'table-warning' : ($reg['registration_status'] == 'approved' ? 'table-success' : 'table-danger'); ?>">
                <td><?php echo htmlspecialchars($reg['ticket_code']); ?></td>
                <td><?php echo htmlspecialchars($reg['name']); ?></td>
                <td><?php echo htmlspecialchars($reg['email']); ?></td>
                <td><?php echo date('M d, Y g:i A', strtotime($reg['purchase_date'])); ?></td>
                <td>
                    <?php
                    $badgeClass = match($reg['registration_status']) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'cancelled' => 'secondary',
                        default => 'secondary'
                    };
                    ?>
                    <span class="badge bg-<?php echo $badgeClass; ?>">
                        <?php echo strtoupper($reg['registration_status']); ?>
                    </span>
                </td>
                <td>
                    <?php if($reg['registration_status'] == 'pending'): ?>
                        <?php if($approved_count < $event['max_attendees']): ?>
                            <a href="update_registration.php?ticket_id=<?php echo $reg['ticket_id']; ?>&action=approve&event_id=<?php echo $event_id; ?>" 
                               class="btn btn-success btn-sm" 
                               onclick="return confirm('Approve this registration? This will occupy 1 spot.')">
                                ✅ Approve
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-sm" disabled title="Event is full">Event Full</button>
                        <?php endif; ?>
                        <a href="update_registration.php?ticket_id=<?php echo $reg['ticket_id']; ?>&action=reject&event_id=<?php echo $event_id; ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Reject this registration?')">
                            ❌ Reject
                        </a>
                    <?php elseif($reg['registration_status'] == 'approved'): ?>
                        <a href="update_registration.php?ticket_id=<?php echo $reg['ticket_id']; ?>&action=cancel&event_id=<?php echo $event_id; ?>" 
                           class="btn btn-warning btn-sm" 
                           onclick="return confirm('Cancel this approved registration? The spot will become available.')">
                            Cancel Registration
                        </a>
                    <?php else: ?>
                        <span class="text-muted">No actions available</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<a href="events.php" class="btn btn-secondary">Back to Events</a>

<?php include '../includes/footer.php'; ?>