</main> <!-- This closes the <main> tag from header.php -->

<footer class="modern-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <div class="footer-logo">
                    <i class="fas fa-calendar-alt"></i>
                    <span>EventMaster</span>
                </div>
                <p class="footer-description">
                    The complete solution for event scheduling and registration management.
                </p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo SITE_URL; ?>"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="<?php echo SITE_URL; ?>auth/login.php"><i class="fas fa-chevron-right"></i> Login</a></li>
                    <li><a href="<?php echo SITE_URL; ?>auth/register.php"><i class="fas fa-chevron-right"></i> Register</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Features</h4>
                <ul class="footer-links">
                    <li><i class="fas fa-chevron-right"></i> Event Scheduling</li>
                    <li><i class="fas fa-chevron-right"></i> Ticket Management</li>
                    <li><i class="fas fa-chevron-right"></i> Registration System</li>
                    <li><i class="fas fa-chevron-right"></i> Venue Management</li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Contact</h4>
                <ul class="footer-links">
                    <li><i class="fas fa-envelope"></i> support@eventmaster.com</li>
                    <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                    <li><i class="fas fa-clock"></i> Mon - Fri, 9am - 6pm</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">
                        <i class="fas fa-calendar-alt me-1"></i> 
                        &copy; <?php echo date('Y'); ?> EventMaster. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small>
                        <i class="fas fa-shield-alt me-1"></i> Secure Registration System
                        <span class="mx-2">|</span>
                        <i class="fas fa-lock"></i> SSL Protected
                    </small>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    /* Modern Footer Styles */
    .modern-footer {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: #e2e8f0;
        margin-top: 3rem;
        padding-top: 3rem;
        border-top: 1px solid rgba(255,255,255,0.1);
    }
    
    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }
    
    .footer-logo {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: white;
    }
    
    .footer-logo i {
        color: #667eea;
    }
    
    .footer-description {
        color: #94a3b8;
        font-size: 0.85rem;
        line-height: 1.6;
        margin-bottom: 1rem;
    }
    
    .social-links {
        display: flex;
        gap: 1rem;
    }
    
    .social-links a {
        width: 35px;
        height: 35px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e2e8f0;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .social-links a:hover {
        background: #667eea;
        transform: translateY(-3px);
    }
    
    .footer-section h4 {
        color: white;
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        position: relative;
        display: inline-block;
    }
    
    .footer-section h4:after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 30px;
        height: 2px;
        background: #667eea;
    }
    
    .footer-links {
        list-style: none;
        padding: 0;
    }
    
    .footer-links li {
        margin-bottom: 0.6rem;
        font-size: 0.85rem;
        color: #94a3b8;
    }
    
    .footer-links a {
        color: #94a3b8;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    
    .footer-links a:hover {
        color: #667eea;
        padding-left: 5px;
    }
    
    .footer-links i {
        width: 20px;
        font-size: 0.7rem;
        margin-right: 0.5rem;
        color: #667eea;
    }
    
    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 1.5rem;
        padding-bottom: 1.5rem;
        font-size: 0.8rem;
        color: #94a3b8;
    }
    
    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            text-align: center;
        }
        
        .footer-section h4:after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        .social-links {
            justify-content: center;
        }
        
        .footer-links li {
            text-align: center;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>