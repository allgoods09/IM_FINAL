<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

// Fetch upcoming events for public display
$sql = "SELECT e.*, v.name as venue_name, u.name as organizer_name 
        FROM events e 
        LEFT JOIN venues v ON e.venue_id = v.venue_id 
        LEFT JOIN users u ON e.organizer_id = u.user_id
        WHERE e.event_date >= CURDATE() 
        AND e.status = 'active'
        ORDER BY e.event_date ASC 
        LIMIT 6";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$upcoming_events = $stmt->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section py-5 mb-4">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold text-white mb-3">Event Management<br>Made Simple</h1>
                <p class="lead text-white-50 mb-4">Create, manage, and track events effortlessly. Perfect for organizers and attendees alike.</p>
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?php echo SITE_URL; ?>auth/register.php" class="btn btn-gradient btn-lg px-4">Get Started <i class="fas fa-arrow-right"></i></a>
                        <a href="#events" class="btn btn-outline-light btn-lg px-4">Browse Events <i class="fas fa-calendar"></i></a>
                    </div>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?><?php echo $_SESSION['role']; ?>/dashboard.php" class="btn btn-gradient btn-lg">Go to Dashboard <i class="fas fa-tachometer-alt"></i></a>
                <?php endif; ?>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="text-center">
                    <div class="floating-icon">
                        <i class="fas fa-calendar-check fa-5x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events -->
<section id="events" class="container my-5">
    <div class="text-center mb-5">
        <h2 class="section-title">📅 Upcoming Events</h2>
        <p class="section-subtitle">Discover and join amazing events happening near you</p>
    </div>
    <div class="row g-4">
        <?php if(count($upcoming_events) > 0): ?>
            <?php foreach($upcoming_events as $event): ?>
            <div class="col-md-6 col-lg-4">
                <div class="modern-card h-100">
                    <div class="card-badge">
                        <?php 
                        $daysUntil = ceil((strtotime($event['event_date']) - time()) / 86400);
                        if($daysUntil <= 7) {
                            echo '<span class="badge-hot">🔥 Soon</span>';
                        } else {
                            echo '<span class="badge-upcoming">📅 Upcoming</span>';
                        }
                        ?>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                        <p class="card-organizer">
                            <i class="fas fa-user"></i> by <?php echo htmlspecialchars($event['organizer_name']); ?>
                        </p>
                        <p class="card-text"><?php echo htmlspecialchars(substr($event['description'] ?? '', 0, 80)); ?>...</p>
                        <div class="event-details">
                            <div class="detail-item">
                                <i class="fas fa-calendar-alt"></i>
                                <span><?php echo date('F d, Y', strtotime($event['event_date'])); ?></span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-clock"></i>
                                <span><?php echo date('g:i A', strtotime($event['start_time'])); ?></span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo htmlspecialchars($event['venue_name'] ?? 'TBD'); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="<?php echo SITE_URL; ?>auth/register.php" class="btn btn-primary w-100">
                            Register Now <i class="fas fa-ticket-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="empty-state">
                    <i class="fas fa-calendar-times fa-4x"></i>
                    <h4>No Upcoming Events</h4>
                    <p>Check back soon for exciting events!</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5 my-4">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Everything you need to manage or attend events</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="feature-card h-100">
                    <div class="feature-icon organizer-icon">
                        <i class="fas fa-chalkboard-user"></i>
                    </div>
                    <h3>For Organizers</h3>
                    <p>Create and manage events with ease. Get real-time registration tracking.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Create and manage events</li>
                        <li><i class="fas fa-check-circle"></i> Track registrations</li>
                        <li><i class="fas fa-check-circle"></i> Manage venues</li>
                        <li><i class="fas fa-check-circle"></i> View attendee lists</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="feature-card h-100">
                    <div class="feature-icon attendee-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>For Attendees</h3>
                    <p>Discover events, register instantly, and manage all your tickets in one place.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Discover exciting events</li>
                        <li><i class="fas fa-check-circle"></i> Register instantly</li>
                        <li><i class="fas fa-check-circle"></i> Get unique tickets</li>
                        <li><i class="fas fa-check-circle"></i> Manage your bookings</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-4">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="stat-circle">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Events Hosted</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-circle">
                    <div class="stat-number">5000+</div>
                    <div class="stat-label">Happy Attendees</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-circle">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Venues</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add custom CSS for index page -->
<style>
    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, rgba(30,41,59,0.95) 0%, rgba(15,23,42,0.95) 100%);
        border-radius: 0;
        margin-top: -1rem;
        position: relative;
        overflow: hidden;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><path fill="rgba(255,255,255,0.03)" d="M100 0L200 200H0L100 0z"/></svg>');
        background-size: 30px;
        opacity: 0.1;
    }
    
    .floating-icon {
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .btn-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    /* Section Titles */
    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: white;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .section-subtitle {
        font-size: 1rem;
        color: rgba(255,255,255,0.8);
    }
    
    /* Modern Cards */
    .modern-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        position: relative;
    }
    
    .modern-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        background: white;
    }
    
    .card-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        z-index: 1;
    }
    
    .badge-hot {
        background: linear-gradient(135deg, #f59e0b, #ef4444);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .badge-upcoming {
        background: rgba(102, 126, 234, 0.9);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .card-organizer {
        font-size: 0.8rem;
        color: #667eea;
        margin-bottom: 0.75rem;
    }
    
    .event-details {
        margin-top: 1rem;
    }
    
    .detail-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 0.5rem;
    }
    
    .detail-item i {
        width: 20px;
        color: #667eea;
    }
    
    .card-footer {
        background: transparent;
        border-top: 1px solid #e2e8f0;
        padding: 1rem;
    }
    
    /* Feature Cards */
    .features-section {
        background: transparent;
    }
    
    .feature-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        padding: 2rem;
        transition: all 0.3s ease;
        text-align: center;
    }
    
    .feature-card:hover {
        transform: translateY(-5px);
        background: white;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .feature-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2rem;
    }
    
    .organizer-icon {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #d97706;
    }
    
    .attendee-icon {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #2563eb;
    }
    
    .feature-card h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #1e293b;
    }
    
    .feature-card p {
        color: #64748b;
        margin-bottom: 1.5rem;
    }
    
    .feature-list {
        list-style: none;
        padding: 0;
        text-align: left;
    }
    
    .feature-list li {
        padding: 0.5rem 0;
        color: #475569;
        font-size: 0.9rem;
    }
    
    .feature-list li i {
        color: #10b981;
        margin-right: 0.5rem;
    }
    
    /* Stats Section */
    .stats-section {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 40px;
        margin: 2rem auto;
        padding: 2rem;
    }
    
    .stat-circle {
        text-align: center;
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    
    .stat-label {
        font-size: 0.9rem;
        color: rgba(255,255,255,0.8);
        font-weight: 500;
    }
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
        background: rgba(255,255,255,0.95);
        border-radius: 20px;
    }
    
    .empty-state i {
        color: #94a3b8;
        margin-bottom: 1rem;
    }
    
    .empty-state h4 {
        color: #1e293b;
        margin-bottom: 0.5rem;
    }
    
    .empty-state p {
        color: #64748b;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .section-title {
            font-size: 1.5rem;
        }
        
        .feature-card {
            padding: 1.5rem;
        }
        
        .stat-number {
            font-size: 1.8rem;
        }
    }
</style>

<?php include 'includes/footer.php'; ?>