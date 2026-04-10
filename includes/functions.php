<?php
// Helper functions

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isOrganizer() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'organizer';
}

function isAttendee() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'attendee';
}

function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit();
}

function generateTicketCode() {
    return uniqid('TKT-') . '-' . bin2hex(random_bytes(8));
}

function getRegistrationStatusBadge($status) {
    return match($status) {
        'pending' => '<span class="badge bg-warning text-dark">⏳ Pending</span>',
        'approved' => '<span class="badge bg-success">✅ Approved</span>',
        'rejected' => '<span class="badge bg-danger">❌ Rejected</span>',
        'cancelled' => '<span class="badge bg-secondary">Cancelled</span>',
        default => '<span class="badge bg-secondary">Unknown</span>'
    };
}

function getEventStatus($event_date, $status) {
    if($status == 'cancelled') return '<span class="badge bg-danger">Cancelled</span>';
    if($status == 'completed') return '<span class="badge bg-secondary">Completed</span>';
    if(strtotime($event_date) < time()) return '<span class="badge bg-warning">Past</span>';
    return '<span class="badge bg-success">Upcoming</span>';
}
?>