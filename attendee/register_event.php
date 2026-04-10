<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isAttendee()) {
    redirect('auth/login.php');
}

$event_id = $_GET['id'] ?? 0;

// Check if already registered with pending or approved status
$sql = "SELECT * FROM tickets WHERE event_id = ? AND attendee_id = ? AND registration_status IN ('pending', 'approved')";
$stmt = $pdo->prepare($sql);
$stmt->execute([$event_id, $_SESSION['user_id']]);
if($stmt->fetch()) {
    $_SESSION['error'] = "You have already registered for this event!";
    redirect('attendee/my_tickets.php');
}

// Get event details
$sql = "SELECT e.*, (SELECT COUNT(*) FROM tickets WHERE event_id = e.event_id AND registration_status = 'approved') as approved_count 
        FROM events e WHERE e.event_id = ? AND e.status = 'active'";
$stmt = $pdo->prepare($sql);
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if(!$event) {
    redirect('attendee/browse_events.php');
}

// Check capacity
if($event['approved_count'] >= $event['max_attendees']) {
    $_SESSION['error'] = "Sorry, this event is full!";
    redirect('attendee/browse_events.php');
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ticket_code = generateTicketCode();
    
    $sql = "INSERT INTO tickets (event_id, attendee_id, ticket_code, registration_status) VALUES (?, ?, ?, 'pending')";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$event_id, $_SESSION['user_id'], $ticket_code])) {
        $_SESSION['message'] = "Registration submitted! Your request is pending organizer approval.";
        redirect('attendee/my_tickets.php');
    } else {
        $error = "Registration failed. Please try again.";
    }
}

include '../includes/header.php';
?>

<!-- White background container -->
<div style="background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e293b; margin: 0;">Register for Event</h2>
        <a href="browse_events.php" class="btn btn-secondary">← Back to Events</a>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Event Details Card -->
    <div style="background: #f8fafc; border-radius: 16px; padding: 1.5rem; margin-bottom: 1.5rem; border: 2px solid #e2e8f0;">
        <h3 style="color: #1e293b; margin-bottom: 1rem;"><?php echo htmlspecialchars($event['title']); ?></h3>
        <p style="color: #475569; margin-bottom: 1rem;"><?php echo htmlspecialchars($event['description'] ?? 'No description provided.'); ?></p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <strong style="color: #667eea;"><i class="fas fa-calendar-alt"></i> Date:</strong>
                <p style="color: #475569; margin-top: 0.25rem;"><?php echo date('F d, Y', strtotime($event['event_date'])); ?></p>
            </div>
            <div>
                <strong style="color: #667eea;"><i class="fas fa-clock"></i> Time:</strong>
                <p style="color: #475569; margin-top: 0.25rem;"><?php echo date('g:i A', strtotime($event['start_time'])); ?> - <?php echo date('g:i A', strtotime($event['end_time'])); ?></p>
            </div>
            <div>
                <strong style="color: #667eea;"><i class="fas fa-users"></i> Available Spots:</strong>
                <p style="color: #475569; margin-top: 0.25rem;"><?php echo $event['max_attendees'] - $event['approved_count']; ?> / <?php echo $event['max_attendees']; ?></p>
            </div>
        </div>
    </div>

    <form method="POST">
        <div style="background: #fef3c7; border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem; border-left: 4px solid #f59e0b;">
            <p style="color: #92400e; margin: 0;">
                <i class="fas fa-info-circle"></i> 
                Your registration will be pending until the organizer approves it. You will receive a notification once approved.
            </p>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Confirm Registration</button>
            <a href="browse_events.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>