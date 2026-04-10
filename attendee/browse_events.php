<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isAttendee()) {
    redirect('auth/login.php');
}

// Get all active upcoming events
$sql = "SELECT e.*, v.name as venue_name, u.name as organizer_name,
        (SELECT COUNT(*) FROM tickets WHERE event_id = e.event_id AND registration_status = 'approved') as registered_count
        FROM events e 
        LEFT JOIN venues v ON e.venue_id = v.venue_id 
        LEFT JOIN users u ON e.organizer_id = u.user_id
        WHERE e.event_date >= CURDATE() AND e.status = 'active'
        ORDER BY e.event_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$events = $stmt->fetchAll();

include '../includes/header.php';
?>

<!-- White background container -->
<div style="background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e293b; margin: 0;">Browse Events</h2>
        <a href="my_tickets.php" class="btn btn-secondary">My Tickets →</a>
    </div>

    <div class="row">
        <?php foreach($events as $event): 
            $spots_left = $event['max_attendees'] - $event['registered_count'];
            $percentage_filled = ($event['registered_count'] / $event['max_attendees']) * 100;
        ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div style="background: white; border: 2px solid #e2e8f0; border-radius: 16px; overflow: hidden; transition: all 0.3s ease; height: 100%;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 1rem; color: white;">
                    <h4 style="margin: 0; font-size: 1.1rem;"><?php echo htmlspecialchars($event['title']); ?></h4>
                    <small>by <?php echo htmlspecialchars($event['organizer_name']); ?></small>
                </div>
                <div style="padding: 1rem;">
                    <p style="color: #475569; font-size: 0.85rem;"><?php echo htmlspecialchars(substr($event['description'] ?? '', 0, 100)); ?>...</p>
                    
                    <div style="margin: 0.75rem 0;">
                        <p style="margin-bottom: 0.25rem;"><i class="fas fa-calendar-alt" style="color: #667eea; width: 20px;"></i> <?php echo date('F d, Y', strtotime($event['event_date'])); ?></p>
                        <p style="margin-bottom: 0.25rem;"><i class="fas fa-clock" style="color: #667eea; width: 20px;"></i> <?php echo date('g:i A', strtotime($event['start_time'])); ?> - <?php echo date('g:i A', strtotime($event['end_time'])); ?></p>
                        <p style="margin-bottom: 0.25rem;"><i class="fas fa-map-marker-alt" style="color: #667eea; width: 20px;"></i> <?php echo htmlspecialchars($event['venue_name'] ?? 'TBD'); ?></p>
                    </div>
                    
                    <div style="margin: 0.75rem 0;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                            <small>Capacity</small>
                            <small><?php echo $event['registered_count']; ?> / <?php echo $event['max_attendees']; ?></small>
                        </div>
                        <div style="background: #e2e8f0; border-radius: 10px; height: 6px; overflow: hidden;">
                            <div style="background: #10b981; width: <?php echo $percentage_filled; ?>%; height: 100%;"></div>
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                        <span style="background: <?php echo $spots_left > 0 ? '#d1fae5' : '#fee2e2'; ?>; color: <?php echo $spots_left > 0 ? '#065f46' : '#991b1b'; ?>; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem;">
                            <?php echo $spots_left > 0 ? $spots_left . ' spots left' : 'Full'; ?>
                        </span>
                        <a href="register_event.php?id=<?php echo $event['event_id']; ?>" class="btn btn-primary btn-sm" style="<?php echo $spots_left <= 0 ? 'opacity: 0.5; pointer-events: none;' : ''; ?>">Register →</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if(count($events) == 0): ?>
            <div class="col-12">
                <div class="alert alert-info text-center">No upcoming events at the moment. Check back soon!</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>