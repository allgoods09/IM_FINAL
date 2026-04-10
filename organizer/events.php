<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isOrganizer()) {
    redirect('auth/login.php');
}

$sql = "SELECT e.*, v.name as venue_name, 
        (SELECT COUNT(*) FROM tickets WHERE event_id = e.event_id AND status = 'active') as registered_count
        FROM events e 
        LEFT JOIN venues v ON e.venue_id = v.venue_id 
        WHERE e.organizer_id = ? 
        ORDER BY e.event_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$events = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>My Events</h2>
    <a href="event_create.php" class="btn btn-primary">+ Create New Event</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Venue</th>
                <th>Date</th>
                <th>Registered</th>
                <th>Max</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($events as $event): ?>
            <tr>
                <td><?php echo htmlspecialchars($event['title']); ?></td>
                <td><?php echo htmlspecialchars($event['venue_name'] ?? 'TBD'); ?></td>
                <td><?php echo date('M d, Y', strtotime($event['event_date'])); ?></td>
                <td><?php echo $event['registered_count']; ?></td>
                <td><?php echo $event['max_attendees']; ?></td>
                <td><?php echo getEventStatus($event['event_date'], $event['status']); ?></td>
                <td>
                    <a href="event_edit.php?id=<?php echo $event['event_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="registrations.php?event_id=<?php echo $event['event_id']; ?>" class="btn btn-sm btn-info">View Regs</a>
                    <a href="event_delete.php?id=<?php echo $event['event_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this event?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>