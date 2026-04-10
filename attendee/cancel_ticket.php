<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isAttendee()) {
    redirect('auth/login.php');
}

$ticket_id = $_GET['id'] ?? 0;

if(!$ticket_id) {
    $_SESSION['error'] = "Invalid ticket ID.";
    redirect('attendee/my_tickets.php');
}

// Verify ticket belongs to this attendee and get event details
$sql = "SELECT t.*, e.event_date, e.title, e.organizer_id 
        FROM tickets t 
        JOIN events e ON t.event_id = e.event_id 
        WHERE t.ticket_id = ? AND t.attendee_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$ticket_id, $_SESSION['user_id']]);
$ticket = $stmt->fetch();

if(!$ticket) {
    $_SESSION['error'] = "Ticket not found or you don't have permission to cancel it.";
    redirect('attendee/my_tickets.php');
}

// Check if event is still in the future
if(strtotime($ticket['event_date']) < time()) {
    $_SESSION['error'] = "Cannot cancel registration for past events.";
    redirect('attendee/my_tickets.php');
}

// Check if registration is already cancelled or rejected
if(in_array($ticket['registration_status'], ['cancelled', 'rejected'])) {
    $_SESSION['error'] = "This registration is already " . $ticket['registration_status'] . ".";
    redirect('attendee/my_tickets.php');
}

// Update the registration status to 'cancelled'
$sql = "UPDATE tickets SET registration_status = 'cancelled' WHERE ticket_id = ?";
$stmt = $pdo->prepare($sql);

if($stmt->execute([$ticket_id])) {
    $_SESSION['message'] = "Your registration for '{$ticket['title']}' has been cancelled successfully.";
    $_SESSION['message_type'] = "success";
} else {
    $_SESSION['error'] = "Failed to cancel registration. Please try again.";
}

redirect('attendee/my_tickets.php');
?>