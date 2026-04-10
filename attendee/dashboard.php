<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isAttendee()) {
    redirect('auth/login.php');
}

// Get my upcoming events
$sql = "SELECT e.*, v.name as venue_name, t.ticket_code, t.purchase_date, t.registration_status
        FROM tickets t 
        JOIN events e ON t.event_id = e.event_id 
        LEFT JOIN venues v ON e.venue_id = v.venue_id 
        WHERE t.attendee_id = ? AND e.event_date >= CURDATE() AND t.registration_status IN ('pending', 'approved')
        ORDER BY e.event_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$upcoming = $stmt->fetchAll();

// Get past events
$sql = "SELECT e.*, v.name as venue_name, t.ticket_code, t.registration_status
        FROM tickets t 
        JOIN events e ON t.event_id = e.event_id 
        LEFT JOIN venues v ON e.venue_id = v.venue_id 
        WHERE t.attendee_id = ? AND e.event_date < CURDATE()
        ORDER BY e.event_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$past = $stmt->fetchAll();

include '../includes/header.php';
?>

<!-- White background container -->
<div style="background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e293b; margin: 0;">My Dashboard</h2>
        <a href="browse_events.php" class="btn btn-primary">Browse Events →</a>
    </div>
    
    <p class="lead" style="color: #475569;">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>

    <!-- Upcoming Events Section -->
    <h3 style="color: #1e293b; margin-top: 2rem; margin-bottom: 1rem;">🎟️ My Upcoming Events</h3>
    <?php if(count($upcoming) > 0): ?>
        <div class="row">
            <?php foreach($upcoming as $event): 
                $status_color = $event['registration_status'] == 'approved' ? '#10b981' : '#f59e0b';
                $status_text = $event['registration_status'] == 'approved' ? 'Approved' : 'Pending Approval';
            ?>
            <div class="col-md-6 mb-3">
                <div style="background: #f8fafc; border-radius: 12px; padding: 1rem; border-left: 4px solid <?php echo $status_color; ?>;">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 style="color: #1e293b; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($event['title']); ?></h5>
                        <span style="background: <?php echo $status_color; ?>; color: white; padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.7rem;"><?php echo $status_text; ?></span>
                    </div>
                    <p style="color: #475569; margin-bottom: 0.25rem;">
                        <i class="fas fa-calendar-alt" style="color: #667eea;"></i> <?php echo date('F d, Y', strtotime($event['event_date'])); ?> at <?php echo date('g:i A', strtotime($event['start_time'])); ?>
                    </p>
                    <p style="color: #475569; margin-bottom: 0.25rem;">
                        <i class="fas fa-map-marker-alt" style="color: #667eea;"></i> <?php echo htmlspecialchars($event['venue_name'] ?? 'TBD'); ?>
                    </p>
                    <p style="color: #64748b; font-size: 0.8rem; margin-bottom: 0;">
                        <i class="fas fa-ticket-alt"></i> Ticket: <code><?php echo $event['ticket_code']; ?></code>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No upcoming events. <a href="browse_events.php" style="color: #667eea;">Browse events</a></div>
    <?php endif; ?>

    <!-- Past Events Section -->
    <h3 style="color: #1e293b; margin-top: 2rem; margin-bottom: 1rem;">📜 Past Events</h3>
    <?php if(count($past) > 0): ?>
        <div class="table-responsive">
            <table class="data-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f1f5f9;">
                        <th style="padding: 0.75rem; text-align: left;">Event</th>
                        <th style="padding: 0.75rem; text-align: left;">Date</th>
                        <th style="padding: 0.75rem; text-align: left;">Ticket</th>
                        <th style="padding: 0.75rem; text-align: left;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($past as $event): ?>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 0.75rem;"><?php echo htmlspecialchars($event['title']); ?></td>
                        <td style="padding: 0.75rem;"><?php echo date('M d, Y', strtotime($event['event_date'])); ?></td>
                        <td style="padding: 0.75rem;"><code><?php echo $event['ticket_code']; ?></code></td>
                        <td style="padding: 0.75rem;">
                            <span style="background: #64748b; color: white; padding: 0.2rem 0.5rem; border-radius: 12px; font-size: 0.7rem;">
                                <?php echo ucfirst($event['registration_status']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-secondary">No past events yet.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>