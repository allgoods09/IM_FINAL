<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isAttendee()) {
    redirect('auth/login.php');
}

$sql = "SELECT t.*, e.title, e.event_date, e.start_time, e.end_time, v.name as venue_name
        FROM tickets t 
        JOIN events e ON t.event_id = e.event_id 
        LEFT JOIN venues v ON e.venue_id = v.venue_id 
        WHERE t.attendee_id = ? 
        ORDER BY 
            CASE t.registration_status 
                WHEN 'pending' THEN 1 
                WHEN 'approved' THEN 2 
                ELSE 3 
            END,
            e.event_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$tickets = $stmt->fetchAll();

include '../includes/header.php';
?>

<div style="background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e293b; margin: 0;">My Tickets</h2>
        <a href="browse_events.php" class="btn btn-primary">Browse Events →</a>
    </div>

<?php if(count($tickets) == 0): ?>
    <div class="alert alert-info">
        You haven't registered for any events yet. 
        <a href="browse_events.php" class="alert-link">Browse events here</a>
    </div>
<?php else: ?>

<div class="row">
    <?php foreach($tickets as $ticket): 
        // Determine card border based on registration status
        $card_border = '';
        $status_badge = '';
        $status_text = '';
        
        switch($ticket['registration_status']) {
            case 'pending':
                $card_border = 'border-warning';
                $status_badge = 'bg-warning text-dark';
                $status_text = '⏳ PENDING APPROVAL';
                break;
            case 'approved':
                $card_border = 'border-success';
                $status_badge = 'bg-success';
                $status_text = '✅ APPROVED';
                break;
            case 'rejected':
                $card_border = 'border-danger';
                $status_badge = 'bg-danger';
                $status_text = '❌ REJECTED';
                break;
            case 'cancelled':
                $card_border = 'border-secondary';
                $status_badge = 'bg-secondary';
                $status_text = 'CANCELLED';
                break;
            default:
                $card_border = 'border-secondary';
                $status_badge = 'bg-secondary';
                $status_text = 'UNKNOWN';
        }
        
        // Add extra styling for pending cards
        $pending_note = '';
        if($ticket['registration_status'] == 'pending') {
            $pending_note = '<div class="alert alert-warning alert-sm mt-2 mb-0 p-2 small">
                                <i class="fas fa-clock"></i> Waiting for organizer approval
                            </div>';
        }
        
        // Add note for rejected
        if($ticket['registration_status'] == 'rejected') {
            $pending_note = '<div class="alert alert-danger alert-sm mt-2 mb-0 p-2 small">
                                <i class="fas fa-times-circle"></i> Your registration was not approved
                            </div>';
        }
    ?>
    <div class="col-md-6 mb-3">
        <div class="card h-100 <?php echo $card_border; ?> shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="card-title mb-0"><?php echo htmlspecialchars($ticket['title']); ?></h5>
                    <span class="badge <?php echo $status_badge; ?> p-2">
                        <?php echo $status_text; ?>
                    </span>
                </div>
                
                <p class="text-muted small mt-2">
                    <i class="fas fa-ticket-alt"></i> Ticket #: <?php echo htmlspecialchars($ticket['ticket_code']); ?>
                </p>
                
                <hr>
                
                <p class="mb-1">
                    <strong><i class="fas fa-calendar-alt"></i> Date:</strong> 
                    <?php echo date('F d, Y', strtotime($ticket['event_date'])); ?>
                </p>
                <p class="mb-1">
                    <strong><i class="fas fa-clock"></i> Time:</strong> 
                    <?php echo date('g:i A', strtotime($ticket['start_time'])); ?> - 
                    <?php echo date('g:i A', strtotime($ticket['end_time'])); ?>
                </p>
                <p class="mb-1">
                    <strong><i class="fas fa-map-marker-alt"></i> Venue:</strong> 
                    <?php echo htmlspecialchars($ticket['venue_name'] ?? 'TBD'); ?>
                </p>
                
                <?php if($ticket['registration_status'] == 'approved'): ?>
                    <p class="mb-1 text-success">
                        <strong><i class="fas fa-check-circle"></i> Registration confirmed!</strong>
                    </p>
                <?php endif; ?>
                
                <?php echo $pending_note; ?>
                
                <?php if(in_array($ticket['registration_status'], ['pending', 'approved']) && strtotime($ticket['event_date']) >= time()): ?>
                    <div class="mt-3">
                        <a href="cancel_ticket.php?id=<?php echo $ticket['ticket_id']; ?>" 
                        class="btn btn-danger btn-sm" 
                        onclick="return confirm('Are you sure you want to cancel your registration? This action cannot be undone.')">
                            <i class="fas fa-trash"></i> Cancel Registration
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>

<div class="mt-3">
    <a href="browse_events.php" class="btn btn-primary">
        <i class="fas fa-search"></i> Browse More Events
    </a>
</div>

<?php include '../includes/footer.php'; ?>