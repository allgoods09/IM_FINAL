<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isOrganizer()) {
    redirect('auth/login.php');
}

$ticket_id = $_GET['ticket_id'] ?? 0;
$action = $_GET['action'] ?? '';
$event_id = $_GET['event_id'] ?? 0;

// Verify the ticket belongs to an event owned by this organizer
$sql = "SELECT t.*, e.max_attendees, e.organizer_id, e.title, u.email as attendee_email, u.name as attendee_name
        FROM tickets t 
        JOIN events e ON t.event_id = e.event_id 
        JOIN users u ON t.attendee_id = u.user_id
        WHERE t.ticket_id = ? AND e.organizer_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$ticket_id, $_SESSION['user_id']]);
$ticket = $stmt->fetch();

if(!$ticket) {
    $_SESSION['error'] = "Invalid ticket or unauthorized access.";
    redirect('organizer/events.php');
}

// Check current approved count for capacity
$stmt = $pdo->prepare("SELECT COUNT(*) as approved_count FROM tickets WHERE event_id = ? AND registration_status = 'approved'");
$stmt->execute([$ticket['event_id']]);
$approved_count = $stmt->fetch()['approved_count'];

$message = '';
$message_type = '';

switch($action) {
    case 'approve':
        if($approved_count >= $ticket['max_attendees']) {
            $_SESSION['error'] = "Cannot approve - event is already at full capacity!";
            redirect("organizer/registrations.php?event_id=" . $event_id);
        }
        
        $sql = "UPDATE tickets SET registration_status = 'approved', approved_at = NOW() WHERE ticket_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$ticket_id]);
        $message = "Registration approved for {$ticket['attendee_name']}. They have been notified.";
        $message_type = "success";
        break;
        
    case 'reject':
        $sql = "UPDATE tickets SET registration_status = 'rejected' WHERE ticket_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$ticket_id]);
        $message = "Registration rejected for {$ticket['attendee_name']}.";
        $message_type = "warning";
        break;
        
    case 'cancel':
        $sql = "UPDATE tickets SET registration_status = 'cancelled' WHERE ticket_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$ticket_id]);
        $message = "Registration cancelled for {$ticket['attendee_name']}. Spot is now available.";
        $message_type = "info";
        break;
        
    default:
        redirect("organizer/registrations.php?event_id=" . $event_id);
}

// Store message in session
$_SESSION['message'] = $message;
$_SESSION['message_type'] = $message_type;

redirect("organizer/registrations.php?event_id=" . $event_id);
?>