<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
    <style>
    .fixed-navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    body {
        padding-top: 70px;
    }
    
    @media (max-width: 768px) {
        body {
            padding-top: 60px;
        }
    }
    
    /* Make all nav links consistent vertically */
    .navbar-nav .nav-link {
        display: flex;
        align-items: center;
        padding: 0.5rem 1rem !important;
        line-height: 1.5;
    }
    
    /* User Profile Dropdown Styles - match other nav items */
    .user-dropdown {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .user-avatar-mini {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .user-name-nav {
        font-weight: 500;
        max-width: 120px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .nav-link.dropdown-toggle {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0.5rem 0.5rem !important;
    }
    
    .nav-link.dropdown-toggle::after {
        margin-left: 4px;
    }
    
    /* Ensure dropdown menu appears correctly */
    .dropdown-menu {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        padding: 0.5rem 0;
        margin-top: 0.5rem;
        min-width: 200px;
    }
    
    .dropdown-item {
        padding: 0.6rem 1.2rem;
        font-size: 0.85rem;
        transition: all 0.2s ease;
    }
    
    .dropdown-item i {
        width: 20px;
        margin-right: 8px;
        color: #64748b;
    }
    
    .dropdown-item:hover i {
        color: #667eea;
    }
    
    .dropdown-item:hover {
        background: #f8fafc;
        padding-left: 1.5rem;
    }
    
    /* Mobile adjustments */
    @media (max-width: 991px) {
        .user-name-nav {
            display: inline;
        }
        
        .nav-link.dropdown-toggle {
            justify-content: flex-start;
        }
    }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-navbar">
    <div class="container">
        <a class="navbar-brand" href="<?php echo SITE_URL; ?>">
            <i class="fas fa-calendar-alt"></i> EventMaster
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITE_URL; ?>">Home</a>
                </li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['role'] == 'organizer'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>organizer/dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>organizer/events.php">My Events</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>organizer/venues.php">Venues</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>attendee/dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>attendee/browse_events.php">Browse Events</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>attendee/my_tickets.php">My Tickets</a></li>
                    <?php endif; ?>
                    
                    <!-- User Profile Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar-mini">
                                <?php 
                                    $initial = strtoupper(substr($_SESSION['user_name'], 0, 1));
                                    echo $initial;
                                ?>
                            </div>
                            <span class="user-name-nav"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="<?php echo SITE_URL; ?>profile.php">
                                    <i class="fas fa-user-circle"></i> My Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo SITE_URL; ?>settings.php">
                                    <i class="fas fa-cog"></i> Settings
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?php echo SITE_URL; ?>auth/logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>auth/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>auth/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container mt-4">