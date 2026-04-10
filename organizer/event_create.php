<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if(!isLoggedIn() || !isOrganizer()) {
    redirect('auth/login.php');
}

// Get venues for dropdown
$stmt = $pdo->query("SELECT * FROM venues ORDER BY name");
$venues = $stmt->fetchAll();

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $venue_id = $_POST['venue_id'] ?: null;
    $event_date = $_POST['event_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $max_attendees = $_POST['max_attendees'];
    
    $sql = "INSERT INTO events (organizer_id, venue_id, title, description, event_date, start_time, end_time, max_attendees) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$_SESSION['user_id'], $venue_id, $title, $description, $event_date, $start_time, $end_time, $max_attendees])) {
        $_SESSION['message'] = "Event created successfully!";
        redirect('organizer/events.php');
    } else {
        $error = "Failed to create event.";
    }
}

include '../includes/header.php';
?>

<!-- White background container for better text visibility -->
<div style="background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color: #1e293b; margin: 0;">Create New Event</h2>
        <a href="events.php" class="btn btn-secondary">← Back to Events</a>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label style="color: #1e293b; font-weight: 600;">Event Title *</label>
            <input type="text" name="title" class="form-control" required style="background: white; border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
        </div>
        
        <div class="mb-3">
            <label style="color: #1e293b; font-weight: 600;">Description</label>
            <textarea name="description" class="form-control" rows="3" style="background: white; border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;"></textarea>
            <small class="text-muted">Optional: Describe what attendees can expect</small>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label style="color: #1e293b; font-weight: 600;">Venue</label>
                <select name="venue_id" class="form-control" style="background: white; border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
                    <option value="">-- Select Venue --</option>
                    <?php foreach($venues as $venue): ?>
                        <option value="<?php echo $venue['venue_id']; ?>"><?php echo htmlspecialchars($venue['name']); ?> (Capacity: <?php echo $venue['capacity']; ?>)</option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">
                    <a href="venues.php" style="color: #667eea;">Manage Venues</a> | 
                    <a href="venue_create.php" style="color: #10b981;">+ Add New Venue</a>
                </small>
            </div>
            
            <div class="col-md-6 mb-3">
                <label style="color: #1e293b; font-weight: 600;">Maximum Attendees *</label>
                <input type="number" name="max_attendees" class="form-control" required min="1" style="background: white; border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-3">
                <label style="color: #1e293b; font-weight: 600;">Event Date *</label>
                <input type="date" name="event_date" class="form-control" required style="background: white; border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
            </div>
            
            <div class="col-md-4 mb-3">
                <label style="color: #1e293b; font-weight: 600;">Start Time *</label>
                <input type="time" name="start_time" class="form-control" required style="background: white; border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
            </div>
            
            <div class="col-md-4 mb-3">
                <label style="color: #1e293b; font-weight: 600;">End Time *</label>
                <input type="time" name="end_time" class="form-control" required style="background: white; border: 2px solid #cbd5e1; border-radius: 10px; padding: 0.6rem 1rem;">
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Create Event</button>
            <a href="events.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>