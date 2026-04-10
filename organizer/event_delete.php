<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isOrganizer()) {
    redirect('auth/login.php');
}

$event_id = $_GET['id'] ?? 0;

$sql = "DELETE FROM events WHERE event_id = ? AND organizer_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$event_id, $_SESSION['user_id']]);

redirect('organizer/events.php');
?>